<?php

declare(strict_types=1);

$origins = [];
$extra = explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''));

foreach ([env('APP_URL', 'http://localhost:8088'), ...$extra] as $value) {
    $origin = strtolower(trim((string) $value));
    if (! preg_match('~^https?://[^/*@?#]+$~D', $origin)
        || str_ends_with($origin, ':')
        || ! filter_var($origin, FILTER_VALIDATE_URL)) {
        continue;
    }

    $url = parse_url($origin);
    $port = $url['port'] ?? null;
    if ($port === 0) {
        continue;
    }

    // Браузер опускает стандартный порт в заголовке Origin.
    $defaultPort = $url['scheme'] === 'https' ? 443 : 80;
    $suffix = $port === null || $port === $defaultPort ? '' : ':'.$port;
    $origins[] = $url['scheme'].'://'.$url['host'].$suffix;
}

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['GET', 'POST'],
    'allowed_origins' => array_values(array_unique($origins)),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Accept', 'Content-Type'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
