<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\Line;
use App\Cart\TaxRate;
use Eris\Generator;
use Eris\Generators;

/** プロパティベーステストに渡す入力の作り方（ジェネレーター） */
final class CartGenerators
{
    /** カートの行のリスト。0〜5行 */
    public static function lines(): Generator
    {
        return new BoundedList(self::line(), max: 5);
    }

    /** カートの1行。単価は1〜1,000円、数量は1〜3個、税率は標準税率か軽減税率 */
    public static function line(): Generator
    {
        return Generators::map(
            fn (array $v) => new Line(unitPrice: $v[0], quantity: $v[1], taxRate: $v[2]),
            Generators::tuple(
                Generators::choose(1, 1000),
                Generators::choose(1, 3),
                Generators::elements(TaxRate::Standard, TaxRate::Reduced),
            ),
        );
    }
}
