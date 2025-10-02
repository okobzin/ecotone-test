<?php declare(strict_types=1);

namespace App\ValueObject;

readonly class CombinedFee
{
    public function __construct(
        public FixedFee $fixedFee,
        public PercentFee $percentFee,
    ) {}
}
