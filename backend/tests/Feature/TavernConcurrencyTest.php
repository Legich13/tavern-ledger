<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

use Symfony\Component\Process\Process;

pest()->use(RefreshDatabase::class);

/**
 * @param  list<array{idempotency_key: string, ...}>  $commands
 * @param  Closure(list<mixed>): void  $verify
 */
function runTavernRace(string $path, array $commands, string $lockTable, Closure $verify): void
{
    postJson($path)->assertUnprocessable();
    $fixtures = DB::build(['name' => 'race'] + Config::array('database.connections.pgsql'));
    expect($fixtures->scalar('select current_database()'))->toBe('tavern_testing');
    $workers = [];

    try {
        // Независимое подключение фиксирует данные вне транзакции RefreshDatabase.
        foreach ([101, 102] as $id) {
            $fixtures->table('adventurers')->insert(['id' => $id, 'name' => "Герой $id", 'character_class' => 'fighter', 'gold_pieces' => 11]);
            $fixtures->table('items')->insert(['id' => $id, 'name' => "Товар $id", 'category' => 'gear', 'price_gp' => 11, 'stock' => 1]);
        }

        DB::beginTransaction();
        try {
            DB::table($lockTable)->where('id', 101)->lockForUpdate()->firstOrFail();
            $blocker = DB::scalar('select pg_backend_pid()');
            foreach ($commands as $command) {
                $worker = new Process([PHP_BINARY, base_path('tests/Support/TavernRequestWorker.php'), $path, json_encode($command, JSON_THROW_ON_ERROR)]);
                $workers[] = $worker;
                $worker->setTimeout(20)->start();
            }

            // Дубль ключа ждёт другую операцию в уникальном индексе, а та ждёт нашу строку.
            $deadline = microtime(true) + 10;
            do {
                $waiting = $fixtures->scalar(<<<'SQL'
                    WITH RECURSIVE blocked(pid) AS (
                        SELECT CAST(? AS integer)
                        UNION
                        SELECT a.pid FROM pg_stat_activity a
                        JOIN blocked b ON b.pid = ANY(pg_blocking_pids(a.pid))
                        WHERE a.datname = current_database() AND a.application_name = 'tavern-race'
                    )
                    SELECT count(*) - 1 FROM blocked
                    SQL, [$blocker]);
                if ($waiting === 2) {
                    break;
                }
                usleep(10_000);
            } while (microtime(true) < $deadline);
            expect($waiting)->toBe(2);
        } finally {
            // Откат к точке сохранения снимает блокировку, сохраняя внешнюю транзакцию теста.
            DB::rollBack();
        }

        $results = [];
        foreach ($workers as $worker) {
            expect($worker->wait())->toBe(0, $worker->getErrorOutput());
            $results[] = json_decode($worker->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        }
        $verify($results);
    } finally {
        foreach ($workers as $worker) {
            $worker->stop(1);
        }
        $hashes = array_map(fn (array $command): string => hash('sha256', $command['idempotency_key']), $commands);
        $fixtures->table('operations')->whereIn('key_hash', $hashes)->delete();
        $fixtures->table('items')->whereIn('id', [101, 102])->delete();
        $fixtures->table('adventurers')->whereIn('id', [101, 102])->delete();
        DB::purge('race');
    }
}

test('последний товар оплачивает только один герой, второй получает 409', function (): void {
    runTavernRace('/api/v1/orders', [
        ['idempotency_key' => 'stock-a', 'adventurer_id' => 101, 'item_id' => 101, 'quantity' => 1],
        ['idempotency_key' => 'stock-b', 'adventurer_id' => 102, 'item_id' => 101, 'quantity' => 1],
    ], 'items', function (array $responses): void {
        $paid = [200, ['status' => 'paid', 'total_gp' => 11]];
        $rejected = [409, ['code' => 'out_of_stock']];
        expect($responses)->toBeIn([[$paid, $rejected], [$rejected, $paid]]);
        assertDatabaseHas('items', ['id' => 101, 'stock' => 0]);
        foreach ($responses as $i => $response) {
            assertDatabaseHas('adventurers', ['id' => 101 + $i, 'gold_pieces' => $response == $paid ? 0 : 11]);
        }
    });
});

test('денег хватает на один из двух заказов героя, второй получает 400', function (): void {
    runTavernRace('/api/v1/orders', [
        ['idempotency_key' => 'gold-a', 'adventurer_id' => 101, 'item_id' => 101, 'quantity' => 1],
        ['idempotency_key' => 'gold-b', 'adventurer_id' => 101, 'item_id' => 102, 'quantity' => 1],
    ], 'adventurers', function (array $responses): void {
        $paid = [200, ['status' => 'paid', 'total_gp' => 11]];
        $rejected = [400, ['code' => 'not_enough_gold']];
        expect($responses)->toBeIn([[$paid, $rejected], [$rejected, $paid]]);
        assertDatabaseHas('adventurers', ['id' => 101, 'gold_pieces' => 0]);
        foreach ($responses as $i => $response) {
            assertDatabaseHas('items', ['id' => 101 + $i, 'stock' => $response == $paid ? 0 : 1]);
        }
    });
});

test('одновременные повторы заказа дают два одинаковых чека и одно списание', function (): void {
    $order = ['idempotency_key' => 'order-pair', 'adventurer_id' => 101, 'item_id' => 101, 'quantity' => 1];

    runTavernRace('/api/v1/orders', [$order, $order], 'adventurers', function (array $responses): void {
        $paid = [200, ['status' => 'paid', 'total_gp' => 11]];
        expect($responses)->toEqual([$paid, $paid]);
        assertDatabaseHas('adventurers', ['id' => 101, 'gold_pieces' => 0]);
        assertDatabaseHas('items', ['id' => 101, 'stock' => 0]);
    });
});

test('одновременные повторы сдачи лута дают одинаковый баланс и одно начисление', function (): void {
    $loot = ['idempotency_key' => 'loot-pair', 'gold_earned' => 7];

    runTavernRace('/api/v1/adventurers/101/loot', [$loot, $loot], 'adventurers', function (array $responses): void {
        $balance = [200, ['adventurer_id' => 101, 'gold_pieces' => 18]];
        expect($responses)->toEqual([$balance, $balance]);
        assertDatabaseHas('adventurers', ['id' => 101, 'gold_pieces' => 18]);
    });
});
