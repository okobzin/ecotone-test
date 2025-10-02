<?php declare(strict_types=1);

namespace App\ValueObject;

readonly class PercentFee
{
    public function __construct(
        public int $percent,
    ) {}
}
