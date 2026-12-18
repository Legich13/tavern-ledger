<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\ItemDTO;
use Illuminate\Support\Facades\DB;
use stdClass;

final class ItemRepository
{
    /** @return list<ItemDTO> */
    public function available(): array
    {
        return array_values(DB::table('items')->where('stock', '>', 0)->orderBy('id')->get()->map($this->item(...))->all());
    }

    public function lock(int $id): ?ItemDTO
    {
        $row = DB::table('items')->where('id', $id)->lockForUpdate()->first();

        return $row === null ? null : $this->item($row);
    }

    public function remove(int $id, int $quantity): void
    {
        DB::table('items')->where('id', $id)->decrement('stock', $quantity);
    }

    private function item(stdClass $row): ItemDTO
    {
        /** @var stdClass&object{id: int, name: string, category: string, price_gp: int, stock: int} $row */
        return new ItemDTO($row->id, $row->name, $row->category, $row->price_gp, $row->stock);
    }
}
