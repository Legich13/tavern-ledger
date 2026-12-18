<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DTO\OperationResultDTO;
use Closure;
use Illuminate\Support\Facades\DB;

final class OperationRepository
{
    /** @param  Closure(): OperationResultDTO  $execute */
    public function once(string $key, string $command, Closure $execute): OperationResultDTO
    {
        $hash = hash('sha256', $key);
        $fingerprint = hash('sha256', $command);
        $inserted = DB::table('operations')->insertOrIgnore([
            'key_hash' => $hash,
            'fingerprint' => $fingerprint,
        ]);

        if ($inserted === 0) {
            // Отдельный SELECT видит результат конкурента, которого ждала вставка.
            /** @var object{fingerprint: string, http_status: int, body: string} $saved */
            $saved = DB::table('operations')->where('key_hash', $hash)->firstOrFail();
            if ($saved->fingerprint !== $fingerprint) {
                return OperationResultDTO::error(409, 'idempotency_conflict');
            }

            /** @var array<string, int|string> $body */
            $body = json_decode($saved->body, true, flags: JSON_THROW_ON_ERROR);

            return new OperationResultDTO($saved->http_status, $body);
        }

        $result = $execute();
        DB::table('operations')->where('key_hash', $hash)->update([
            'http_status' => $result->httpStatus,
            'body' => json_encode($result->body, JSON_THROW_ON_ERROR),
        ]);

        return $result;
    }
}
