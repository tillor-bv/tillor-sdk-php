<?php

declare(strict_types=1);

namespace Tillor\Tests;

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Tillor\Generated\Models\PaymentGroupWithRelations;
use Tillor\Generated\Models\PaymentGroupWithRelations_status;
use Tillor\Generated\Models\Terrain_geoJsonMember9_features_id;
use Tillor\Tillor;
use Tillor\TillorApiException;
use Tillor\TillorConfigurationException;
use Tillor\TillorUnexpectedResponseException;

/** Errors, list responses, models as arrays, baseUrl handling and native return types; no server needed. */
final class ResponseTest extends TestCase
{
    /** @var list<RequestInterface> */
    private array $sent = [];

    /** @param array<string, list<string>|string> $headers */
    private function answering(int $status, string $body, array $headers = ['Content-Type' => 'application/json'], array $options = []): Tillor
    {
        return new Tillor($options + [
            'apiKey' => 'k',
            'organization' => 'o',
            'retry' => ['maxRetries' => 0],
            'handler' => function (RequestInterface $request) use ($status, $body, $headers) {
                $this->sent[] = $request;
                return Create::promiseFor(new Response($status, $headers, $body));
            },
        ]);
    }

    private function apiError(callable $call): TillorApiException
    {
        try {
            $call();
        } catch (TillorApiException $e) {
            return $e;
        }
        self::fail('expected a TillorApiException');
    }

    // 1a. The raw response stays on the exception.

    #[Test]
    public function keepsTheRawBodyStatusAndHeadersOfAMappedError(): void
    {
        $body = '{"defined":true,"code":"CONFLICT","status":409,"message":"Group is assigned","data":{"domainCode":"PAYMENT_GROUP_ASSIGNED","traceId":"t-1"}}';
        $e = $this->apiError(fn () => $this->answering(409, $body, ['Content-Type' => 'application/json', 'X-Request-Id' => 'r-1'])->paymentGroups->delete('pg_1'));
        $this->assertSame($body, $e->getRawBody());
        $this->assertSame(409, $e->getStatusCode());
        $this->assertSame(['r-1'], $e->getHeaders()['X-Request-Id']);
        $this->assertSame('Group is assigned', $e->getMessage());
        $this->assertSame('PAYMENT_GROUP_ASSIGNED', $e->domainCode);
    }

    // 1b. A status without an error class reads as the API's status and message.

    #[Test]
    public function describesAStatusWithoutAnErrorClassInsteadOfKiotasText(): void
    {
        $e = $this->apiError(fn () => $this->answering(418, "I'm a teapot", ['Content-Type' => 'text/plain'])->paymentGroups->get('pg_1'));
        $this->assertSame("Tillor API returned HTTP 418: I'm a teapot", $e->getMessage());
        $this->assertSame(418, $e->statusCode);
        $this->assertSame(418, $e->getCode());
        $this->assertSame("I'm a teapot", $e->getRawBody());
    }

    #[Test]
    public function describesAnHtmlBadGatewayByItsText(): void
    {
        $html = "<html>\n<head><title>502 Bad Gateway</title><style>body{color:red}</style></head>\n<body>\n<center><h1>502 Bad Gateway</h1></center>\n<hr><center>nginx</center>\n</body>\n</html>";
        $e = $this->apiError(fn () => $this->answering(502, $html, ['Content-Type' => 'text/html'])->paymentGroups->get('pg_1'));
        $this->assertSame('Tillor API returned HTTP 502: 502 Bad Gateway nginx', $e->getMessage());
        $this->assertSame(502, $e->statusCode);
        $this->assertSame($html, $e->getRawBody());
        $this->assertStringNotContainsString('no error class', $e->getMessage());
    }

    #[Test]
    public function readsAMappedStatusWhoseBodyIsHtmlAsATillorApiException(): void
    {
        // 503 has an error class, but the proxy answered with a page Kiota has no parser for.
        $e = $this->apiError(fn () => $this->answering(503, '<h1>Service Unavailable</h1>', ['Content-Type' => 'text/html; charset=utf-8'])->paymentGroups->get('pg_1'));
        $this->assertSame('Tillor API returned HTTP 503: Service Unavailable', $e->getMessage());
        $this->assertSame(503, $e->statusCode);
    }

    #[Test]
    public function takesTheMessageAndCodesOfATillorErrorBodyOnAnUnmappedStatus(): void
    {
        $body = '{"code":"BAD_GATEWAY","status":502,"message":"Upstream timed out","data":{"domainCode":"UPSTREAM_TIMEOUT","traceId":"t-9"}}';
        $e = $this->apiError(fn () => $this->answering(502, $body)->paymentGroups->get('pg_1'));
        $this->assertSame('Tillor API returned HTTP 502: Upstream timed out', $e->getMessage());
        $this->assertSame('BAD_GATEWAY', $e->errorCode);
        $this->assertSame('UPSTREAM_TIMEOUT', $e->domainCode);
        $this->assertSame('t-9', $e->traceId);
    }

    #[Test]
    public function cutsALongBodyAndSaysOnlyTheStatusWithoutOne(): void
    {
        $e = $this->apiError(fn () => $this->answering(500, str_repeat('x', 500), ['Content-Type' => 'text/plain'])->paymentGroups->get('pg_1'));
        $this->assertSame('Tillor API returned HTTP 500: ' . str_repeat('x', 200) . '…', $e->getMessage());
        $this->assertSame(str_repeat('x', 500), $e->getRawBody());

        $e = $this->apiError(fn () => $this->answering(504, '', [])->paymentGroups->get('pg_1'));
        $this->assertSame('Tillor API returned HTTP 504', $e->getMessage());
        $this->assertSame(504, $e->statusCode);
    }

    // 1c. A list response without items is not an empty page.

    #[Test]
    public function throwsForAListResponseWithoutItems(): void
    {
        $body = '{"data":[{"id":"pg_1"}],"meta":{"page":1}}';
        $e = $this->apiError(fn () => $this->answering(200, $body)->paymentGroups->page());
        $this->assertInstanceOf(TillorUnexpectedResponseException::class, $e);
        $this->assertSame(200, $e->statusCode);
        $this->assertSame($body, $e->getRawBody());
        $this->assertStringStartsWith('Tillor API returned HTTP 200 without the items of a list (paymentGroups.list)', $e->getMessage());

        $e = $this->apiError(fn () => $this->answering(200, '{"items":null}')->paymentGroups->iterate()->toArray());
        $this->assertInstanceOf(TillorUnexpectedResponseException::class, $e);
    }

    #[Test]
    public function keepsAnEmptyItemsListAnEmptyPage(): void
    {
        $page = $this->answering(200, '{"items":[],"meta":{"page":1,"pageCount":1,"hasNextPage":false}}')->paymentGroups->page();
        $this->assertCount(0, $page);
        $this->assertNull($page->nextPage());
    }

    // 2. Models as arrays.

    private const PAYMENT_GROUP = <<<'JSON'
        {
          "id": "pg_1",
          "name": "Shift 42",
          "status": "ASSIGNED",
          "description": null,
          "invoiceId": "inv_1",
          "assignedAt": "2026-07-01T08:00:00.000Z",
          "createdAt": "2026-06-30T22:15:03.120Z",
          "updatedAt": "2026-07-01T08:00:00.000Z",
          "metadata": {"externalShiftId": "s-42", "tags": ["a", "b"], "nested": {"n": 2}},
          "totalAmount": 125.5,
          "invoice": {
            "id": "inv_1",
            "displayId": "F2026-0001",
            "amountTotal": 125.5,
            "amountPaid": 0,
            "currency": "EUR",
            "paidDate": null,
            "dueDate": "2026-07-15T00:00:00.000Z",
            "paymentStatus": "UNPAID"
          },
          "payments": [],
          "futureField": {"added": "later"}
        }
        JSON;

    #[Test]
    public function turnsAResponseBackIntoTheJsonItCameAs(): void
    {
        $group = $this->answering(200, self::PAYMENT_GROUP)->paymentGroups->get('pg_1');
        $original = json_decode(self::PAYMENT_GROUP, true);

        $array = $group->toArray();
        $this->assertSame($original, $array, 'same keys in the same order, same values and types');
        $this->assertSame('ASSIGNED', $array['status']);
        $this->assertSame('2026-07-01T08:00:00.000Z', $array['assignedAt']);
        $this->assertArrayHasKey('description', $array);
        $this->assertNull($array['description']);
        $this->assertSame(['externalShiftId' => 's-42', 'tags' => ['a', 'b'], 'nested' => ['n' => 2]], $array['metadata']);

        $this->assertInstanceOf(\JsonSerializable::class, $group);
        $this->assertSame(json_encode($original), json_encode($group, JSON_THROW_ON_ERROR));
    }

    #[Test]
    public function leavesOutWhatNeverCameAndWhatWasNeverSet(): void
    {
        $group = $this->answering(200, '{"id":"pg_1","status":"OPEN","description":null}')->paymentGroups->get('pg_1');
        $this->assertSame(['id' => 'pg_1', 'status' => 'OPEN', 'description' => null], $group->toArray());

        $built = new PaymentGroupWithRelations();
        $built->setName('By hand');
        $built->setStatus(new PaymentGroupWithRelations_status('OPEN'));
        $built->setAssignedAt(new \DateTime('2026-07-01 10:00:00', new \DateTimeZone('Europe/Brussels')));
        $built->setMetadata(['k' => 'v']);
        $this->assertSame(['assignedAt' => '2026-07-01T08:00:00.000Z', 'name' => 'By hand', 'status' => 'OPEN', 'metadata' => ['k' => 'v']], $built->toArray());
        $this->assertSame('{}', json_encode(new PaymentGroupWithRelations()));
        $this->assertSame([], (new PaymentGroupWithRelations())->toArray());
    }

    #[Test]
    public function writesAUnionThatHoldsAScalarAsItsValue(): void
    {
        $id = new Terrain_geoJsonMember9_features_id();
        $id->setString('feature-1');
        $this->assertSame('"feature-1"', json_encode($id));
        $this->assertFalse(method_exists($id, 'toArray'));
    }

    #[Test]
    public function turnsAPageAndAListOfModelsIntoArrays(): void
    {
        $body = '{"items":[{"id":"pg_1","status":"OPEN"},{"id":"pg_2","status":"ASSIGNED","description":null}],"meta":{"page":1,"limit":2,"total":2,"pageCount":1,"hasNextPage":false,"durationMs":3}}';
        $page = $this->answering(200, $body)->paymentGroups->page();
        $this->assertSame(json_decode($body, true), $page->toArray());
        $this->assertSame($body, json_encode($page));
        $this->assertSame([['id' => 'pg_1', 'status' => 'OPEN'], ['id' => 'pg_2', 'status' => 'ASSIGNED', 'description' => null]], array_map(fn ($g) => $g->toArray(), $page->items));
        $this->assertSame(json_encode(json_decode($body, true)['items']), json_encode($page->items));
    }

    #[Test]
    public function keepsTheOpeningHoursOverviewShape(): void
    {
        $body = '{"timeZone":"Europe/Brussels","today":"2026-12-17","schedules":[{"id":"regular","kind":"regular","range":null,"weekdays":{"monday":[{"startMinutes":540,"endMinutes":1020}],"tuesday":[],"wednesday":[],"thursday":[],"friday":[],"saturday":[],"sunday":[]},"current":true}],"upcoming":[{"date":"2026-12-25","weekday":"friday","source":"exception","holiday":{"id":"h1","name":"Kerstmis","startDate":"2026-12-25","endDate":"2026-12-25"},"blocks":[],"closed":true,"notice":true}]}';
        $overview = $this->answering(200, $body)->organizationSettings->getOpeningHoursOverview();
        $this->assertSame(json_decode($body, true), $overview?->toArray());
    }

    // 3. baseUrl.

    #[Test]
    public function buildsWithAMalformedBaseUrlAndFailsAtTheFirstRequest(): void
    {
        $tillor = new Tillor(['apiKey' => 'k', 'organization' => 'o', 'baseUrl' => 'api.tillor.eu', 'handler' => fn () => self::fail('nothing is sent')]);
        try {
            $tillor->paymentGroups->get('pg_1');
            self::fail('expected a TillorConfigurationException');
        } catch (TillorConfigurationException $e) {
            $this->assertSame("baseUrl must be an http(s) URL without query or fragment, like https://api.tillor.eu; got 'api.tillor.eu'", $e->getMessage());
        }
        $this->expectException(TillorConfigurationException::class);
        $tillor->organization('other')->customers->page();
    }

    #[Test]
    public function takesAnEmptyOrNullBaseUrlAsTheDefault(): void
    {
        foreach (['', '  ', null] as $base) {
            $this->sent = [];
            $this->answering(200, '{"id":"pg_1"}', options: ['baseUrl' => $base])->paymentGroups->get('pg_1');
            $this->assertSame('https://api.tillor.eu/orgs/o/payment-groups/pg_1', (string) $this->sent[0]->getUri());
        }
    }

    // 4. Native return types.

    #[Test]
    public function declaresANativeReturnTypeOnEveryResourceMethod(): void
    {
        $checked = 0;
        foreach (glob(dirname(__DIR__) . '/src/Resources/*Resource.php') as $file) {
            $class = new \ReflectionClass('Tillor\\Resources\\' . basename($file, '.php'));
            foreach ($class->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->getDeclaringClass()->getName() !== $class->getName()) {
                    continue;
                }
                $type = $method->getReturnType();
                $this->assertNotNull($type, $method->getName());
                $this->assertNotSame('mixed', (string) $type, "{$class->getShortName()}::{$method->getName()}");
                preg_match('/@return (\S+)/', (string) $method->getDocComment(), $doc);
                $expected = preg_replace('/<.*>/', '', $doc[1]);
                $expected = str_ends_with($expected, '|null') ? '?' . ltrim(substr($expected, 0, -5), '\\') : ltrim($expected, '\\');
                $this->assertSame($expected, (string) $type, "{$class->getShortName()}::{$method->getName()}");
                $checked++;
            }
        }
        $this->assertGreaterThan(500, $checked);
        $get = new \ReflectionMethod(\Tillor\Resources\PaymentGroupsResource::class, 'get');
        $this->assertSame('?' . PaymentGroupWithRelations::class, (string) $get->getReturnType());
    }

    #[Test]
    public function readsWholeNumbersInANumberListAsFloats(): void
    {
        $tillor = $this->answering(200, '{"items":[{"id":"prd_1","amountPerUnit":25,"guardAdditionalLedgers":[700000,700100.5]}],"meta":{"total":1}}');

        $product = iterator_to_array($tillor->products->page())[0];

        self::assertSame(25.0, $product->getAmountPerUnit());
        self::assertSame([700000.0, 700100.5], $product->getGuardAdditionalLedgers());
    }
}
