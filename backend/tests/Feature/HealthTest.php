<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;

use function Pest\Laravel\getJson;

test('проверка готовности читает тестовую PostgreSQL и возвращает 200', function (): void {
    expect(DB::scalar('select current_database()'))->toBe('tavern_testing');

    getJson('/api/health')
        ->assertOk()
        ->assertExactJson(['status' => 'ok']);
});

test('при потере соединения ответ 503 не содержит параметров подключения', function (): void {
    config(['database.connections.pgsql.host' => '127.0.0.1', 'database.connections.pgsql.port' => '1']);
    DB::purge('pgsql');

    getJson('/api/health')
        ->assertServiceUnavailable()
        ->assertExactJson(['status' => 'unavailable']);
});
