<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\Line;
use App\Cart\TaxRate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * 合計金額の例示テスト。
 * 修正前の実装と修正後の実装の両方に、同じ例を使う
 */
abstract class CartTotalExampleTestCase extends TestCase
{
    /**
     * テストする実装
     *
     * @param  list<Line>  $lines
     */
    abstract protected static function calculate(array $lines): int;

    /** @param  list<Line>  $lines */
    #[Test]
    #[DataProvider('examples')]
    public function 例示(array $lines, int $expected): void
    {
        $this->assertSame($expected, static::calculate($lines));
    }

    /** カートの行、期待する合計 */
    public static function examples(): iterable
    {
        // 小計
        yield '行が複数ある' => [[new Line(1000, 2, TaxRate::Standard), new Line(500, 1, TaxRate::Standard)], 2750];
        yield 'カートが空' => [[], 0];

        // 消費税
        yield '標準税率' => [[new Line(1000, 1, TaxRate::Standard)], 1100];
        yield '軽減税率' => [[new Line(1000, 1, TaxRate::Reduced)], 1080];
        yield '消費税の1円未満は切り捨て' => [[new Line(999, 1, TaxRate::Standard)], 1098];
        yield '消費税がちょうど1円' => [[new Line(10, 1, TaxRate::Standard)], 11];
        yield '消費税が1円に届かない' => [[new Line(9, 1, TaxRate::Standard)], 9];

        // 税率の混在
        yield '標準税率と軽減税率の混在' => [[new Line(1000, 1, TaxRate::Standard), new Line(1000, 1, TaxRate::Reduced)], 2180];
    }
}
