# 付録: PHPUnit 14 の標準機能

[発表資料](../../README.md)の付録。発表では触れない。

PHPUnit 14 にはプロパティベーステストの機能が標準で入る予定（2027-02-05 リリース予定、PHP 8.5 以上）。Eris がなくてもプロパティベーステストを書けるようになる。

発表資料の5章の性質「[行を分けても合計は同じ](../../README.md#仕様から挙げた性質)」を、行が1行の場合に絞って PHPUnit 14 で書くと、次のようになる。`CartTotal` は[発表資料の3章の実装](../../src/Cart/Before/CartTotal.php)を指す。開発版（14.0-dev）で動かし、同じ考慮漏れが見つかることを確認した。

```php
/**
 * @param  int<1, 1000>  $unitPrice
 * @param  int<2, 3>  $quantity
 */
#[Property]
public function 行を1個ずつに分けて渡しても合計は同じ(int $unitPrice, int $quantity): void
{
    // 数量をまとめた1行と、1個ずつに分けた行
    $oneLine = [new Line($unitPrice, $quantity, TaxRate::Standard)];
    $singles = array_fill(0, $quantity, new Line($unitPrice, 1, TaxRate::Standard));

    $this->assertSame(
        CartTotal::calculate($oneLine),
        CartTotal::calculate($singles),
        "{$unitPrice}円×{$quantity}個（税率10%）",
    );
}
```

```console
4円×3個（税率10%）
Failed asserting that 12 is identical to 13.

Property falsified after 4 examples, counterexample shrunk in 2 steps:

    $unitPrice = 4;
    $quantity = 3;
```

入力の範囲を引数の型（PHPDoc）で書けるのが特徴。

| やりたいこと | Eris 1.4 | PHPUnit 14 |
|---|---|---|
| 入力の範囲を指定する | `forAll(Generators::choose(1, 100))` | 引数の型 `int<1, 100>`、または `#[ForAll]` |
| 試す回数を変える（既定は100回） | `limitTo(1000)` | `#[Property(1000)]` |
| 条件に合わない入力を捨てる | `when(...)` | `$this->assume(...)` |
| 同じ入力を再現する | `ERIS_SEED=1` | `--random-seed 1` |
| `setUp()` と `tearDown()` | 全試行で1回だけ | 試行ごとに毎回 |
| 縮小される失敗 | アサーションの失敗だけ | 例外やエラーも |

性質の考え方はそのまま使えるが、テストコードは書き直しになる。書き方の詳細は[公式ドキュメント](https://docs.phpunit.de/en/14.0/property-based-testing.html)にある。上の表のうち、この資料で実行して確認したのは、引数の型による範囲の指定と `--random-seed` の2つ。
