<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class OperationResultDTO
{
    /** @param  array<string, int|string>  $body */
    public function __construct(public int $httpStatus, public array $body) {}

    public static function error(int $httpStatus, string $code): self
    {
        return new self($httpStatus, ['code' => $code]);
    }
}
