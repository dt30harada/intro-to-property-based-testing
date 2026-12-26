<?php

declare(strict_types=1);

namespace App\Cart;

use InvalidArgumentException;

/** カートの1行。商品の税抜の単価、数量、税率を持つ */
final readonly class Line
{
    public function __construct(
        public int $unitPrice,
        public int $quantity,
        public TaxRate $taxRate,
    ) {
        if ($unitPrice < 1) {
            throw new InvalidArgumentException('単価は1円以上にしてください');
        }
        if ($quantity < 1) {
            throw new InvalidArgumentException('数量は1個以上にしてください');
        }
    }

    /** この行の税抜金額 */
    public function amount(): int
    {
        return $this->unitPrice * $this->quantity;
    }
}
