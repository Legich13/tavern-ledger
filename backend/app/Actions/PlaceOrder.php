<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTO\OperationResultDTO;
use App\Repositories\AdventurerRepository;
use App\Repositories\ItemRepository;
use App\Repositories\OperationRepository;
use Illuminate\Support\Facades\DB;

final readonly class PlaceOrder
{
    public function __construct(
        private OperationRepository $operations,
        private AdventurerRepository $adventurers,
        private ItemRepository $items,
    ) {}

    public function handle(string $key, int $heroId, int $itemId, int $quantity): OperationResultDTO
    {
        return DB::transaction(fn () => $this->operations->once(
            $key,
            "order:$heroId:$itemId:$quantity",
            fn () => $this->purchase($heroId, $itemId, $quantity),
        ));
    }

    private function purchase(int $heroId, int $itemId, int $quantity): OperationResultDTO
    {
        $hero = $this->adventurers->lock($heroId);
        if ($hero === null) {
            return OperationResultDTO::error(404, 'adventurer_not_found');
        }

        $item = $this->items->lock($itemId);
        if ($item === null) {
            return OperationResultDTO::error(404, 'item_not_found');
        }

        if ($item->stock < $quantity) {
            return OperationResultDTO::error(409, 'out_of_stock');
        }
        if ($item->category === 'scroll' && $hero->characterClass !== 'wizard') {
            return OperationResultDTO::error(403, 'cannot_read_magic');
        }

        // При переполнении даже со скидкой цена выше максимального баланса.
        if ($item->priceGp > intdiv(PHP_INT_MAX, $quantity)) {
            return OperationResultDTO::error(400, 'not_enough_gold');
        }
        $total = $item->priceGp * $quantity;
        if ($quantity >= 3) {
            $total -= intdiv($total, 10);
        }
        if ($hero->goldPieces < $total) {
            return OperationResultDTO::error(400, 'not_enough_gold');
        }

        $this->adventurers->setGold($heroId, $hero->goldPieces - $total);
        $this->items->remove($itemId, $quantity);

        return new OperationResultDTO(200, ['status' => 'paid', 'total_gp' => $total]);
    }
}
