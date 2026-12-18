<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\DTO\OperationResultDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class OperationErrorResource extends JsonResource
{
    /** @return array<string, int|string> */
    public function toArray(Request $request): array
    {
        /** @var OperationResultDTO $result */
        $result = $this->resource;

        return [
            'code' => $result->body['code'],
        ];
    }
}
