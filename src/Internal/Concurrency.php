<?php

declare(strict_types=1);

namespace Tillor\Internal;

use GuzzleHttp\Promise\PromiseInterface;
use OpenTelemetry\Context\Context;

/**
 * @internal Runs SDK calls side by side for Tillor::concurrently(). Every call runs in its own
 * Fiber; where it would block on the network (or sleep before a retry) it steps aside, and the
 * loop here drives the transfers of all calls at once. The calls themselves are the ordinary
 * synchronous methods, so error mapping, retries, hooks and pagination are the same code.
 */
final class Concurrency
{
    /** @var \WeakMap<\Fiber<mixed, mixed, mixed, mixed>, true>|null The fibers this class started; only those are suspended. */
    private static ?\WeakMap $fibers = null;

    /** Waits for a transfer. Inside concurrently() the call steps aside until it settles. */
    public static function wait(PromiseInterface $promise): mixed
    {
        if ($promise->getState() === PromiseInterface::PENDING && self::inCall()) {
            \Fiber::suspend($promise);
        }
        return $promise->wait();
    }

    /** Sleeps before a retry. Inside concurrently() only this call waits. */
    public static function sleep(float $seconds): void
    {
        if ($seconds <= 0) {
            return;
        }
        if (self::inCall()) {
            \Fiber::suspend(microtime(true) + $seconds);
            return;
        }
        usleep((int) round($seconds * 1_000_000));
    }

    /** True inside a call concurrently() runs: requests leave Guzzle's blocking handler for its multi handler. */
    public static function inCall(): bool
    {
        $fiber = \Fiber::getCurrent();
        return $fiber !== null && self::$fibers !== null && isset(self::$fibers[$fiber]);
    }

    /**
     * @template K of array-key
     * @template T
     * @param array<K, callable(): T> $calls
     * @return array<K, T>
     */
    public static function run(array $calls, int $limit): array
    {
        if ($limit < 1) {
            throw new \Tillor\TillorConfigurationException('concurrently() needs a limit of at least 1.');
        }
        self::$fibers ??= new \WeakMap();
        $context = Context::getCurrent();
        $queue = array_keys($calls);
        /** @var array<array-key, \Fiber<mixed, mixed, mixed, mixed>> $running */
        $running = [];
        /** @var array<array-key, PromiseInterface|float> $waiting What each running call waits for. */
        $waiting = [];
        $results = [];
        $errors = [];

        $step = static function (int|string $key, \Closure $resume) use (&$running, &$waiting, &$results, &$errors): void {
            $fiber = $running[$key];
            unset($waiting[$key]);
            try {
                $on = $resume($fiber);
            } catch (\Throwable $e) {
                $errors[$key] = $e;
                unset($running[$key]);
                return;
            }
            if ($fiber->isTerminated()) {
                $results[$key] = $fiber->getReturn();
                unset($running[$key]);
                return;
            }
            if (!$on instanceof PromiseInterface && !is_float($on)) {
                throw new \LogicException('A call inside concurrently() suspended its fiber for something the SDK does not wait on.');
            }
            $waiting[$key] = $on;
        };

        while ($queue !== [] || $running !== []) {
            while ($queue !== [] && count($running) < $limit) {
                $key = array_shift($queue);
                $call = $calls[$key];
                $fiber = new \Fiber(static function () use ($call, $context): mixed {
                    // OpenTelemetry (inside Kiota) needs each fiber to start from the caller's context.
                    $scope = Context::storage()->attach($context);
                    try {
                        return $call();
                    } finally {
                        $scope->detach();
                    }
                });
                self::$fibers[$fiber] = true;
                $running[$key] = $fiber;
                $step($key, static fn (\Fiber $f) => $f->start());
            }

            $now = microtime(true);
            $resumed = false;
            foreach ($waiting as $key => $on) {
                if ($on instanceof PromiseInterface ? $on->getState() !== PromiseInterface::PENDING : $on <= $now) {
                    $step($key, static fn (\Fiber $f) => $f->resume());
                    $resumed = true;
                }
            }
            if ($resumed || $waiting === []) {
                continue;
            }

            $transfer = null;
            $wake = INF;
            foreach ($waiting as $on) {
                if ($on instanceof PromiseInterface) {
                    $transfer ??= $on;
                } else {
                    $wake = min($wake, $on);
                }
            }
            if ($transfer !== null) {
                // Drives every transfer in flight on the same handler until this one is done.
                try {
                    $transfer->wait(false);
                } catch (\Throwable) {
                    // The call that waits on it gets the error when it resumes.
                }
            } else {
                usleep(max(0, (int) round(($wake - microtime(true)) * 1_000_000)));
            }
        }

        foreach (array_keys($calls) as $key) {
            if (isset($errors[$key])) {
                throw $errors[$key];
            }
        }
        $ordered = [];
        foreach (array_keys($calls) as $key) {
            $ordered[$key] = $results[$key] ?? null;
        }
        return $ordered;
    }
}
