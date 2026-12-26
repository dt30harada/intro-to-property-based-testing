<?php

declare(strict_types=1);

namespace Tests\Demo;

use App\Cart\Before\CartTotal;
use App\Cart\Line;
use Eris\TestTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Cart\CartGenerators;

/**
 * 縮小（Shrinking）を止めると、最初に見つかった反例がそのまま表示される。
 * composer demo:no-shrink で動かす。composer demo の結果と比べるためのテスト
 */
#[Group('demo')]
#[TestDox('修正前の実装のプロパティベーステスト（縮小なし）')]
final class WithoutShrinkingTest extends TestCase
{
    use TestTrait;

    #[Test]
    #[TestDox('行を1個ずつに分けて渡しても、合計は同じ')]
    public function 行を1個ずつに分けて渡しても合計は同じ(): void
    {
        $this
            ->forAll(CartGenerators::lines())
            ->disableShrinking()
            ->then(function (array $lines) {
                $singles = [];
                foreach ($lines as $line) {
                    for ($i = 0; $i < $line->quantity; $i++) {
                        $singles[] = new Line($line->unitPrice, 1, $line->taxRate);
                    }
                }

                $total = CartTotal::calculate($lines);
                $split = CartTotal::calculate($singles);

                $this->assertSame($total, $split, sprintf(
                    'カート: %s / そのままなら%d円、1個ずつの行に分けると%d円',
                    implode('、', array_map(
                        fn (Line $line) => "{$line->unitPrice}円×{$line->quantity}個（税率{$line->taxRate->value}%）",
                        $lines,
                    )),
                    $total,
                    $split,
                ));
            });
    }
}
