<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\OperationErrorResource;
use App\Http\Resources\OrderResource;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;

final class OrderController
{
    #[Endpoint(operationId: 'placeOrder', title: 'Купить товар')]
    #[Response(200, type: "array{status: 'paid', total_gp: int}")]
    #[Response(400, type: "array{code: 'not_enough_gold'}")]
    #[Response(403, type: "array{code: 'cannot_read_magic'}")]
    #[Response(404, type: "array{code: 'adventurer_not_found'|'item_not_found'}")]
    #[Response(409, type: "array{code: 'out_of_stock'|'idempotency_conflict'}")]
    public function __invoke(OrderRequest $request, PlaceOrder $order): JsonResponse
    {
        /** @var array{idempotency_key: string, adventurer_id: int, item_id: int, quantity: int} $input */
        $input = $request->validated();
        $result = $order->handle($input['idempotency_key'], $input['adventurer_id'], $input['item_id'], $input['quantity']);
        $resource = $result->httpStatus === 200 ? new OrderResource($result) : new OperationErrorResource($result);

        return response()->json($resource, $result->httpStatus);
    }
}
