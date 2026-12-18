<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\AdventurerDTO;
use Illuminate\Support\Facades\DB;
use stdClass;

final class AdventurerRepository
{
    /** @return list<AdventurerDTO> */
    public function all(): array
    {
        return array_values(DB::table('adventurers')->orderBy('id')->get()->map($this->adventurer(...))->all());
    }

    public function lock(int $id): ?AdventurerDTO
    {
        $row = DB::table('adventurers')->where('id', $id)->lockForUpdate()->first();

        return $row === null ? null : $this->adventurer($row);
    }

    public function setGold(int $id, int $gold): void
    {
        DB::table('adventurers')->where('id', $id)->update(['gold_pieces' => $gold]);
    }

    private function adventurer(stdClass $row): AdventurerDTO
    {
        /** @var stdClass&object{id: int, name: string, character_class: string, gold_pieces: int} $row */
        return new AdventurerDTO($row->id, $row->name, $row->character_class, $row->gold_pieces);
    }
}
