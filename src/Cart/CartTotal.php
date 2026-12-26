<?php

declare(strict_types=1);

namespace App\Cart;

/** カートの合計金額（修正後） */
final class CartTotal
{
    /** @param  list<Line>  $lines */
    public static function calculate(array $lines): int
    {
        $tax = 0;

        foreach (TaxRate::cases() as $taxRate) {
            // この税率の行の税抜金額を、先に合計する
            $amount = Subtotal::calculate(array_filter($lines, fn (Line $line) => $line->taxRate === $taxRate));
            // 合計に税率（10 か 8）を掛けて100で割る。intdiv は整数の割り算で、余り（1円未満）を切り捨てる
            $tax += intdiv($amount * $taxRate->value, 100);
        }

        return Subtotal::calculate($lines) + $tax;
    }
}
