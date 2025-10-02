<?php declare(strict_types=1);

namespace App\Converter;

use App\ValueObject\CombinedFee;
use App\ValueObject\FixedFee;
use App\ValueObject\PercentFee;
use Ecotone\Messaging\Attribute\Converter;

class CombinedFeeConverter
{
    /**
     * @return array{
     *     0: array{
     *      type: 'fixed',
     *      amount: int
     * },
     *     1: array{
     *      type: 'percent',
     *      percent: int
     * },
     * }
     */
    #[Converter]
    public static function toArray(CombinedFee $combinedFee): array
    {
        return [
            [
                'type' => 'fixed',
                'amount' => $combinedFee->fixedFee->amount,
            ],
            [
                'type' => 'percent',
                'percent' => $combinedFee->percentFee->percent,
            ],
        ];
    }

    /**
     * @param array{
     *      0: array{
     *       type: 'fixed',
     *       amount: int
     *  },
     *      1: array{
     *       type: 'percent',
     *       percent: int
     *  },
     *  } $combinedFee
     */
    #[Converter]
    public static function fromArray(array $combinedFee): CombinedFee
    {
        return new CombinedFee(
            new FixedFee($combinedFee[0]['amount']),
            new PercentFee($combinedFee[1]['percent'])
        );
    }
}
