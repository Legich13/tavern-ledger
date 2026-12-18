<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;
use PDOException;

final class HealthCheck
{
    public function ready(): bool
    {
        try {
            return DB::connection()->getPdo()->query('select 1') !== false;
        } catch (PDOException) {
            return false;
        }
    }
}
