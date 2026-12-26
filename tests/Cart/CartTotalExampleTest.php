<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\CartTotal;
use App\Cart\Line;
use App\Cart\TaxRate;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;

#[TestDox('修正後の実装の例示テスト')]
final class CartTotalExampleTest extends CartTotalExampleTestCase
{
    protected static function calculate(array $lines): int
    {
        return CartTotal::calculate($lines);
    }

    /** プロパティベーステストが見つけた反例を、例示テストとして残したもの */
    #[Test]
    public function 消費税は行ごとではなく合計してから切り捨てる(): void
    {
        // 195円×2個 = 390円。消費税は39円で、合計は429円
        $this->assertSame(429, CartTotal::calculate([new Line(195, 2, TaxRate::Standard)]));
        $this->assertSame(429, CartTotal::calculate([new Line(195, 1, TaxRate::Standard), new Line(195, 1, TaxRate::Standard)]));
    }

    /** 端数処理の仕様のうち、税率ごとに切り捨てることを検証する例 */
    #[Test]
    public function 消費税は税率ごとに切り捨てる(): void
    {
        // 標準税率: 198円の10%は19.8円。切り捨てて19円
        // 軽減税率: 128円の8%は10.24円。切り捨てて10円
        // 小計326円 + 消費税29円 = 355円。2つの消費税を足してから切り捨てると、30円になってしまう
        $this->assertSame(355, CartTotal::calculate([new Line(198, 1, TaxRate::Standard), new Line(128, 1, TaxRate::Reduced)]));
    }
}
