<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\AdventurerResource;
use App\Services\TavernCatalog;
use Dedoc\Scramble\Attributes\Endpoint;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class AdventurersController
{
    #[Endpoint(operationId: 'listAdventurers', title: 'Герои и их балансы')]
    public function __invoke(TavernCatalog $catalog): AnonymousResourceCollection
    {
        return AdventurerResource::collection($catalog->adventurers());
    }
}
