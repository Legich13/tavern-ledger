<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\ItemResource;
use App\Services\TavernCatalog;
use Dedoc\Scramble\Attributes\Endpoint;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class MenuController
{
    #[Endpoint(operationId: 'listMenu', title: 'Товары в наличии')]
    public function __invoke(TavernCatalog $catalog): AnonymousResourceCollection
    {
        return ItemResource::collection($catalog->menu());
    }
}
