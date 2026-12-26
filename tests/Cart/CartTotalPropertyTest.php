<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\CartTotal;
use PHPUnit\Framework\Attributes\TestDox;

#[TestDox('修正後の実装のプロパティベーステスト')]
final class CartTotalPropertyTest extends CartTotalPropertyTestCase
{
    protected static function calculate(array $lines): int
    {
        return CartTotal::calculate($lines);
    }
}
