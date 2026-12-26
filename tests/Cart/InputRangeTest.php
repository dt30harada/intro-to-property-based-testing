<?php

declare(strict_types=1);

namespace Tests\Cart;

use App\Cart\Line;
use App\Cart\TaxRate;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[TestDox('入力の範囲の例示テスト')]
final class InputRangeTest extends TestCase
{
    #[Test]
    #[TestWith([0, 1], '単価が0円')]
    #[TestWith([100, 0], '数量が0個')]
    #[TestDox('単価か数量が1未満の行は作れない')]
    public function 単価か数量が1未満の行は作れない(int $unitPrice, int $quantity): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Line($unitPrice, $quantity, TaxRate::Standard);
    }
}
