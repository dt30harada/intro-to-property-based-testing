<?php

declare(strict_types=1);

namespace App\Cart;

/** 消費税の税率。値は税率（%） */
enum TaxRate: int
{
    /** 標準税率 */
    case Standard = 10;

    /** 軽減税率 */
    case Reduced = 8;
}
