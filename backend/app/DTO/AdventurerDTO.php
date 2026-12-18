<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class AdventurerDTO
{
    public const int MAX_GOLD = 9_007_199_254_740_991;

    public function __construct(
        public int $id,
        public string $name,
        public string $characterClass,
        public int $goldPieces,
    ) {}
}
