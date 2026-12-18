<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CollectLoot;
use App\Http\Requests\LootRequest;
use App\Http\Resources\LootResource;
use App\Http\Resources\OperationErrorResource;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;

final class LootController
{
    #[Endpoint(operationId: 'collectLoot', title: 'Зачислить золото за лут')]
    #[Response(200, type: 'array{adventurer_id: int, gold_pieces: int}')]
    #[Response(404, type: "array{code: 'adventurer_not_found'}")]
    #[Response(409, type: "array{code: 'idempotency_conflict'}")]
    public function __invoke(LootRequest $request, CollectLoot $loot, int $id): JsonResponse
    {
        /** @var array{idempotency_key: string, gold_earned: int} $input */
        $input = $request->validated();
        $result = $loot->handle($input['idempotency_key'], $id, $input['gold_earned']);
        $resource = $result->httpStatus === 200 ? new LootResource($result) : new OperationErrorResource($result);

        return response()->json($resource, $result->httpStatus);
    }
}
