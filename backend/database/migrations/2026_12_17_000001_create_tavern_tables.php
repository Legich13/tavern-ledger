<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adventurers', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->enum('character_class', ['fighter', 'wizard', 'rogue']);
            $table->bigInteger('gold_pieces');
        });
        DB::statement('ALTER TABLE adventurers ADD CHECK (gold_pieces BETWEEN 0 AND 9007199254740991)');

        Schema::create('items', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->enum('category', ['potion', 'scroll', 'gear']);
            $table->bigInteger('price_gp');
            $table->bigInteger('stock');
        });
        DB::statement('ALTER TABLE items ADD CHECK (price_gp BETWEEN 1 AND 9007199254740991), ADD CHECK (stock BETWEEN 0 AND 9007199254740991)');

        Schema::create('operations', function (Blueprint $table): void {
            $table->char('key_hash', 64)->primary();
            $table->char('fingerprint', 64);
            $table->smallInteger('http_status')->nullable();
            $table->json('body')->nullable();
        });

        DB::table('adventurers')->insert([
            ['name' => 'Торвальд', 'character_class' => 'fighter', 'gold_pieces' => 75],
            ['name' => 'Элара', 'character_class' => 'wizard', 'gold_pieces' => 120],
            ['name' => 'Финн', 'character_class' => 'rogue', 'gold_pieces' => 90],
        ]);
        DB::table('items')->insert([
            ['name' => 'Зелье лечения', 'category' => 'potion', 'price_gp' => 11, 'stock' => 12],
            ['name' => 'Зелье маны', 'category' => 'potion', 'price_gp' => 11, 'stock' => 8],
            ['name' => 'Свиток Огненного шара', 'category' => 'scroll', 'price_gp' => 40, 'stock' => 5],
            ['name' => 'Факел', 'category' => 'gear', 'price_gp' => 3, 'stock' => 20],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
        Schema::dropIfExists('items');
        Schema::dropIfExists('adventurers');
    }
};
