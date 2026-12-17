<?php

declare(strict_types=1);

namespace Tillor\Tests;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\RequestInterface;
use PHPUnit\Framework\TestCase;
use Tillor\AccessToken;
use Tillor\FileInput;
use Tillor\Tillor;
use Tillor\TillorApiException;
use Tillor\TillorConfigurationException;
use Tillor\TillorConnectionException;

final class SmokeTest extends TestCase
{
    private static $server;
    private static string $dir;
    private static string $baseUrl;
    private const FAST = ['maxRetries' => 3, 'baseDelay' => 0.001, 'maxDelay' => 0.005];

    public static function setUpBeforeClass(): void
    {
        self::$dir = sys_get_temp_dir() . '/tillor-mock-' . bin2hex(random_bytes(4));
        mkdir(self::$dir);
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $port = (int) substr(strrchr(stream_socket_get_name($socket, false), ':'), 1);
        fclose($socket);
        self::$baseUrl = "http://127.0.0.1:{$port}";
        $router = __DIR__ . '/mock/router.php';
        self::$server = proc_open(
            [PHP_BINARY, '-d', 'enable_post_data_reading=0', '-S', "127.0.0.1:{$port}", $router],
            [0 => ['pipe', 'r'], 1 => ['file', self::$dir . '/server.log', 'a'], 2 => ['file', self::$dir . '/server.log', 'a']],
            $pipes,
            null,
            ['TILLOR_MOCK_DIR' => self::$dir, 'PHP_CLI_SERVER_WORKERS' => '6'],
        );
        for ($i = 0; $i < 100; $i++) {
            if ($probe = @fsockopen('127.0.0.1', $port)) {
                fclose($probe);
                return;
            }
            usleep(50_000);
        }
        self::fail('mock server did not start');
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
        array_map('unlink', glob(self::$dir . '/*'));
        @rmdir(self::$dir);
    }

    private function scenario(string $name): void
    {
        file_put_contents(self::$dir . '/scenario', $name);
        @unlink(self::$dir . '/seen.jsonl');
        @unlink(self::$dir . '/calls');
        @unlink(self::$dir . '/timings.jsonl');
    }

    /** @return list<array{method: string, path: string, query: string, headers: array<string, string>, body: string}> */
    private function seen(): array
    {
        $lines = @file(self::$dir . '/seen.jsonl', FILE_IGNORE_NEW_LINES) ?: [];
        return array_map(fn ($l) => json_decode($l, true), $lines);
    }

    /** @param array<string, mixed> $options */
    private function client(array $options = []): Tillor
    {
        return new Tillor($options + ['baseUrl' => self::$baseUrl, 'sleep' => static fn () => null]);
    }

    #[Test]
    public function listsPaymentGroupsWithIncludeOnTheDefaultOrganizationSlug(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'key_test', 'organization' => 'camping-de-vlasaard', 'retry' => self::FAST]);
        $page = $tillor->paymentGroups->page(['include' => ['invoice', 'payments'], 'withStats' => true, 'limit' => 2]);
        $this->assertSame(['pg_1'], array_map(fn ($p) => $p->getId(), $page->items));
        $req = $this->seen()[0];
        $this->assertSame('/orgs/camping-de-vlasaard/payment-groups', $req['path']);
        $this->assertStringContainsString('include=invoice', $req['query']);
        $this->assertStringContainsString('include=payments', $req['query']);
        $this->assertStringContainsString('withStats=true', $req['query']);
        $this->assertSame('key_test', $req['headers']['x-api-key']);
        $this->assertMatchesRegularExpression('#^tillor-sdk-php/\d+\.\d+\.\d+ php/#', $req['headers']['user-agent']);
    }

    #[Test]
    public function getsOneItemById(): void
    {
        $this->scenario('get');
        $group = $this->client(['apiKey' => 'k', 'organization' => 'org_1'])->paymentGroups->get('pg_9', ['include' => ['payments'], 'withStats' => true]);
        $this->assertSame('pg_9', $group->getId());
        $this->assertSame('/orgs/org_1/payment-groups/pg_9', $this->seen()[0]['path']);
    }

    #[Test]
    public function iteratesEveryPageAndStopsEarly(): void
    {
        $this->scenario('pages3');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'org_1']);
        $all = $tillor->customers->iterate(['search' => 'jan', 'limit' => 2])->toArray();
        $this->assertSame(['c1a', 'c1b', 'c2a', 'c2b', 'c3a', 'c3b'], array_map(fn ($c) => $c->getId(), $all));
        $seen = $this->seen();
        $this->assertCount(3, $seen);
        $this->assertStringNotContainsString('page=', $seen[0]['query']);
        $this->assertStringContainsString('page=3', $seen[2]['query']);
        foreach ($seen as $req) {
            $this->assertStringContainsString('search=jan', $req['query']);
        }

        $this->scenario('pages3');
        $this->assertCount(3, $tillor->customers->iterate(['limit' => 2])->toArray(3));
        $this->assertCount(2, $this->seen());
    }

    #[Test]
    public function walksPagesByHand(): void
    {
        $this->scenario('pages2');
        $first = $this->client(['apiKey' => 'k', 'organization' => 'org_1'])->customers->page(['limit' => 2]);
        $second = $first->nextPage();
        $this->assertSame('c2a', $second?->items[0]->getId());
        $this->assertNull($second?->nextPage());
        $this->assertSame(2, $first->pageCount);
    }

    #[Test]
    public function throwsTillorApiExceptionWithDomainCodeTraceIdAndOrganization(): void
    {
        $this->scenario('conflict');
        try {
            $this->client(['apiKey' => 'k'])->organization('org_7')->paymentGroups->delete('pg_1');
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(409, $e->statusCode);
            $this->assertSame('CONFLICT', $e->errorCode);
            $this->assertSame('Group is assigned', $e->getMessage());
            $this->assertSame('PAYMENT_GROUP_ASSIGNED', $e->domainCode);
            $this->assertSame('t-1', $e->traceId);
            $this->assertSame('s-1', $e->spanId);
            $this->assertSame('org_7', $e->organizationId);
        }
    }

    #[Test]
    public function exposesValidationIssuesAndTheFirstField(): void
    {
        $this->scenario('invalid');
        try {
            $this->client(['apiKey' => 'k', 'organization' => 'o'])->customers->create(['firstName' => 'A', 'lastName' => 'B']);
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(400, $e->statusCode);
            $this->assertSame('email', $e->field);
            $this->assertSame('Invalid email', $e->issues[0]['message']);
        }
        $this->assertSame('A', json_decode($this->seen()[0]['body'], true)['firstName']);
    }

    #[Test]
    public function retriesAGetOn429AndHonoursRetryAfter(): void
    {
        $this->scenario('rate');
        $delays = [];
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o', 'retry' => self::FAST, 'hooks' => ['onRetry' => function ($e) use (&$delays) {
            $delays[] = $e['delay'];
        }]]);
        $this->assertSame('pg_1', $tillor->paymentGroups->get('pg_1')->getId());
        $this->assertCount(2, $this->seen());
        $this->assertSame([0.0], $delays);
    }

    #[Test]
    public function retriesA503AndGivesUpAfterMaxRetries(): void
    {
        $this->scenario('down');
        try {
            $this->client(['apiKey' => 'k', 'organization' => 'o', 'retry' => ['maxRetries' => 2] + self::FAST])->paymentGroups->get('pg_1');
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(503, $e->statusCode);
        }
        $this->assertCount(3, $this->seen());
    }

    #[Test]
    public function retriesAPostOnlyWithAnIdempotencyKey(): void
    {
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o', 'retry' => self::FAST]);
        $this->scenario('down');
        try {
            $tillor->paymentGroups->create(['name' => 'x']);
        } catch (TillorApiException) {
        }
        $this->assertCount(1, $this->seen());

        $this->scenario('down');
        try {
            $tillor->paymentGroups->create(['name' => 'x'], ['idempotencyKey' => 'abc']);
        } catch (TillorApiException) {
        }
        $this->assertCount(4, $this->seen());
        $this->assertSame('abc', $this->seen()[0]['headers']['idempotency-key']);
    }

    #[Test]
    public function failsFastWithoutAnOrganization(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'k']);
        try {
            $tillor->customers->page();
            $this->fail('no exception');
        } catch (TillorConfigurationException) {
        }
        $this->assertCount(0, $this->seen());
        $tillor->customers->page([], ['organization' => 'org_2']);
        $this->assertSame('/orgs/org_2/customers', $this->seen()[0]['path']);
    }

    #[Test]
    public function scopedClientsAreSeparateAndCarryTheirOwnCredentials(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'org_a']);
        $tenant = $tillor->organization('org_b', ['accessToken' => 'tok_b']);
        $tillor->customers->page();
        $tenant->customers->page();
        $byPath = array_column($this->seen(), 'headers', 'path');
        $this->assertSame('k', $byPath['/orgs/org_a/customers']['x-api-key']);
        $this->assertSame('Bearer tok_b', $byPath['/orgs/org_b/customers']['authorization']);
        $this->assertArrayNotHasKey('x-api-key', $byPath['/orgs/org_b/customers']);
        $this->assertSame('org_a', $tillor->organizationId());
        $this->assertSame('org_b', $tenant->organizationId());
    }

    #[Test]
    public function asksTheCredentialProviderPerOrganizationCachesAndRefreshesOnceOn401(): void
    {
        $this->scenario('auth');
        $asked = [];
        $generation = 0;
        $tillor = $this->client(['credentials' => function (?string $org, bool $force) use (&$asked, &$generation) {
            $asked[] = "{$org}:" . ($force ? 'true' : 'false');
            return new AccessToken("{$org}-" . ($force ? ++$generation : 0), new \DateTimeImmutable('+1 hour'));
        }]);
        $tillor->organization('org_y')->customers->page();
        $tillor->organization('org_y')->customers->page();
        $tillor->organization('org_x')->paymentGroups->page();
        $this->assertSame(['org_y:false', 'org_x:false', 'org_x:true'], $asked);
        $seen = $this->seen();
        $this->assertSame('Bearer org_x-1', end($seen)['headers']['authorization']);
    }

    #[Test]
    public function timesOutRetriesThenThrowsTillorConnectionException(): void
    {
        $this->scenario('slow');
        try {
            $this->client(['apiKey' => 'k', 'organization' => 'o', 'timeout' => 0.3, 'retry' => ['maxRetries' => 1] + self::FAST])->paymentGroups->get('pg_1');
            $this->fail('no exception');
        } catch (TillorConnectionException $e) {
            $this->assertTrue($e->timedOut);
            $this->assertSame('o', $e->organizationId);
        }
        usleep(3_200_000);
        $this->assertCount(2, $this->seen());
    }

    #[Test]
    public function uploadsADocumentAsMultipartWithAFilename(): void
    {
        $this->scenario('doc');
        $this->client(['apiKey' => 'k', 'organization' => 'o'])->documents->upload([
            'file' => new FileInput('%PDF-1.7', 'contract.pdf', 'application/pdf'),
            'customerId' => 'cus_1',
        ]);
        $req = $this->seen()[0];
        $this->assertSame('/orgs/o/documents/upload', $req['path']);
        $this->assertMatchesRegularExpression('#^multipart/form-data; boundary=#', $req['headers']['content-type']);
        $this->assertStringContainsString("Content-Disposition: form-data; name=\"file\"; filename=\"contract.pdf\"\r\n", $req['body']);
        $this->assertStringContainsString("\r\n\r\n%PDF-1.7\r\n", $req['body']);
        $this->assertStringContainsString("name=\"customerId\"\r\n\r\ncus_1\r\n", $req['body']);
    }

    #[Test]
    public function emitsHooksWithTheOrganization(): void
    {
        $this->scenario('get');
        $events = [];
        $tillor = $this->client(['apiKey' => 'k', 'hooks' => [
            'onRequest' => function ($e) use (&$events) {
                $events[] = "req {$e['organizationId']}";
            },
            'onResponse' => function ($e) use (&$events) {
                $events[] = "res {$e['status']} {$e['organizationId']}";
            },
        ]]);
        $tillor->organization('org_h')->paymentGroups->get('pg_1');
        $this->assertSame(['req org_h', 'res 200 org_h'], $events);
    }

    #[Test]
    public function parsesAnEnumValueThisVersionDoesNotKnowAsNull(): void
    {
        $this->scenario('list');
        $page = $this->client(['apiKey' => 'k', 'organization' => 'o'])->customers->page();
        $this->assertSame('pg_1', $page->items[0]->getId());
        $this->assertNull($page->items[0]->getStatus());
    }

    #[Test]
    public function throwsTillorApiExceptionWhenAFileDownloadIsRefused(): void
    {
        $this->scenario('conflict');
        try {
            $this->client(['apiKey' => 'k', 'organization' => 'org_7'])->documents->getPdf('doc_1');
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(409, $e->statusCode);
            $this->assertSame('PAYMENT_GROUP_ASSIGNED', $e->domainCode);
            $this->assertSame('org_7', $e->organizationId);
        }
    }

    #[Test]
    public function followsARedirectToTheFileWithoutSendingCredentialsToItsHost(): void
    {
        $this->scenario('redirect');
        $file = $this->client(['apiKey' => 'secret_key', 'organization' => 'o'])->documents->getPdf('doc_1', [], ['headers' => ['X-Custom' => 'c']]);
        $this->assertSame('%PDF-1.7', (string) $file);
        $seen = $this->seen();
        $this->assertCount(2, $seen);
        $this->assertSame('secret_key', $seen[0]['headers']['x-api-key']);
        $this->assertSame('/storage/doc_1.pdf', $seen[1]['path']);
        $this->assertArrayNotHasKey('x-api-key', $seen[1]['headers']);
        $this->assertArrayNotHasKey('authorization', $seen[1]['headers']);
        $this->assertArrayNotHasKey('x-custom', $seen[1]['headers']);
    }

    #[Test]
    public function writesDeepObjectFiltersInBracketNotation(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $tillor->paymentGroups->page(['metadata' => ['externalShiftId' => 'shift 1'], 'limit' => 5, 'sortBy' => 'createdAt']);
        $this->assertSame('metadata[externalShiftId]=shift%201&limit=5&sortBy=createdAt', urldecode_brackets($this->seen()[0]['query']));
    }

    #[Test]
    public function writesEnumInFiltersDateRangesListsAndNull(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $tillor->invoices->page([
            'paymentStatus' => ['in' => ['UNPAID', 'PAID']],
            'createdAt' => ['from' => new \DateTimeImmutable('2026-01-01T01:00:00+01:00'), 'to' => '2026-12-31'],
            'include' => ['customer', 'items'],
            'dueDate' => null,
        ]);
        $this->assertSame(
            'paymentStatus[in][0]=UNPAID&paymentStatus[in][1]=PAID&createdAt[from]=2026-01-01T00%3A00%3A00.000Z&createdAt[to]=2026-12-31&include=customer&include=items&dueDate=null',
            urldecode_brackets($this->seen()[0]['query']),
        );
    }

    #[Test]
    public function refusesQueryValuesItCannotSendInsteadOfDroppingThem(): void
    {
        $this->scenario('list');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        foreach ([
            [['status' => ['in' => []]], "'status[in]' is an empty list"],
            [['status' => []], "'status' is an empty list"],
            [['externalShiftId' => 's1'], "unknown query parameter 'externalShiftId'"],
            [['limit' => INF], "'limit' cannot be written"],
            [['metadata' => ['a[b]' => 'x']], "key 'a[b]'"],
        ] as [$query, $message]) {
            try {
                $tillor->paymentGroups->page($query);
                $this->fail('no exception for ' . json_encode($query));
            } catch (TillorConfigurationException $e) {
                $this->assertStringContainsString($message, $e->getMessage());
            }
        }
        $this->assertSame([], $this->seen());
    }

    #[Test]
    public function leavesOutAnEmptyIncludeList(): void
    {
        $this->scenario('list');
        $this->client(['apiKey' => 'k', 'organization' => 'o'])->paymentGroups->page(['include' => [], 'limit' => 5]);
        $this->assertSame('limit=5', $this->seen()[0]['query']);
    }

    #[Test]
    public function returnsTheRedirectTargetOfALocationOperationWithoutFollowingIt(): void
    {
        $this->scenario('location');
        $resource = $this->client(['apiKey' => 'secret_key', 'organization' => 'o'])->walletPass;
        $ctx = (fn () => $this->ctx)->call($resource);
        $run = fn (string $id) => $ctx->send(
            new \Tillor\Internal\Operation('walletPass.google', 'GET', true, true, ['id'], 'organizationId', []),
            [$id],
            static fn ($a, array $p) => new \Tillor\Generated\Orgs\Item\WalletPass\AccessMethods\Item\Google\GoogleRequestBuilder($p, $a),
            fn ($b, $c) => $ctx->location($b->toGetRequestInformation($c), ['404' => [\Tillor\Generated\Models\TillorError::class, 'createFromDiscriminatorValue']]),
            'Tillor\\Generated\\Orgs\\Item\\WalletPass\\AccessMethods\\Item\\Google\\GoogleRequestBuilderGetRequestConfiguration',
            [],
            null,
        );

        $this->assertSame('https://pay.google.com/gp/v/save/eyJhbGciOi', $run('am_1'));
        $this->assertCount(1, $this->seen());
        $this->assertSame('/orgs/o/wallet-pass/access-methods/am_1/google', $this->seen()[0]['path']);
        $this->assertSame(self::$baseUrl . '/api/wallet/landing?x=1', $run('am_rel'));
        try {
            $run('am_x');
            $this->fail('no exception for a 404');
        } catch (TillorApiException $e) {
            $this->assertSame(404, $e->statusCode);
            $this->assertSame('ACCESS_METHOD_NOT_FOUND', $e->domainCode);
        }
    }

    #[Test]
    public function takesTheBaseUrlAsTheApiRoot(): void
    {
        $this->assertSame('https://api.tillor.eu', Tillor::normalizeBaseUrl('https://api.tillor.eu/'));
        $this->assertSame('https://tillor.eu/api', Tillor::normalizeBaseUrl('https://tillor.eu/api/'));
        $this->assertSame('https://tillor.eu/api', Tillor::normalizeBaseUrl('https://tillor.eu'));
        $this->assertSame('https://staging.tillor.eu/api', Tillor::normalizeBaseUrl('https://staging.tillor.eu/api'));
        $this->assertSame('https://tillor.test', Tillor::normalizeBaseUrl('https://tillor.test'));
        $this->expectException(TillorConfigurationException::class);
        Tillor::normalizeBaseUrl('https://api.tillor.eu?x=1');
    }

    #[Test]
    public function returnsFreeJsonAsPlainArraysAndSendsItBack(): void
    {
        $this->scenario('metadata');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $group = $tillor->paymentGroups->page()->items[0];
        $this->assertSame(['externalShiftId' => 's1', 'n' => 2, 'tags' => ['a', 'b']], $group->getMetadata());

        $this->scenario('echo');
        $created = $tillor->paymentGroups->create(['name' => 'Shift', 'metadata' => ['externalShiftId' => 's2', 'nested' => ['x' => true]]]);
        $this->assertSame(['externalShiftId' => 's2', 'nested' => ['x' => true]], json_decode($this->seen()[0]['body'], true)['metadata']);
        $this->assertSame(['externalShiftId' => 's2', 'nested' => ['x' => true]], $created->getMetadata());
    }

    #[Test]
    public function acceptsABaseUrlWithAPath(): void
    {
        $this->scenario('get');
        foreach ([self::$baseUrl . '/api', self::$baseUrl . '/api/'] as $base) {
            $this->client(['apiKey' => 'k', 'organization' => 'o', 'baseUrl' => $base])->paymentGroups->get('pg_9');
        }
        $this->assertSame(['/api/orgs/o/payment-groups/pg_9', '/api/orgs/o/payment-groups/pg_9'], array_column($this->seen(), 'path'));
    }

    #[Test]
    public function sendsAPlainArrayBodyAsTheCallerWroteIt(): void
    {
        $this->scenario('echo');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $tillor->accessMethods->create([
            'value' => 'QR-1',
            'type' => 'QR',
            'customFields' => ['deposit' => 25.0],
            'periodFrom' => new \DateTimeImmutable('2026-07-01T10:00:00+02:00'),
        ]);
        // No schema defaults (autoConvertToLpr, doNotAutoExtend, quantity, status), same order, 25.0 kept.
        $this->assertSame(
            '{"value":"QR-1","type":"QR","customFields":{"deposit":25.0},"periodFrom":"2026-07-01T08:00:00.000Z"}',
            $this->seen()[0]['body'],
        );
        $this->assertSame('application/json', $this->seen()[0]['headers']['content-type']);

        $this->scenario('echo');
        $tillor->paymentGroups->create([]);
        $this->assertSame('{}', $this->seen()[0]['body']);

        $this->scenario('echo');
        $model = new \Tillor\Generated\Orgs\Item\AccessMethods\AccessMethodsPostRequestBody();
        $model->setValue('QR-2');
        $tillor->accessMethods->create($model);
        $sent = json_decode($this->seen()[0]['body'], true);
        $this->assertSame('QR-2', $sent['value']);
        $this->assertFalse($sent['autoConvertToLpr'], 'a model instance still serializes as the model');
    }

    #[Test]
    public function passesTheConnectTimeoutFromTheClientAndPerRequest(): void
    {
        $seen = [];
        $handler = function (RequestInterface $request, array $options) use (&$seen) {
            $seen[] = $options;
            return Create::promiseFor(new Response(200, ['Content-Type' => 'application/json'], '{"id":"pg_1"}'));
        };
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o', 'handler' => $handler, 'timeout' => 9, 'connectTimeout' => 2.5]);
        $tillor->paymentGroups->get('pg_1');
        $tillor->paymentGroups->get('pg_1', [], ['connectTimeout' => 0.5]);
        $tillor->paymentGroups->get('pg_1', [], new \Tillor\RequestOptions(connectTimeout: 1));
        $this->assertSame([2.5, 0.5, 1.0], array_column($seen, 'connect_timeout'));
        $this->assertSame([9.0, 9.0, 9.0], array_column($seen, 'timeout'));

        $seen = [];
        $this->client(['apiKey' => 'k', 'organization' => 'o', 'handler' => $handler])->paymentGroups->get('pg_1');
        $this->assertArrayNotHasKey('connect_timeout', $seen[0]);
    }

    #[Test]
    public function readsAJsonBodyThatCameWithoutAContentType(): void
    {
        $group = $this->client(['apiKey' => 'k', 'organization' => 'o', 'handler' => fn () => Create::promiseFor(new Response(200, [], '{"id":"pg_7"}'))])
            ->paymentGroups->get('pg_7');
        $this->assertSame('pg_7', $group?->getId());
    }

    #[Test]
    public function throwsInsteadOfReturningNullForABodyItCannotRead(): void
    {
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o', 'handler' => fn () => Create::promiseFor(new Response(200, [], 'OK, saved'))]);
        try {
            $tillor->paymentGroups->get('pg_7');
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(200, $e->statusCode);
            $this->assertSame('o', $e->organizationId);
            $this->assertStringContainsString('no Content-Type', $e->getMessage());
            $this->assertStringContainsString('OK, saved', $e->getMessage());
        }
    }

    #[Test]
    public function readsAResponseBodyAHandlerHasAlreadyRead(): void
    {
        $handler = function () {
            $response = new Response(200, ['Content-Type' => 'application/json'], '{"id":"pg_8"}');
            $response->getBody()->getContents();
            return Create::promiseFor($response);
        };
        $this->assertSame('pg_8', $this->client(['apiKey' => 'k', 'organization' => 'o', 'handler' => $handler])->paymentGroups->get('pg_8')?->getId());

        $stream = \GuzzleHttp\Psr7\Utils::streamFor('{"id":"pg_9"}');
        $stream->getContents();
        $node = (new \Tillor\Internal\JsonParseNodeFactory())->getRootParseNode('application/json', $stream);
        $this->assertSame('pg_9', $node->getChildNode('id')?->getStringValue());
    }

    #[Test]
    public function runsCallsConcurrentlyAndKeepsTheirKeys(): void
    {
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $other = $tillor->organization('org_2');
        // php -S does not always hand every connection to a free worker (now and then it serves all four one
        // by one), so count overlap rather than demand all four, and give the server three tries. Calls that
        // ran one after the other would never overlap.
        for ($try = 1, $overlap = 0; $try <= 3 && $overlap < 2; $try++) {
            $this->scenario('parallel');
            $results = $tillor->concurrently([
                'a' => fn () => $tillor->paymentGroups->get('pg_a')?->getId(),
                'b' => fn () => $tillor->paymentGroups->get('pg_b')?->getId(),
                7 => fn () => $other->paymentGroups->get('pg_c')?->getId(),
                'd' => fn () => $tillor->paymentGroups->get('pg_d')?->getId(),
            ]);
            $this->assertSame(['a' => 'pg_a', 'b' => 'pg_b', 7 => 'pg_c', 'd' => 'pg_d'], $results);
            $timings = array_map(fn ($l) => json_decode($l, true), file(self::$dir . '/timings.jsonl', FILE_IGNORE_NEW_LINES));
            $this->assertCount(4, $timings);
            $overlap = self::peakOverlap($timings);
        }
        $this->assertGreaterThanOrEqual(2, $overlap, 'requests were in flight at the same time');
        $this->assertContains('/orgs/org_2/payment-groups/pg_c', array_column($timings, 'path'));

        // The same client still makes ordinary blocking calls afterwards.
        $this->scenario('get');
        $this->assertSame('pg_9', $tillor->paymentGroups->get('pg_9')?->getId());
    }

    #[Test]
    public function limitsHowManyCallsRunAtOnce(): void
    {
        $this->scenario('parallel');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $calls = [];
        foreach (['pg_1', 'pg_2', 'pg_3', 'pg_4'] as $id) {
            $calls[$id] = fn () => $tillor->paymentGroups->get($id)?->getId();
        }
        $this->assertSame(['pg_1' => 'pg_1', 'pg_2' => 'pg_2', 'pg_3' => 'pg_3', 'pg_4' => 'pg_4'], $tillor->concurrently($calls, 2));
        $timings = array_map(fn ($l) => json_decode($l, true), file(self::$dir . '/timings.jsonl', FILE_IGNORE_NEW_LINES));
        $this->assertLessThanOrEqual(2, self::peakOverlap($timings));
    }

    #[Test]
    public function acceptsNewerKiotaReleasesInsteadOfPinningOne(): void
    {
        // An exact pin locks every app on one Kiota build and the dependencies it pins.
        $require = json_decode((string) file_get_contents(__DIR__ . '/../composer.json'), true)['require'];
        $this->assertMatchesRegularExpression('/^\^2\.\d+(\.\d+)?$/', $require['microsoft/kiota-bundle']);
        $this->assertArrayNotHasKey('php-http/promise', $require);
    }

    /** @param list<array{start: float, end: float}> $timings The most requests the server was handling at one moment. */
    private static function peakOverlap(array $timings): int
    {
        return max(array_map(fn ($t) => count(array_filter($timings, fn ($o) => $o['start'] <= $t['start'] && $o['end'] > $t['start'])), $timings));
    }

    #[Test]
    public function mapsErrorsInsideConcurrentlyAndLetsTheOtherCallsFinish(): void
    {
        $this->scenario('parallel');
        $tillor = $this->client(['apiKey' => 'k', 'organization' => 'o']);
        $finished = [];
        try {
            $tillor->concurrently([
                'ok' => function () use ($tillor, &$finished) {
                    $finished[] = $tillor->paymentGroups->get('pg_ok')?->getId();
                },
                'refused' => fn () => $tillor->paymentGroups->get('pg_conflict'),
                'caught' => function () use ($tillor, &$finished) {
                    try {
                        $tillor->paymentGroups->get('pg_conflict');
                    } catch (TillorApiException $e) {
                        $finished[] = $e->domainCode;
                    }
                },
            ]);
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(409, $e->statusCode);
            $this->assertSame('PAYMENT_GROUP_ASSIGNED', $e->domainCode);
            $this->assertSame('o', $e->organizationId);
        }
        sort($finished);
        $this->assertSame(['PAYMENT_GROUP_ASSIGNED', 'pg_ok'], $finished);
    }

    #[Test]
    public function retriesInsideConcurrentlyWithoutHoldingUpTheOtherCalls(): void
    {
        $this->scenario('down');
        $retries = [];
        // The default sleep: inside concurrently() the backoff waits without blocking.
        $tillor = new Tillor(['baseUrl' => self::$baseUrl, 'apiKey' => 'k', 'organization' => 'o', 'retry' => ['maxRetries' => 2, 'baseDelay' => 0.01, 'maxDelay' => 0.02],
            'hooks' => ['onRetry' => function ($e) use (&$retries) {
                $retries[] = $e['reason'];
            }]]);
        try {
            $tillor->concurrently(['a' => fn () => $tillor->paymentGroups->get('pg_1'), 'b' => fn () => $tillor->paymentGroups->get('pg_2')]);
            $this->fail('no exception');
        } catch (TillorApiException $e) {
            $this->assertSame(503, $e->statusCode);
        }
        $this->assertSame(['HTTP 503', 'HTTP 503', 'HTTP 503', 'HTTP 503'], $retries);
        $this->assertCount(6, $this->seen());
    }
}

/** The query string as sent, with only the bracket escapes undone. */
function urldecode_brackets(string $query): string
{
    return str_ireplace(['%5B', '%5D'], ['[', ']'], $query);
}
