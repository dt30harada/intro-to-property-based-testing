<?php

declare(strict_types=1);

namespace Tests\Demo;

use App\Cart\Before\CartTotal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\Cart\CartTotalExampleTestCase;

/** composer demo で動かす。すべて成功する */
#[Group('demo')]
#[TestDox('修正前の実装の例示テスト')]
final class CartTotalBeforeFixExampleTest extends CartTotalExampleTestCase
{
    protected static function calculate(array $lines): int
    {
        return CartTotal::calculate($lines);
    }
}
