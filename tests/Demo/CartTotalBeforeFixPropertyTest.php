<?php

declare(strict_types=1);

namespace Tests\Demo;

use App\Cart\Before\CartTotal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\Cart\CartTotalPropertyTestCase;

/** composer demo で動かす。「行を1個ずつに分けて渡しても、合計は同じ」だけが失敗する */
#[Group('demo')]
#[TestDox('修正前の実装のプロパティベーステスト')]
final class CartTotalBeforeFixPropertyTest extends CartTotalPropertyTestCase
{
    protected static function calculate(array $lines): int
    {
        return CartTotal::calculate($lines);
    }
}
