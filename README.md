# Tillor SDK for PHP

The official client for the [Tillor API](https://docs.tillor.eu/ontwikkelaars), generated from
the public OpenAPI spec. Typed responses, plain arrays for requests, one exception type,
auto-pagination, retries and per-organization clients.

## Install

```bash
composer require tillor/tillor-php
```

PHP 8.2 or newer.

## Quick start

```php
$tillor = new \Tillor\Tillor(['apiKey' => getenv('TILLOR_API_KEY'), 'organization' => 'camping-de-wilg']);
$page = $tillor->customers->page(['search' => 'Peeters', 'limit' => 25]);
foreach ($page as $customer) echo $customer->getId(), PHP_EOL;
```

`organization` takes the organization's id or its slug. Request bodies are plain arrays (or the
generated model); responses are the generated models with getters.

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
$first = $tillor->customers->page(['status' => 'ACTIVE']);
$second = $first->nextPage();                    // null on the last page

foreach ($tillor->customers->iterate(['status' => 'ACTIVE']) as $customer) {
    echo $customer->getId(), PHP_EOL;
}
$ten = $tillor->customers->iterate()->toArray(10);
```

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
30 s per attempt.

```php
$tillor = new \Tillor\Tillor([
    'apiKey' => $key,
    'timeout' => 10,
    'retry' => ['maxRetries' => 5],
    'hooks' => ['onRetry' => fn (array $e) => $logger->warning('retry', $e)],
]);
$tillor->payments->create($body, ['idempotencyKey' => bin2hex(random_bytes(16))]);
```

> The Tillor API does not deduplicate on `Idempotency-Key` yet. Passing one makes the SDK retry a POST or PATCH, so a request that reached the server before the connection dropped can run twice. Only pass it where a duplicate is harmless.

Credentials and your extra headers go only to the API's own host, never to the host a redirect
points at (signed download URLs). An enum value this version does not know yet reads as `null`
instead of failing the whole response.

## How this SDK is made

Everything under `src/Generated/` and `src/Resources/` is generated; do not edit it by hand.

- `codegen/` holds the generator setup, identical in all four Tillor SDK repos: the pinned
  [Kiota](https://github.com/microsoft/kiota) version (1.39.0, checked by SHA-256), the spec
  check and the facade emitter for each language.
- `openapi/openapi.json` is the spec the code was generated from.
- `node codegen/generate.mjs --lang php` regenerates from https://tillor.eu/api/openapi.json
  (`--spec <file>` for a local copy). Node.js 20 or newer. The run stops with a list when the spec
  has a shape the generator cannot handle; that is fixed in the spec, never patched here.
- The nightly workflow `.forgejo/workflows/regen.yml` does the same, and when the SDK changed it
  bumps the minor version, builds, runs the smoke tests and opens a pull request from
  `regen/openapi`.

## Releasing

Releases are manual: push a tag `vX.Y.Z` on Forgejo that matches the version in the repo
(`node codegen/version.mjs --lang php` prints it). `.forgejo/workflows/release.yml` then
runs the tests and waits until the GitHub mirror (`tillor-bv/tillor-sdk-php`) carries the tag; Packagist reads `tillor/tillor-php` from there. There is no publish step.

| Secret / variable | What |
|---|---|
| `PACKAGIST_TOKEN` (secret, optional) | Packagist API token, to force the update instead of waiting for the GitHub hook |
| `PACKAGIST_USERNAME` (variable, optional) | The Packagist user that token belongs to |

The workflow fails with the name of the missing secret when one is not set.
