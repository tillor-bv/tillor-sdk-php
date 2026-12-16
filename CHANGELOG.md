# Changelog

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
