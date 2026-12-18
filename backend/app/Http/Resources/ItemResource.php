<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\DTO\ItemDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read ItemDTO $resource */
final class ItemResource extends JsonResource
{
    /** @return array{id: int, name: string, category: string, price_gp: int, stock: int} */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'category' => $this->resource->category,
            'price_gp' => $this->resource->priceGp,
            'stock' => $this->resource->stock,
        ];
    }
}
