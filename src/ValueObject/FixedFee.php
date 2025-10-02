<?php declare(strict_types=1);

namespace App\ValueObject;

readonly class FixedFee
{
    public function __construct(
        public int $amount,
    ) {}
}
