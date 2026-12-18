<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\HealthCheck;
use Dedoc\Scramble\Attributes\Endpoint;
use Illuminate\Http\JsonResponse;

final class HealthController
{
    #[Endpoint(operationId: 'health', title: 'Готовность API и PostgreSQL')]
    public function __invoke(HealthCheck $check): JsonResponse
    {
        if (! $check->ready()) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json(['status' => 'ok']);
    }
}
