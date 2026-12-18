<?php

declare(strict_types=1);

use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;
use function Pest\Laravel\options;
use function Pest\Laravel\postJson;

pest()->use(RefreshDatabase::class);

function loadTavernCors(string $appUrl, string $extraOrigins = ''): void
{
    $server = $_SERVER;
    try {
        $_SERVER['APP_URL'] = $appUrl;
        $_SERVER['CORS_ALLOWED_ORIGINS'] = $extraOrigins;
        app(LoadConfiguration::class)->bootstrap(app());
    } finally {
        $_SERVER = $server;
    }
}

/** @return array<string, string> */
function tavernPreflightHeaders(string $origin): array
{
    return [
        'Origin' => $origin,
        'Access-Control-Request-Method' => 'POST',
        'Access-Control-Request-Headers' => 'content-type',
    ];
}

test('меню разрешает чтение с локального адреса кассы по умолчанию', function (): void {
    getJson('/api/v1/menu', ['Origin' => 'http://localhost:8088'])
        ->assertOk()
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:8088')
        ->assertHeaderMissing('Access-Control-Allow-Credentials');
});

test('предварительный запрос разрешает только методы и заголовки кассы', function (string $path, string $origin, string $extra): void {
    loadTavernCors('http://localhost:8088', $extra);

    options($path, [], tavernPreflightHeaders($origin))
        ->assertNoContent()
        ->assertHeader('Access-Control-Allow-Origin', $origin)
        ->assertHeader('Access-Control-Allow-Methods', 'GET, POST')
        ->assertHeader('Access-Control-Allow-Headers', 'accept, content-type')
        ->assertHeaderMissing('Access-Control-Allow-Credentials');
})->with([
    'покупка' => ['/api/v1/orders', 'http://localhost:8088', ''],
    'лут' => ['/api/v1/adventurers/1/loot', 'http://localhost:8088', ''],
    'сайт среди ошибочных записей' => ['/api/v1/orders', 'https://shop.example.org', '*,https://shop.example.org,not-a-url'],
]);

test('предварительный запрос не разрешает отправку JSON с чужого адреса', function (string $path, string $origin): void {
    $response = options($path, [], tavernPreflightHeaders($origin));

    // При одном источнике Laravel может вернуть фиксированный адрес кассы.
    expect($response->headers->get('Access-Control-Allow-Origin'))->not->toBeIn(['*', $origin]);
})->with([
    'покупка с другого порта' => ['/api/v1/orders', 'http://localhost:3000'],
    'лут с другого порта' => ['/api/v1/adventurers/1/loot', 'http://localhost:3000'],
    'локальный IP' => ['/api/v1/orders', 'http://127.0.0.1:8088'],
    'похожий домен' => ['/api/v1/orders', 'http://localhost.example.org:8088'],
    'непрозрачный источник' => ['/api/v1/orders', 'null'],
]);

test('нулевой порт тестового стенда не открывает доступ с любых адресов', function (): void {
    loadTavernCors('http://localhost:0');

    options('/api/v1/orders', [], tavernPreflightHeaders('http://localhost:0'))
        ->assertNoContent()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
});

test('при смене порта и пустом списке разрешён только новый адрес кассы', function (): void {
    loadTavernCors('http://localhost:8090');

    getJson('/api/v1/menu', ['Origin' => 'http://localhost:8090'])
        ->assertOk()->assertHeader('Access-Control-Allow-Origin', 'http://localhost:8090');
    $previous = getJson('/api/v1/menu', ['Origin' => 'http://localhost:8088']);
    expect($previous->headers->get('Access-Control-Allow-Origin'))->not->toBeIn(['*', 'http://localhost:8088']);
});

test('дополнительные сайты и касса получают ошибку 422 при пустой покупке', function (string $origin): void {
    loadTavernCors('http://localhost:8088', 'HTTPS://EXAMPLE.ORG:443, https://admin.example.org:8443');

    $response = postJson('/api/v1/orders', [], ['Origin' => $origin]);

    $response->assertUnprocessable()->assertHeaderMissing('Access-Control-Allow-Credentials');
    expect($response->headers->get('Access-Control-Allow-Origin'))->toBe($origin);
})->with(['http://localhost:8088', 'https://example.org', 'https://admin.example.org:8443']);

test('маски и некорректные записи не расширяют доступ к меню', function (string $origin): void {
    loadTavernCors('http://localhost:8088', 'https://shop.example.org,*,https://*.example.org,null,https://path.test/a,https://user@host.test,https://zero.test:0');

    getJson('/api/v1/menu', ['Origin' => $origin])
        ->assertOk()
        ->assertHeaderMissing('Access-Control-Allow-Origin');
})->with(['https://other.test', 'https://evil.example.org', 'null', 'https://path.test', 'https://host.test', 'https://zero.test:0']);

test('за пределами API разрешения CORS отсутствуют', function (): void {
    get('/scalar', ['Origin' => 'http://localhost:8088'])
        ->assertOk()->assertHeaderMissing('Access-Control-Allow-Origin');
});
