# Changelog

## 0.3.0 (2026-12-16)

- Breaking: query arguments are serialized by the SDK from the spec's parameter list; an unknown key throws. The docblocks carry phpstan shapes from the spec.
- Fix: deepObject query parameters (`metadata`, `{in, notIn}`, `{from, to}`, numeric ranges) were silently left out of the request. They are now sent in the bracket notation the API reads (`metadata[externalShiftId]=…`, `status[in][0]=…`), and a value a query string cannot carry throws instead of being dropped.
- Free-form JSON (`getMetadata()`, custom fields) comes back as a plain PHP array.
- `baseUrl` accepts `https://tillor.eu/api` or any base with a path.
- An operation the API answers with a redirect (a document's PDF or download) follows it and returns the file; credentials stay on the API host.

## 0.1.0

- First release, generated from the Tillor API spec.
