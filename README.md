# Tillor SDK for PHP

The official client for the [Tillor API](https://docs.tillor.eu/ontwikkelaars), generated from
the public OpenAPI spec. Typed responses, plain arrays for requests, one exception type,
auto-pagination, retries and per-organization clients.

## Install

```bash
composer require tillor/tillor-php
```

PHP 8.2 or newer.

The generated code runs on [Kiota](https://github.com/microsoft/kiota-abstractions-php), which
requires `php-http/promise` 1.2.x. An app that has 1.3.x locked (it comes with `php-http/guzzle7-adapter`
and other HTTPlug packages) gets a conflict from a plain `composer require`; let Composer move it to
1.2.x, which has the same runtime code:

```bash
composer require tillor/tillor-php --with-all-dependencies
```

## Quick start

```php
$tillor = new \Tillor\Tillor(['apiKey' => getenv('TILLOR_API_KEY'), 'organization' => 'camping-de-wilg']);
$page = $tillor->customers->page(['search' => 'Peeters', 'limit' => 25]);
foreach ($page as $customer) echo $customer->getId(), PHP_EOL;
```

`organization` takes the organization's id or its slug. Request bodies are plain arrays (or the
generated model); responses are the generated models with getters (and `toArray()`, see Models as arrays). Every resource method declares its return type: the model, `?Model` where the API can answer without a body, `array`, `Page`, `PageIterator`, `string`, `StreamInterface` or `void`.

A plain array is sent as you wrote it, JSON-encoded as is: a field you leave out is not sent (the API
applies its own default), keys keep their order and `25.0` stays `25.0`. Dates in it are sent as UTC
(`2026-07-01T08:00:00.000Z`) and enums as their value. A generated model instance is sent as the model
serializes, including the defaults its constructor sets:

```php
$tillor->accessMethods->create(['type' => 'QR', 'value' => 'QR-1']);
// {"type":"QR","value":"QR-1"}
```

`baseUrl` is the API root, the part of the URL before `/orgs/...`. It defaults to
`https://api.tillor.eu`; `https://tillor.eu/api` works too. For any other host (staging, a local
server, a proxy) pass the whole root including its path, e.g. `'baseUrl' => 'https://tillor.test/api'`: the SDK adds nothing to it, so
`https://tillor.test` calls `https://tillor.test/orgs/...`. The one shortcut is the bare
`https://tillor.eu`, which gets the `/api` the site serves the API under. A trailing slash is ignored.
An empty string or `null` means the default, so `'baseUrl' => config('services.tillor.base_url')` needs
no fallback. A malformed one (no `http(s)://`, a query or fragment) does not fail `new Tillor()`, so a DI
container can always build the client: the first request throws `TillorConfigurationException` with
the reason, and nothing is sent.

## Organizations and credentials

Every organization-scoped call needs an organization: set a default on the client, or make a
scoped client. A call without one throws `TillorConfigurationException` before any request is sent.

```php
$wilg = $tillor->organization('camping-de-wilg');
$invoice = $wilg->invoices->get('inv_123');
```

Scoped clients share one connection pool. For an integration that acts for many organizations
with OAuth, give each its own token, or a callback the SDK calls per organization (cached until
it expires, called again once on a 401):

```php
$tenant = $tillor->organization($orgId, ['accessToken' => tokenFor($orgId)]);

$platform = new \Tillor\Tillor([
    'credentials' => fn (?string $organizationId, bool $forceRefresh) =>
        new \Tillor\AccessToken($tokens->get($organizationId, $forceRefresh), new DateTimeImmutable('+1 hour')),
]);
```

## Pagination

```php
$first = $tillor->customers->page(['status' => 'VIP']);
$second = $first->nextPage();                    // null on the last page

foreach ($tillor->customers->iterate(['status' => 'VIP']) as $customer) {
    echo $customer->getId(), PHP_EOL;
}
$ten = $tillor->customers->iterate()->toArray(10);
```

## Filters

Query parameters are a plain array keyed by the API's parameter names; the docblock of each method
lists them with the shapes the API takes. Object filters are sent in bracket notation:

```php
$tillor->paymentGroups->page(['metadata' => ['externalShiftId' => 'shift-42'], 'limit' => 5]);
// GET /orgs/{org}/payment-groups?metadata[externalShiftId]=shift-42&limit=5

$tillor->invoices->page([
    'paymentStatus' => ['in' => ['UNPAID', 'PARTIALLY_PAID']],   // or 'UNPAID', or ['UNPAID', 'PAID']
    'createdAt' => ['from' => new DateTimeImmutable('2026-01-01'), 'to' => '2026-06-30'],
    'dueDate' => null,                                             // IS NULL
]);
```

A parameter the operation does not have, an empty filter list, or a value a query string cannot
carry throws `TillorConfigurationException`; nothing is dropped silently. An empty `include` or
`fields` list is left out, since it only asks for nothing extra; an empty filter list
(`'status' => []`) throws, because leaving a filter out would widen the result. Dates are sent in UTC.

Free-form JSON (`metadata`, translations, any property without a fixed shape) reads and writes as
plain PHP values: `$group->getMetadata()` is an array, and `['metadata' => [...]]` in a request body is
sent as given.

## Errors

```php
try {
    $tillor->paymentGroups->delete('pg_1');
} catch (\Tillor\TillorApiException $e) {
    echo $e->statusCode, ' ', $e->domainCode, ' ', $e->getMessage(), ' ', $e->traceId, ' ', $e->organizationId;
}
```

`domainCode` names the specific error and stays stable across messages; `field` and `issues`
describe a validation error; `traceId` is what Tillor support asks for. Network failures and
timeouts throw `TillorConnectionException` (`timedOut`), setup mistakes
`TillorConfigurationException`.

`getStatusCode()`, `getHeaders()` and `getRawBody()` give the response as it came, for logging an
answer that is not a Tillor error (a proxy's HTML page):

```php
} catch (\Tillor\TillorApiException $e) {
    $logger->error("Tillor HTTP {$e->getStatusCode()}: {$e->getRawBody()}");
}
```

Every error status throws `TillorApiException`, also one the spec has no error for (418, 502 from a
proxy). Its message is then `Tillor API returned HTTP 502`, followed by the body's `message` when it
has one, else the start of the body (tags and whitespace stripped, cut at 200 characters). A list
response without `items` throws `TillorUnexpectedResponseException` (a `TillorApiException`) with the
status and the raw body, instead of reading as an empty page; `items: []` is an empty page.

## Models as arrays

Every model has `toArray()` and is `JsonSerializable`: the response in the API's JSON shape, ready for
a cache, a view or `response()->json()`.

```php
$group = $tillor->paymentGroups->get('pg_1');
$group->toArray();   // ['id' => 'pg_1', 'status' => 'OPEN', 'createdAt' => '2026-07-01T08:00:00.000Z', ...]
json_encode($group); // the same, as JSON

$page = $tillor->customers->page(['limit' => 25]);
$page->toArray();    // ['items' => [[...], ...], 'meta' => ['page' => 1, ...]], as the API sent it
array_map(fn ($c) => $c->toArray(), $page->items);
json_encode($tillor->customers->iterate()->toArray(100));
```

- Keys are the API's field names, in the order the API sent them; nested models and lists are arrays.
- Enums are their value (`'OPEN'`), dates the API's ISO string (`2026-07-01T08:00:00.000Z` in UTC,
  `2026-07-01` for a date), free-form JSON (`metadata`) the plain value, a field this SDK version does
  not know yet is kept as it came. Numbers are as `json_decode()` reads them: `12.5` is a float, `12`
  an int.
- A field that came as `null` is `null`. A field that did not come, or that you never set on a model you
  built yourself, is left out: `toArray()` never invents a `null` the API did not send.
- `json_decode(json_encode($model), true) === $model->toArray()`, except that a model without fields
  encodes as `{}`.
- A union that holds a string or a number (`Terrain_geoJsonMember9_features_id`) has no `toArray()`;
  `json_encode()` writes its value.

## Concurrent calls

`concurrently()` runs calls side by side, like Laravel's `Http::pool`, and returns their results under
the same keys. Each callable makes ordinary SDK calls; while one waits on the network the others send
theirs. Errors, retries, hooks and pagination behave as for a single call.

```php
$changes = $tillor->concurrently(array_combine($productIds, array_map(
    fn (string $id) => fn () => $tillor->productPriceChanges->list($id, ['timeout' => 8]),
    $productIds,
)));
// ['prod_1' => [...], 'prod_2' => [...], ...]

['customer' => $customer, 'invoices' => $invoices] = $tillor->concurrently([
    'customer' => fn () => $tillor->customers->get($customerId),
    'invoices' => fn () => $tillor->invoices->iterate(['customerId' => $customerId])->toArray(),
], limit: 5);
```

At most `limit` calls (default 10) run at once. When a callable throws, the others still finish and then
the first exception (in the order of the array) is thrown. To keep a failure as a result instead, catch
inside the callable:

```php
$results = $tillor->concurrently(array_map(fn (string $id) => function () use ($tillor, $id) {
    try {
        return $tillor->products->get($id);
    } catch (\Tillor\TillorException $e) {
        return $e;
    }
}, $ids));
```

Calls run in PHP fibers on Guzzle's curl multi handler. With a custom `handler` that answers
synchronously, the calls still work but one after the other.

## Files

```php
$tillor->documents->upload([
    'file' => \Tillor\FileInput::fromPath('/tmp/contract.pdf'),
    'customerId' => 'cus_123',
]);
```

## Retries, timeouts and hooks

GET, HEAD, PUT and DELETE are retried on 429, 500, 502, 503, 504 and network errors, with
exponential backoff and full jitter; `Retry-After` is honoured up to 60 s. Defaults: 3 retries,
30 s per attempt. `connectTimeout` limits how long one attempt may take to connect (unset, the HTTP
handler's own limit applies); a connection that is not made in time is a `TillorConnectionException`
with `timedOut`, retried like other network errors. Both also go per call:
`['timeout' => 5, 'connectTimeout' => 1]` or `new RequestOptions(connectTimeout: 1)`.

```php
$tillor = new \Tillor\Tillor([
    'apiKey' => $key,
    'timeout' => 10,
    'connectTimeout' => 2,
    'retry' => ['maxRetries' => 5],
    'hooks' => ['onRetry' => fn (array $e) => $logger->warning('retry', $e)],
]);
$tillor->payments->create($body, ['idempotencyKey' => bin2hex(random_bytes(16))]);
```

> The Tillor API does not deduplicate on `Idempotency-Key` yet. Passing one makes the SDK retry a POST or PATCH, so a request that reached the server before the connection dropped can run twice. Only pass it where a duplicate is harmless.

An operation the API answers with a redirect (a document's PDF or download) follows it and returns
the file: `$pdf = $tillor->documents->getPdf($documentId); // StreamInterface`. Credentials and your extra headers go only to the API's own host, never to the host a
redirect points at (signed download URLs). An operation whose redirect leads to a page meant for a browser (marked `x-tillor-sdk.redirect: "location"` in the spec) is not followed: it returns the URL the redirect points at, as a string. An enum value this version does not know yet reads as `null`
instead of failing the whole response. An answer whose body the SDK cannot read (no `Content-Type` and
not JSON) throws `TillorApiException`; a JSON body without a `Content-Type` is read as JSON.

## How this SDK is made

Everything under `src/Generated/` and `src/Resources/` is generated; do not edit it by hand.

- `codegen/` holds the generator setup, identical in all four Tillor SDK repos: the pinned
  [Kiota](https://github.com/microsoft/kiota) version (1.39.0, checked by SHA-256), the spec
  check and the facade emitter for each language.
- `openapi/openapi.json` is the spec the code was generated from.
- `node codegen/generate.mjs --lang php` regenerates from https://tillor.eu/api/openapi.json
  (`--spec <file>` for a local copy). Node.js 20 or newer. The run stops with a list when the spec
  has a shape the generator cannot handle; that is fixed in the spec, never patched here.
- `.forgejo/workflows/sync.yml` keeps the SDK in step with the API on its own (see Releasing).

## Releasing

Releases are automatic; nobody tags by hand. `.forgejo/workflows/sync.yml` runs every hour (and on
demand) and compares https://tillor.eu/api/openapi.json with `openapi/openapi.json`. When the spec
changed it:

1. regenerates the code with the pinned Kiota (`node codegen/sync.mjs apply --lang php`);
2. bumps the version: while the SDK is 0.x, minor when [oasdiff](https://github.com/oasdiff/oasdiff)
   finds a breaking change and patch otherwise (`node codegen/version.mjs --lang php` prints it);
3. adds an entry to `CHANGELOG.md`;
4. builds and runs the tests, then commits `sync with API spec <hash>`, tags `vX.Y.Z` and pushes both;
5. has no registry step: the push mirror carries the tag to github.com/tillor-bv/tillor-sdk-php and Packagist reads `tillor/tillor-php` from there. With `PACKAGIST_TOKEN` and the variable `PACKAGIST_USERNAME` set, the job also pings Packagist.

A failing build or test leaves no commit and no tag. One sync runs at a time. A finished release gets
a Forgejo release on its tag; a tag without one (a publish that failed halfway) is published again
on the next run. A version in the repo that has no tag yet (the first release) is tagged and
published the same way. A change to the SDK's own code without a spec change does not release by
itself.

| Secret / variable | What |
|---|---|
| `PACKAGIST_TOKEN` (secret, optional) | Packagist API token, to update right away instead of waiting for the GitHub hook |
| `PACKAGIST_USERNAME` (variable, optional) | The Packagist user that token belongs to |

Without them nothing fails; Packagist updates from the GitHub hook.
