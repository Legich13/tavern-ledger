<?php

declare(strict_types=1);

use Symfony\Component\Process\Process;

test('локальное окружение регистрирует Pail и команды генерации подсказок', function (): void {
    // Pail намеренно не регистрирует свою команду в тестовом окружении.
    $artisan = new Process([PHP_BINARY, 'artisan', 'list', '--raw'], base_path(), ['APP_ENV' => 'local']);
    $commands = $artisan->mustRun()->getOutput();

    foreach (['pail', 'ide-helper:generate', 'ide-helper:models', 'ide-helper:meta'] as $command) {
        expect($commands)->toMatch('/^'.preg_quote($command, '/').'\s/m');
    }
});
