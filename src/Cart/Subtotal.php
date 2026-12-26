<?php

declare(strict_types=1);

namespace App\Cart;

/** 小計。消費税を足す前の金額 */
final class Subtotal
{
    /** @param  array<Line>  $lines */
    public static function calculate(array $lines): int
    {
        return array_sum(array_map(fn (Line $line) => $line->amount(), $lines));
    }
}
