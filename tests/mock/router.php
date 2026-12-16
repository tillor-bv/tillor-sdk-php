<?php

// Mock Tillor API for the smoke tests, run with `php -S`. The test writes the scenario name to
// $TILLOR_MOCK_DIR/scenario and reads every request back from $TILLOR_MOCK_DIR/seen.jsonl.

$dir = getenv('TILLOR_MOCK_DIR');
$scenario = trim((string) @file_get_contents("{$dir}/scenario"));
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
parse_str((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY), $query);
$headers = array_change_key_case(getallheaders(), CASE_LOWER);
$body = file_get_contents('php://input');
file_put_contents("{$dir}/seen.jsonl", json_encode([
    'method' => $_SERVER['REQUEST_METHOD'],
    'path' => $path,
    'query' => $_SERVER['QUERY_STRING'] ?? '',
    'headers' => $headers,
    'body' => $body,
]) . "\n", FILE_APPEND);
$calls = (int) @file_get_contents("{$dir}/calls") + 1;
file_put_contents("{$dir}/calls", (string) $calls);

$json = function (int $status, $data, array $extra = []): void {
    http_response_code($status);
    header('Content-Type: application/json');
    foreach ($extra as $k => $v) {
        header("{$k}: {$v}");
    }
    echo json_encode($data);
};
$meta = fn (int $page, int $pageCount) => [
    'page' => $page, 'limit' => 2, 'total' => $pageCount * 2, 'pageCount' => $pageCount, 'from' => 0, 'to' => 0, 'durationMs' => 1,
    'hasNextPage' => $page < $pageCount, 'hasPreviousPage' => $page > 1,
    'nextPage' => $page < $pageCount ? $page + 1 : null, 'previousPage' => $page > 1 ? $page - 1 : null,
];
$error = fn (int $status, string $code, string $message, array $data = []) => $json($status, [
    'defined' => true, 'code' => $code, 'status' => $status, 'message' => $message, 'data' => $data + ['traceId' => 't', 'spanId' => 's'],
]);

switch ($scenario) {
    case 'list':
        $json(200, ['items' => [['id' => 'pg_1', 'status' => 'OPEN']], 'meta' => $meta(1, 1)]);
        break;
    case 'metadata':
        $json(200, ['items' => [['id' => 'pg_1', 'status' => 'OPEN', 'metadata' => ['externalShiftId' => 's1', 'n' => 2, 'tags' => ['a', 'b']]]], 'meta' => $meta(1, 1)]);
        break;
    case 'echo':
        $json(200, json_decode($body, true) ?: []);
        break;
    case 'get':
        $json(200, ['id' => 'pg_9', 'status' => 'ASSIGNED']);
        break;
    case 'pages3':
    case 'pages2':
        $page = (int) ($query['page'] ?? 1);
        $count = $scenario === 'pages3' ? 3 : 2;
        $json(200, ['items' => [['id' => "c{$page}a"], ['id' => "c{$page}b"]], 'meta' => $meta($page, $count)]);
        break;
    case 'conflict':
        $error(409, 'CONFLICT', 'Group is assigned', ['domainCode' => 'PAYMENT_GROUP_ASSIGNED', 'traceId' => 't-1', 'spanId' => 's-1']);
        break;
    case 'invalid':
        $error(400, 'BAD_REQUEST', 'Input validation failed', ['issues' => [['path' => ['email'], 'message' => 'Invalid email']]]);
        break;
    case 'rate':
        if ($calls === 1) {
            header('Retry-After: 0');
            $error(429, 'TOO_MANY_REQUESTS', 'slow down');
        } else {
            $json(200, ['id' => 'pg_1']);
        }
        break;
    case 'down':
        $error(503, 'SERVICE_UNAVAILABLE', 'down');
        break;
    case 'auth':
        if (($headers['authorization'] ?? '') === 'Bearer org_x-0' && str_contains($path, 'payment-groups')) {
            $error(401, 'UNAUTHORIZED', 'expired');
        } else {
            $json(200, ['items' => [], 'meta' => $meta(1, 1)]);
        }
        break;
    case 'parallel':
        // Each request notes when it started and ended, so a test can tell whether they overlapped.
        $started = microtime(true);
        usleep(300_000);
        file_put_contents("{$dir}/timings.jsonl", json_encode(['path' => $path, 'start' => $started, 'end' => microtime(true)]) . "\n", FILE_APPEND | LOCK_EX);
        if (str_ends_with($path, '/pg_conflict')) {
            $error(409, 'CONFLICT', 'Group is assigned', ['domainCode' => 'PAYMENT_GROUP_ASSIGNED']);
        } else {
            $json(200, ['id' => basename($path)]);
        }
        break;
    case 'slow':
        usleep(1_500_000);
        $json(200, ['id' => 'pg_1']);
        break;
    case 'doc':
        $json(200, ['id' => 'doc_1']);
        break;
    case 'location':
        if (str_contains($path, '/am_x/')) {
            $error(404, 'NOT_FOUND', 'No such pass', ['domainCode' => 'ACCESS_METHOD_NOT_FOUND']);
        } elseif (str_contains($path, '/am_rel/')) {
            http_response_code(302);
            header('Location: /api/wallet/landing?x=1');
        } else {
            http_response_code(302);
            header('Location: https://pay.google.com/gp/v/save/eyJhbGciOi');
        }
        break;
    case 'redirect':
        if (str_starts_with($path, '/storage/')) {
            http_response_code(200);
            header('Content-Type: application/pdf');
            echo '%PDF-1.7';
        } else {
            http_response_code(307);
            header('Location: http://localhost:' . $_SERVER['SERVER_PORT'] . '/storage/doc_1.pdf?sig=abc');
        }
        break;
    default:
        $json(200, []);
}
