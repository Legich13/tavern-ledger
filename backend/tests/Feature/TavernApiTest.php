<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

pest()->use(RefreshDatabase::class);

/** @return array{idempotency_key: string, adventurer_id: int, item_id: int, quantity: int} */
function tavernOrder(string $key, int $hero = 1, int $item = 1, int $quantity = 1): array
{
    return ['idempotency_key' => $key, 'adventurer_id' => $hero, 'item_id' => $item, 'quantity' => $quantity];
}

test('список героев показывает все три класса и исходные балансы', function (): void {
    getJson('/api/v1/adventurers')->assertOk()->assertExactJson(['data' => [
        ['id' => 1, 'name' => 'Торвальд', 'character_class' => 'fighter', 'gold_pieces' => 75],
        ['id' => 2, 'name' => 'Элара', 'character_class' => 'wizard', 'gold_pieces' => 120],
        ['id' => 3, 'name' => 'Финн', 'character_class' => 'rogue', 'gold_pieces' => 90],
    ]]);
});

test('меню показывает цены и остатки всех категорий и скрывает распроданное', function (): void {
    getJson('/api/v1/menu')->assertOk()->assertExactJson(['data' => [
        ['id' => 1, 'name' => 'Зелье лечения', 'category' => 'potion', 'price_gp' => 11, 'stock' => 12],
        ['id' => 2, 'name' => 'Зелье маны', 'category' => 'potion', 'price_gp' => 11, 'stock' => 8],
        ['id' => 3, 'name' => 'Свиток Огненного шара', 'category' => 'scroll', 'price_gp' => 40, 'stock' => 5],
        ['id' => 4, 'name' => 'Факел', 'category' => 'gear', 'price_gp' => 3, 'stock' => 20],
    ]]);

    DB::table('items')->where('id', 1)->update(['stock' => 0]);
    getJson('/api/v1/menu')->assertOk()->assertJsonCount(3, 'data')->assertJsonMissing(['id' => 1]);
    DB::table('items')->update(['stock' => 0]);
    getJson('/api/v1/menu')->assertOk()->assertExactJson(['data' => []]);
    postJson('/api/v1/orders', tavernOrder('empty'))->assertConflict()->assertExactJson(['code' => 'out_of_stock']);
});

test('БД отклоняет недопустимый класс, категорию или сумму', function (string $table, string $column, string|int $value): void {
    getJson('/api/v1/menu')->assertOk();

    expect(fn () => DB::transaction(fn () => DB::table($table)->where('id', 1)->update([$column => $value])))
        ->toThrow(QueryException::class, '23514');
})->with([
    'класс' => ['adventurers', 'character_class', 'bard'],
    'баланс' => ['adventurers', 'gold_pieces', -1],
    'категория' => ['items', 'category', 'food'],
    'остаток' => ['items', 'stock', -1],
    'цена' => ['items', 'price_gp', 0],
]);

test('пустые команды дают 422 по каждому обязательному полю', function (): void {
    postJson('/api/v1/orders')->assertUnprocessable()->assertInvalid(array_keys(tavernOrder('required')));
    postJson('/api/v1/adventurers/1/loot')->assertUnprocessable()->assertInvalid(['idempotency_key', 'gold_earned']);
});

test('параметры URL не подменяют ключ в JSON и дают 422', function (): void {
    postJson('/api/v1/orders?idempotency_key=query', ['adventurer_id' => 1, 'item_id' => 1, 'quantity' => 1])
        ->assertUnprocessable()->assertInvalid('idempotency_key');
    postJson('/api/v1/adventurers/1/loot?idempotency_key=query', ['gold_earned' => 5])
        ->assertUnprocessable()->assertInvalid('idempotency_key');
    assertDatabaseCount('operations', 0);
});

test('пустой или нестроковый ключ даёт 422 в обеих командах', function (string|int $key): void {
    postJson('/api/v1/orders', ['idempotency_key' => $key] + tavernOrder('unused'))
        ->assertUnprocessable()->assertInvalid('idempotency_key');
    postJson('/api/v1/adventurers/1/loot', ['idempotency_key' => $key, 'gold_earned' => 1])
        ->assertUnprocessable()->assertInvalid('idempotency_key');
})->with(['пустой' => '', 'пробелы' => '   ', 'число' => 123]);

test('неверное число даёт 422 без резервирования ключа', function (mixed $value): void {
    postJson('/api/v1/orders', [
        'idempotency_key' => 'invalid', 'adventurer_id' => $value, 'item_id' => $value, 'quantity' => $value,
    ])->assertUnprocessable()->assertInvalid(['adventurer_id', 'item_id', 'quantity']);
    postJson('/api/v1/adventurers/1/loot', ['idempotency_key' => 'invalid', 'gold_earned' => $value])
        ->assertUnprocessable()->assertInvalid('gold_earned');

    assertDatabaseCount('operations', 0);
    postJson('/api/v1/orders', tavernOrder('invalid'))->assertOk();
})->with([
    'ноль' => 0, 'отрицательное' => -1, 'дробь' => 1.5, 'строка' => '1',
    'логическое' => true, 'вне безопасного диапазона' => 9_007_199_254_740_992,
]);

test('отсутствие героя или товара даёт 404', function (): void {
    postJson('/api/v1/orders', tavernOrder('unknown-hero', 999))
        ->assertNotFound()->assertExactJson(['code' => 'adventurer_not_found']);
    postJson('/api/v1/orders', tavernOrder('unknown-item', item: 999))
        ->assertNotFound()->assertExactJson(['code' => 'item_not_found']);
    postJson('/api/v1/adventurers/999/loot', ['idempotency_key' => 'unknown-loot', 'gold_earned' => 1])
        ->assertNotFound()->assertExactJson(['code' => 'adventurer_not_found']);
    postJson('/api/v1/adventurers/9999999999999999999999/loot', ['idempotency_key' => 'long-id', 'gold_earned' => 1])
        ->assertNotFound();
});

test('покупка списывает сумму чека и уменьшает остаток на размер партии', function (int $quantity, int $total, int $gold, int $stock): void {
    postJson('/api/v1/orders', tavernOrder('price', quantity: $quantity))
        ->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => $total]);

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => $gold]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => $stock]);
})->with([
    'одна единица' => [1, 11, 64, 11],
    'две без скидки' => [2, 22, 53, 10],
    'три со скидкой и округлением вверх' => [3, 30, 45, 9],
    'скидка сохраняется после порога' => [4, 40, 35, 8],
]);

test('при точной оплате со скидкой остаётся 0 gp', function (): void {
    getJson('/api/v1/adventurers')->assertOk();
    DB::table('adventurers')->where('id', 1)->update(['gold_pieces' => 30]);

    postJson('/api/v1/orders', tavernOrder('exact', quantity: 3))
        ->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 30]);

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 0]);
});

test('маг может купить свиток', function (): void {
    postJson('/api/v1/orders', tavernOrder('magic', 2, 3))->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 40]);

    assertDatabaseHas('adventurers', ['id' => 2, 'gold_pieces' => 80]);
    assertDatabaseHas('items', ['id' => 3, 'stock' => 4]);
});

test('нехватка запаса даёт 409 раньше проверки класса и сохраняется при повторе', function (): void {
    $order = tavernOrder('stock', 1, 3, 6);
    postJson('/api/v1/orders', $order)->assertConflict()->assertExactJson(['code' => 'out_of_stock']);
    assertDatabaseHas('items', ['id' => 3, 'stock' => 5]);

    DB::table('items')->where('id', 3)->update(['stock' => 6]);
    postJson('/api/v1/orders', $order)->assertConflict()->assertExactJson(['code' => 'out_of_stock']);
    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 75]);
    assertDatabaseHas('items', ['id' => 3, 'stock' => 6]);
});

test('запрет свитка даёт 403 раньше проверки золота и сохраняется при повторе', function (int $hero): void {
    getJson('/api/v1/adventurers')->assertOk();
    DB::table('adventurers')->where('id', $hero)->update(['gold_pieces' => 0]);
    $order = tavernOrder('class', $hero, 3);

    postJson('/api/v1/orders', $order)->assertForbidden()->assertExactJson(['code' => 'cannot_read_magic']);
    DB::table('adventurers')->where('id', $hero)->update(['character_class' => 'wizard']);
    postJson('/api/v1/orders', $order)->assertForbidden()->assertExactJson(['code' => 'cannot_read_magic']);

    assertDatabaseHas('adventurers', ['id' => $hero, 'gold_pieces' => 0]);
    assertDatabaseHas('items', ['id' => 3, 'stock' => 5]);
})->with(['воин' => 1, 'плут' => 3]);

test('стоимость за пределами целого PHP даёт 400 без списания', function (): void {
    getJson('/api/v1/menu')->assertOk();
    DB::table('items')->where('id', 1)->update(['price_gp' => 9_007_199_254_740_991, 'stock' => 2048]);

    postJson('/api/v1/orders', tavernOrder('big', quantity: 2048))
        ->assertBadRequest()->assertExactJson(['code' => 'not_enough_gold']);

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 75]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 2048]);
});

test('после лута прежний ключ возвращает отказ 400, новый проводит покупку', function (): void {
    $order = tavernOrder('poor', quantity: 8);
    postJson('/api/v1/orders', $order)->assertBadRequest()->assertExactJson(['code' => 'not_enough_gold']);
    postJson('/api/v1/adventurers/1/loot', ['idempotency_key' => 'coins', 'gold_earned' => 5])
        ->assertOk()->assertExactJson(['adventurer_id' => 1, 'gold_pieces' => 80]);

    postJson('/api/v1/orders', $order)->assertBadRequest()->assertExactJson(['code' => 'not_enough_gold']);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 12]);
    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 80]);
    postJson('/api/v1/orders', tavernOrder('rich', quantity: 8))->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 80]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 4]);
    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 0]);
});

test('повторы после других операций воспроизводят исходные чек и баланс', function (): void {
    $order = tavernOrder('receipt', quantity: 3);
    $loot = ['idempotency_key' => 'bonus', 'gold_earned' => 15];
    postJson('/api/v1/orders', $order)->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 30]);
    postJson('/api/v1/adventurers/1/loot', $loot)->assertOk()->assertExactJson(['adventurer_id' => 1, 'gold_pieces' => 60]);
    postJson('/api/v1/orders', tavernOrder('another'))->assertOk();

    DB::table('items')->where('id', 1)->update(['price_gp' => 22]);
    postJson('/api/v1/orders', array_reverse($order))->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 30]);
    postJson('/api/v1/adventurers/1/loot', $loot)->assertOk()->assertExactJson(['adventurer_id' => 1, 'gold_pieces' => 60]);

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 49]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 8]);
    assertDatabaseCount('operations', 3);
});

test('изменение героя, товара, количества или операции при занятом ключе даёт 409', function (): void {
    $order = tavernOrder('shared');
    postJson('/api/v1/orders', $order)->assertOk();

    foreach ([tavernOrder('shared', 2), tavernOrder('shared', item: 999), tavernOrder('shared', quantity: 2)] as $conflict) {
        postJson('/api/v1/orders', $conflict)->assertConflict()->assertExactJson(['code' => 'idempotency_conflict']);
    }
    postJson('/api/v1/adventurers/1/loot', ['idempotency_key' => 'shared', 'gold_earned' => 1])
        ->assertConflict()->assertExactJson(['code' => 'idempotency_conflict']);
    postJson('/api/v1/orders', $order)->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 11]);

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 64]);
    assertDatabaseHas('adventurers', ['id' => 2, 'gold_pieces' => 120]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 11]);
    assertDatabaseCount('operations', 1);
});

test('изменение адресата или суммы лута при занятом ключе даёт 409', function (): void {
    $loot = ['idempotency_key' => 'loot', 'gold_earned' => 7];
    postJson('/api/v1/adventurers/2/loot', $loot)->assertOk();

    postJson('/api/v1/adventurers/3/loot', $loot)->assertConflict()->assertExactJson(['code' => 'idempotency_conflict']);
    postJson('/api/v1/adventurers/2/loot', ['gold_earned' => 8] + $loot)->assertConflict()->assertExactJson(['code' => 'idempotency_conflict']);

    assertDatabaseHas('adventurers', ['id' => 2, 'gold_pieces' => 127]);
    assertDatabaseHas('adventurers', ['id' => 3, 'gold_pieces' => 90]);
    assertDatabaseCount('operations', 1);
});

test('переполнение баланса возвращает 422 без изменений', function (): void {
    postJson('/api/v1/adventurers/1/loot', ['idempotency_key' => 'overflow', 'gold_earned' => 9_007_199_254_740_991])
        ->assertUnprocessable()->assertInvalid('gold_earned');

    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 75]);
    assertDatabaseCount('operations', 0);
});

test('ошибка записи даёт 500, откатывает покупку вместе с ключом и допускает повтор', function (): void {
    getJson('/api/v1/menu')->assertOk();
    $order = tavernOrder('rollback');
    DB::statement('ALTER TABLE items ADD CONSTRAINT test_stock_write CHECK (id <> 1 OR stock = 12)');

    postJson('/api/v1/orders', $order)->assertInternalServerError();
    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 75]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 12]);
    assertDatabaseCount('operations', 0);

    DB::statement('ALTER TABLE items DROP CONSTRAINT test_stock_write');
    postJson('/api/v1/orders', $order)->assertOk()->assertExactJson(['status' => 'paid', 'total_gp' => 11]);
    assertDatabaseHas('adventurers', ['id' => 1, 'gold_pieces' => 64]);
    assertDatabaseHas('items', ['id' => 1, 'stock' => 11]);
});
