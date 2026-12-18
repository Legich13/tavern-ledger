<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\DTO\AdventurerDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read AdventurerDTO $resource */
final class AdventurerResource extends JsonResource
{
    /** @return array{id: int, name: string, character_class: string, gold_pieces: int} */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'character_class' => $this->resource->characterClass,
            'gold_pieces' => $this->resource->goldPieces,
        ];
    }
}
