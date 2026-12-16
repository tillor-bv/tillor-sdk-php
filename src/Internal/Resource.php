<?php

declare(strict_types=1);

namespace Tillor\Internal;

/** @internal Base of the generated resources: resolves child resources on first use. */
abstract class Resource
{
    /** @var array<string, class-string<Resource>> */
    protected const CHILDREN = [];

    /** @var array<string, Resource> */
    private array $children = [];

    public function __construct(protected readonly ClientContext $ctx)
    {
    }

    public function __get(string $name): Resource
    {
        if (!isset(static::CHILDREN[$name])) {
            throw new \Tillor\TillorConfigurationException(sprintf('%s has no resource "%s"', static::class, $name));
        }
        $class = static::CHILDREN[$name];
        return $this->children[$name] ??= new $class($this->ctx);
    }

    public function __isset(string $name): bool
    {
        return isset(static::CHILDREN[$name]);
    }
}
