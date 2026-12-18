<?php

declare(strict_types=1);

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../../vendor/autoload.php';

if (! isset($argv[1], $argv[2])) {
    throw new InvalidArgumentException('Запуск требует пути и тела запроса.');
}

/** @var Application $app */
$app = require __DIR__.'/../../bootstrap/app.php';
$request = Request::create($argv[1], 'POST', server: [
    'CONTENT_TYPE' => 'application/json',
    'HTTP_ACCEPT' => 'application/json',
], content: $argv[2]);
$app->instance('request', $request);
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

if (! $app->environment('testing') || DB::scalar('select current_database()') !== 'tavern_testing') {
    throw new RuntimeException('Процесс гонки требует изолированной тестовой БД.');
}

DB::statement("SET application_name = 'tavern-race'");
$response = $kernel->handle($request);
$kernel->terminate($request, $response);
echo json_encode([$response->getStatusCode(), json_decode((string) $response->getContent(), true, flags: JSON_THROW_ON_ERROR)], JSON_THROW_ON_ERROR);
