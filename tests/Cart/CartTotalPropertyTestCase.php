<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\Line;
use App\Cart\Subtotal;
use Eris\TestTrait;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * 合計金額のプロパティベーステスト。
 * 修正前の実装と修正後の実装の両方に、同じ性質を使う
 */
abstract class CartTotalPropertyTestCase extends TestCase
{
    use TestTrait;

    /**
     * テストする実装
     *
     * @param  list<Line>  $lines
     */
    abstract protected static function calculate(array $lines): int;

    /** 不変条件（Invariant） */
    #[Test]
    #[TestDox('合計は小計以上、小計の1.1倍以下')]
    public function 合計は小計以上で小計の1点1倍以下(): void
    {
        $this
            ->forAll(CartGenerators::lines())
            ->then(function (array $lines) {
                $subtotal = Subtotal::calculate($lines);
                $total = static::calculate($lines);

                $this->assertGreaterThanOrEqual($subtotal, $total, self::describe($lines));
                // 小計の1.1倍以下。整数どうしで比べるために、両辺を10倍している
                $this->assertLessThanOrEqual($subtotal * 11, $total * 10, self::describe($lines));
            });
    }

    /** 順序不変・可換性（Commutativity） */
    #[Test]
    #[TestDox('行を1個ずつに分けて渡しても、合計は同じ')]
    public function 行を1個ずつに分けて渡しても合計は同じ(): void
    {
        $this
            // 入力の範囲。カートの行のリストを作るジェネレーターを渡す
            ->forAll(CartGenerators::lines())
            // 性質。Eris が、作った入力を $lines に渡して100回呼ぶ
            ->then(function (array $lines) {
                // 渡された行のまま、テストする実装で合計を計算する
                $total = static::calculate($lines);
                // 数量が2個以上の行を、数量1個の行に分けて、もう一度計算する
                $split = static::calculate(self::splitIntoSingles($lines));

                // 2つの合計が同じであることを検証する。3つ目の引数は、失敗したときに表示する文
                $this->assertSame(
                    $total,
                    $split,
                    self::describe($lines)." / そのままなら{$total}円、1個ずつの行に分けると{$split}円",
                );
            });
    }

    /** 単調性（Monotonicity） */
    #[Test]
    #[TestDox('数量を1個増やすと、合計は増える')]
    public function 数量を1個増やすと合計は増える(): void
    {
        $this
            ->forAll(CartGenerators::lines(), CartGenerators::line())
            ->then(function (array $lines, Line $line) {
                // $line の数量を1個増やした行
                $increased = new Line($line->unitPrice, $line->quantity + 1, $line->taxRate);

                $this->assertGreaterThan(
                    static::calculate([...$lines, $line]),
                    static::calculate([...$lines, $increased]),
                    self::describe([...$lines, $line]).' / 最後の行の数量を1個増やした',
                );
            });
    }

    /**
     * 数量 n 個の行を、数量1個の行 n 行に分ける。
     * 「300円×2個」の1行は、「300円×1個」の2行になる
     *
     * @param  list<Line>  $lines
     * @return list<Line>
     */
    private static function splitIntoSingles(array $lines): array
    {
        $singles = [];

        foreach ($lines as $line) {
            for ($i = 0; $i < $line->quantity; $i++) {
                $singles[] = new Line($line->unitPrice, 1, $line->taxRate);
            }
        }

        return $singles;
    }

    /**
     * 失敗したときに表示する、入力の説明
     *
     * @param  list<Line>  $lines
     */
    private static function describe(array $lines): string
    {
        $labels = array_map(
            fn (Line $line) => "{$line->unitPrice}円×{$line->quantity}個（税率{$line->taxRate->value}%）",
            $lines,
        );

        return 'カート: '.(implode('、', $labels) ?: '空');
    }
}
