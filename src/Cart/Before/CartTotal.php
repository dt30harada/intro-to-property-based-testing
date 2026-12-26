<?php

declare(strict_types=1);

namespace App\Cart\Before;

use App\Cart\Line;
use App\Cart\Subtotal;

/**
 * カートの合計金額（修正前）。
 * 仕様に、消費税の1円未満を切り捨てる単位が書かれていなかったときの実装で、行ごとに切り捨てる
 */
final class CartTotal
{
    /** @param  list<Line>  $lines */
    public static function calculate(array $lines): int
    {
        $tax = 0;

        foreach ($lines as $line) {
            // 行の税抜金額（単価 × 数量）に、税率（10 か 8）を掛けて100で割る。
            // intdiv は整数の割り算で、余り（1円未満）を切り捨てる
            $tax += intdiv($line->amount() * $line->taxRate->value, 100);
        }

        return Subtotal::calculate($lines) + $tax;
    }
}
