# Changelog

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
