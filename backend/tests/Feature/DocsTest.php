<?php

declare(strict_types=1);

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;

test('OpenAPI описывает оба ответа проверки готовности', function (): void {
    $response = getJson('/api/docs/openapi.json')
        ->assertOk()
        ->assertJsonMissingPath('paths./docs/openapi.json')
        ->assertJsonPath('paths./health.get.operationId', 'health');
    foreach ([200, 503] as $code) {
        $response->assertJsonPath("paths./health.get.responses.$code.content.application/json.schema.required", ['status']);
    }
});

test('Scalar открывает описание API без регистрации', function (): void {
    get('/scalar')->assertOk()->assertSee('/scalar.js')->assertSee('Scalar.createApiReference')->assertSee('health');
});

test('OpenAPI описывает поля героев и меню для генерации клиента', function (): void {
    $document = getJson('/api/docs/openapi.json')
        ->assertOk()
        ->assertJsonPath('paths./v1/adventurers.get.operationId', 'listAdventurers')
        ->assertJsonPath('paths./v1/menu.get.operationId', 'listMenu');

    foreach ([
        'adventurers' => ['id' => 'integer', 'name' => 'string', 'character_class' => 'string', 'gold_pieces' => 'integer'],
        'menu' => ['id' => 'integer', 'name' => 'string', 'category' => 'string', 'price_gp' => 'integer', 'stock' => 'integer'],
    ] as $list => $fields) {
        $schema = "paths./v1/$list.get.responses.200.content.application/json.schema";
        $document->assertJsonPath("$schema.required", ['data'])
            ->assertJsonPath("$schema.properties.data.type", 'array');
        $item = $schema.'.properties.data.items';
        $reference = $document->json($item.'.$ref');
        if (is_string($reference)) {
            $item = str_replace('/', '.', substr($reference, 2));
        }

        expect($document->json("$item.required"))->toEqualCanonicalizing(array_keys($fields));
        foreach ($fields as $field => $type) {
            $document->assertJsonPath("$item.properties.$field.type", $type);
        }
    }
});

test('OpenAPI описывает ввод, результат и ошибки покупки и сдачи лута', function (): void {
    $order = 'paths./v1/orders.post';
    $loot = 'paths./v1/adventurers/{id}/loot.post';

    $document = getJson('/api/docs/openapi.json')
        ->assertOk()
        ->assertJsonPath("$order.operationId", 'placeOrder')
        ->assertJsonPath("$loot.operationId", 'collectLoot')
        ->assertJsonPath("$loot.parameters.0.name", 'id')
        ->assertJsonPath("$loot.parameters.0.in", 'path')
        ->assertJsonPath("$loot.parameters.0.required", true);

    $resolve = static function (string $path) use ($document): string {
        $reference = $document->json($path.'.$ref');

        return is_string($reference) ? str_replace('/', '.', substr($reference, 2)) : $path;
    };
    foreach ([
        $order => [['adventurer_id', 'item_id', 'quantity'], ['status', 'total_gp']],
        $loot => [['gold_earned'], ['adventurer_id', 'gold_pieces']],
    ] as $operation => [$numbers, $result]) {
        $input = $resolve("$operation.requestBody.content.application/json.schema");
        expect($document->json("$input.required"))->toEqualCanonicalizing(['idempotency_key', ...$numbers]);
        $document->assertJsonPath("$input.properties.idempotency_key.type", 'string')
            ->assertJsonPath("$input.properties.idempotency_key.minLength", 1);
        foreach ($numbers as $field) {
            $document->assertJsonPath("$input.properties.$field.type", 'integer')
                ->assertJsonPath("$input.properties.$field.minimum", 1)
                ->assertJsonPath("$input.properties.$field.maximum", 9_007_199_254_740_991);
        }

        $output = $resolve("$operation.responses.200.content.application/json.schema");
        expect($document->json("$output.required"))->toEqualCanonicalizing($result);
        foreach ($result as $field) {
            $document->assertJsonPath("$output.properties.$field.type", $field === 'status' ? 'string' : 'integer');
        }
        expect($document->json("$operation.responses"))->toHaveKeys(['404', '409', '422']);
    }

    foreach ([
        "$order.responses.400" => ['not_enough_gold'],
        "$order.responses.403" => ['cannot_read_magic'],
        "$order.responses.409" => ['out_of_stock', 'idempotency_conflict'],
        "$loot.responses.409" => ['idempotency_conflict'],
    ] as $path => $codes) {
        $error = $resolve("$path.content.application/json.schema");
        $document->assertJsonPath("$error.required", ['code']);
        expect(json_encode($document->json("$error.properties.code"), JSON_THROW_ON_ERROR))->toContain(...$codes);
    }
});
