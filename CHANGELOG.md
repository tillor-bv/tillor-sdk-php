# Changelog

## 0.14.0 (2026-12-19)

- Sync with API spec bf5f7d6020e4 (info.version 1.0.0).
- Breaking: 69 change(s) found by oasdiff and in the SDK names, e.g. POST /orgs/{organizationId}/comments: removed the required property `createdBy/email` from the response with the `200` status.
- Added: GET /orgs/{organizationId}/task-shares, POST /orgs/{organizationId}/task-shares/{id}/revoke, POST /orgs/{organizationId}/webhooks/{id}/rotate-secret.

## 0.13.0 (2026-12-19)

- Sync with API spec 8b3e5fb3273b (info.version 1.0.0).
- Breaking: 818 change(s) found by oasdiff and in the SDK names, e.g. GET /account/me: the security scope `tillor:api` was added to the endpoint's security scheme `OAuth2`.
- Added: GET /orgs/{organizationId}/connector-device-keys/overview, POST /orgs/{organizationId}/connector-device-key-requests/{id}/approve, POST /orgs/{organizationId}/connector-device-key-requests/{id}/reject.

## 0.12.0 (2026-12-19)

- Sync with API spec 2ba5d2b7d9af (info.version 1.0.0).
- Breaking: 127 change(s) found by oasdiff and in the SDK names, e.g. GET /orgs/{organizationId}/access-controllers: added the new `CONNECTOR_DEVICE_KEY_ADOPTED` enum value to the `items/items/eventLogs/items/type` response property for the response status `200`.
- Added: GET /orgs/{organizationId}/connector-device-keys, POST /orgs/{organizationId}/connector-device-keys, POST /orgs/{organizationId}/connector-device-keys/{id}/revoke.

## 0.11.1 (2026-12-19)

- Sync with API spec 2db2a0f0c1c0 (info.version 1.0.0).

## 0.11.0 (2026-12-18)

- Sync with API spec b2d1a292bab3 (info.version 1.0.0).
- Breaking: 1 change(s) found by oasdiff and in the SDK names, e.g. POST /orgs/{organizationId}/terminals/{terminalId}/payments: the `amount` request property's exclusiveMinimum was set to `0.00`.

## 0.10.2 (2026-12-17)

- Sync with API spec 46fc402d0ba7 (info.version 1.0.0).

## 0.10.1 (2026-12-17)

- Sync with API spec 190e8ac25147 (info.version 1.0.0).

## 0.10.0 (2026-12-17)

- Sync with API spec ac342bfa996a (info.version 1.0.0).
- Breaking: 10 change(s) found by oasdiff and in the SDK names, e.g. GET /orgs/{organizationId}/controller-starts: added the new `NO_TARIFF` enum value to the `items/items/refusedReason` response property for the response status `200`.

## 0.9.1 (2026-12-17)

- Fix: a list of numbers (`guardAdditionalLedgers` on a product, GeoJSON coordinates, ...) that holds a whole number (`[700000]`) no longer throws `Collection of type=float contains value of type=int`; every value reads as a float. Codegen passes the element type to Kiota's collection reader, so every sync keeps it.

## 0.9.0 (2026-12-17)

- Every model has `toArray()` and implements `JsonSerializable`: the API's JSON shape with its field names in the order they came, nested models and lists as arrays, enums as their value, dates as the API's ISO strings, numbers as `json_decode()` reads them. A field that came as `null` stays `null`; a field that did not come (or was never set) is left out. `Page::toArray()` / `json_encode($page)` give the list response (`items`, `meta`). A union that holds a scalar has `jsonSerialize()` only. Wired in by codegen through a trait, so every sync keeps it.
- `TillorApiException::getRawBody()` (the body as it came), `getStatusCode()` and `getHeaders()`.
- Fix: a status the spec has no error class for (418, 502 from a proxy), or an error body Kiota cannot read (HTML on a 503), throws `TillorApiException` with the status and `Tillor API returned HTTP 502: <the API's message, or the start of the body>` instead of Kiota's "no error class is registered" text or a non-SDK exception. A JSON error body on such a status still fills `errorCode`, `domainCode` and `traceId`.
- Breaking: a list response without `items` throws `TillorUnexpectedResponseException` (a `TillorApiException`, with the status and raw body) instead of reading as an empty page. `items: []` is still an empty page.
- `new Tillor()` no longer throws for `baseUrl`: an empty string or `null` means the default, and a malformed one throws `TillorConfigurationException` at the first request (nothing is sent) instead of in the constructor.
- Breaking: resource methods declare native return types (`?Customer`, `?array`, `?string`, `?StreamInterface`, ...) instead of `mixed`, as their docblocks already said. An operation with a required query parameter no longer defaults `$query` to `[]`, so leaving it out fails in PHP instead of with a 400 from the API.

## 0.8.0 (2026-12-16)

- Sync with API spec 298e5e266ebc (info.version 1.0.0).
- Breaking: 1084 change(s) found by oasdiff and in the SDK names, e.g. POST /account/update-phone: request property `phone` list-of-types was narrowed by removing types `null` from media type `application/json`.

## 0.7.0 (2026-12-16)

- Sync with API spec 235cabddd10b (info.version 1.0.0).
- Breaking: 6 change(s) found by oasdiff and in the SDK names, e.g. POST /orgs/{organizationId}/invoices/{invoiceId}/payment-link: the `amount` request property's exclusiveMinimum was set to `0.00`.
- Added: GET /orgs/{organizationId}/nfc-tags/{nfcTagId}/top-up/{paymentId}.

## 0.6.0 (2026-12-16)

- `$tillor->concurrently([...callables], limit: 10)` runs SDK calls side by side (a replacement for Laravel's `Http::pool`) and returns their results under the same keys. Errors map to `TillorApiException` / `TillorConnectionException` and retries back off as for a single call; a retry's wait no longer holds up the other calls.
- `connectTimeout` (seconds per attempt), as a client option and per call next to `timeout`.
- Fix: a plain-array request body is sent as written. It went through the generated model, which added the schema defaults the caller left out (`accessMethods->create()` also sent `autoConvertToLpr`, `doNotAutoExtend`, `quantity`, `status`, ...), reordered keys and wrote `25.0` as `25`. A model instance is still sent as the model serializes.
- Fix: a JSON body without a `Content-Type` is read as JSON instead of returning `null`; a body that is neither labelled nor JSON throws `TillorApiException`.
- Fix: a response body a handler already read is read from the start instead of failing with "$rawResponse cannot be empty".
- `microsoft/kiota-bundle` is required as `^2.3.1` instead of exactly `2.3.1`. Kiota itself still requires `php-http/promise` 1.2.x: an app with 1.3.x locked installs with `composer require tillor/tillor-php --with-all-dependencies` (see the README).

## 0.5.0 (2026-12-16)

- Sync with API spec 51932578898f (info.version 1.0.0).
- Breaking: 306 change(s) found by oasdiff and in the SDK names, e.g. GET /orgs/{organizationId}/controller-starts: added the new `NOT_ALLOWED_HERE` enum value to the `items/items/refusedReason` response property for the response status `200`.

## 0.4.0 (2026-12-16)

- Sync with API spec fbc82412b2ce (info.version 1.0.0).
- Breaking: 3 change(s) found by oasdiff, e.g. walletPass.downloadAccessMethodGoogle now returns the redirect URL.

## 0.3.1 (2026-12-16)

- An empty `include` or `fields` list is left out instead of throwing. An empty filter list still throws, because leaving a filter out widens the result.
- `baseUrl` is the API root as given. Only the bare `https://tillor.eu` gets `/api`; any other host (staging, `https://tillor.test`) needs its own `/api` path, now stated in the README. A base with a query or fragment is refused.
- Operations marked `x-tillor-sdk.redirect: "location"` in the spec return the URL their redirect points at instead of following it. No operation is marked yet; when the spec marks one, the sync counts it as a breaking change.

## 0.3.0 (2026-12-16)

- Breaking: query arguments are serialized by the SDK from the spec's parameter list; an unknown key throws. The docblocks carry phpstan shapes from the spec.
- Fix: deepObject query parameters (`metadata`, `{in, notIn}`, `{from, to}`, numeric ranges) were silently left out of the request. They are now sent in the bracket notation the API reads (`metadata[externalShiftId]=…`, `status[in][0]=…`), and a value a query string cannot carry throws instead of being dropped.
- Free-form JSON (`getMetadata()`, custom fields) comes back as a plain PHP array.
- `baseUrl` accepts `https://tillor.eu/api` or any base with a path.
- An operation the API answers with a redirect (a document's PDF or download) follows it and returns the file; credentials stay on the API host.

## 0.1.0

- First release, generated from the Tillor API spec.
