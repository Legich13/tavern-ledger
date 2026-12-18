<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTO\AdventurerDTO;
use App\DTO\OperationResultDTO;
use App\Repositories\AdventurerRepository;
use App\Repositories\OperationRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final readonly class CollectLoot
{
    public function __construct(
        private OperationRepository $operations,
        private AdventurerRepository $adventurers,
    ) {}

    public function handle(string $key, int $heroId, int $earned): OperationResultDTO
    {
        return DB::transaction(fn () => $this->operations->once(
            $key,
            "loot:$heroId:$earned",
            fn () => $this->credit($heroId, $earned),
        ));
    }

    private function credit(int $heroId, int $earned): OperationResultDTO
    {
        $hero = $this->adventurers->lock($heroId);
        if ($hero === null) {
            return OperationResultDTO::error(404, 'adventurer_not_found');
        }

        $balance = $hero->goldPieces + $earned;
        if ($balance > AdventurerDTO::MAX_GOLD) {
            throw ValidationException::withMessages(['gold_earned' => 'Сумма превышает допустимый баланс героя.']);
        }
        $this->adventurers->setGold($heroId, $balance);

        return new OperationResultDTO(200, ['adventurer_id' => $heroId, 'gold_pieces' => $balance]);
    }
}
