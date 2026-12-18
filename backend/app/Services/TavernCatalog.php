<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\AdventurerDTO;
use App\DTO\ItemDTO;
use App\Repositories\AdventurerRepository;
use App\Repositories\ItemRepository;

final readonly class TavernCatalog
{
    public function __construct(
        private AdventurerRepository $adventurers,
        private ItemRepository $items,
    ) {}

    /** @return list<AdventurerDTO> */
    public function adventurers(): array
    {
        return $this->adventurers->all();
    }

    /** @return list<ItemDTO> */
    public function menu(): array
    {
        return $this->items->available();
    }
}
