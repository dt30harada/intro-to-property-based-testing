# 題材の仕様: カートの合計金額

[発表資料](../README.md)のサンプルコードが実装している、架空の仕様。

EC サイトのカートに入れた商品から、消費税を含めた合計金額を計算する。金額は1円単位の整数で、商品の単価は税抜。送料と割引は扱わない。

## 入力

| 入力 | 範囲 |
|---|---|
| カートの行 | 0行以上。1行ごとに、商品の単価（1円以上）、数量（1個以上）、税率を持つ |
| 税率 | 標準税率（10%）か、軽減税率（8%） |

範囲の外の値では行を作れない。題材を小さくするため、単価、数量、行数の上限は決めていない。

## 計算

| # | 項目 | 仕様 |
|---|---|---|
| 1 | 小計 | 単価 × 数量の合計 |
| 2 | 消費税 | 税率ごとに計算する。その税率の行の税抜金額を合計し、税率を掛けて、1円未満を切り捨てる |
| 3 | 合計 | 小計 + 消費税 |

例: 198円の商品（標準税率）1個と、128円の商品（軽減税率）1個。小計は326円。標準税率の消費税は19円（19.8円を切り捨て）、軽減税率の消費税は10円（10.24円を切り捨て）。合計は355円。

2番から、次のことが決まる。

- 行ごとには切り捨てない。同じ税率の行は先に税抜金額を合計する。
- 標準税率の消費税と軽減税率の消費税は、別々に切り捨てる。
- 同じ商品を何行に分けて渡しても、合計は変わらない。

## 2番を直した経緯

最初の仕様の2番は「標準税率の商品は10%、軽減税率の商品は8%。1円未満は切り捨てる」だった。どの単位で切り捨てるかが書かれておらず、最初の実装は行ごとに切り捨てていた。

性質「数量が2個以上の行を、1個ずつの行に分けて渡しても、合計は同じ」をテストにしたところ、成り立たない入力が見つかった。次の表は195円の商品（標準税率）2個の場合。

| 渡し方 | 消費税の計算 | 合計 |
|---|---|---|
| 195円×2個の1行 | 390円の10%で39円 | 390円 + 39円 = 429円 |
| 195円×1個の2行 | 195円の10%は19.5円。切り捨てて19円。2行で38円 | 390円 + 38円 = 428円 |

そこで、切り捨てる単位を2番に書いた。単位はインボイス制度の請求書（適格請求書）に合わせている。適格請求書に書く消費税額の端数処理は、1枚の請求書につき税率ごとに1回と決められていて、商品ごとの端数処理は認められていない（[国税庁のインボイス制度に関する Q&A の問57](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/qa/57.pdf)）。

## コードとの対応

| 内容 | ファイル |
|---|---|
| カートの行、税率 | [src/Cart/Line.php](../src/Cart/Line.php)、[src/Cart/TaxRate.php](../src/Cart/TaxRate.php) |
| 小計 | [src/Cart/Subtotal.php](../src/Cart/Subtotal.php) |
| 合計（2番を直す前） | [src/Cart/Before/CartTotal.php](../src/Cart/Before/CartTotal.php) |
| 合計（2番を直した後） | [src/Cart/CartTotal.php](../src/Cart/CartTotal.php) |
| 例示テスト | [tests/Cart/CartTotalExampleTestCase.php](../tests/Cart/CartTotalExampleTestCase.php)、[tests/Cart/CartTotalExampleTest.php](../tests/Cart/CartTotalExampleTest.php)、[tests/Cart/InputRangeTest.php](../tests/Cart/InputRangeTest.php) |
| プロパティベーステスト | [tests/Cart/CartTotalPropertyTestCase.php](../tests/Cart/CartTotalPropertyTestCase.php) |
