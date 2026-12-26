# 付録: 性質の分類

[発表資料](../../README.md)の付録。発表では触れない。

発表資料の6章では性質のパターンを6つ紹介した。性質の分類は文献ごとに違い、標準と呼べるものはない。詳しく知りたいときの手がかりとして、主な文献と、6つのパターンとの対応をまとめる。

## 6つのパターンと Wlaschin 氏の7つのパターンの対応

6つのパターンは [azukiazusa 氏の記事](https://azukiazusa.dev/blog/fast-check-property-based-testing)の整理に合わせている。よく引用される分類は Scott Wlaschin 氏の記事 [Choosing properties for property-based testing](https://fsharpforfunandprofit.com/posts/property-based-testing-2/)（2014年）の7つ。

azukiazusa 氏の記事は Wlaschin 氏の記事を紹介しているが、6つと7つの対応は書いていない。次の表は両方の記事の説明を読み比べて、この資料で整理したもの。

| 発表資料のパターン | Wlaschin 氏の記事での名前 | 補足 |
|---|---|---|
| 不変条件（Invariant） | Some things never change に近い | 意味に差がある。発表資料の不変条件は「結果が必ず守る範囲や制約」。Wlaschin 氏は「変換の前後で変わらないもの」（並べ替えても、配列の中身は同じ） |
| 順序不変・可換性（Commutativity） | Different paths, same destination | 発表資料の5章の性質「[行を分けても合計は同じ](../../README.md#仕様から挙げた性質)」も、ここに入れた。変えているのは順番ではなく行の分け方だが、別の渡し方をしても同じ結果になるという点が共通している |
| 単調性（Monotonicity） | 当てはまるものがない | Wlaschin 氏の記事に単調性の記述はない |
| 冪等性（Idempotency） | The more things change, the more they stay the same | |
| 往復（Round-trip） | There and back again | azukiazusa 氏の記事では「ラウンドトリップ」 |
| オラクル比較（Oracle / Differential Testing） | The test oracle | |
| （発表資料にない） | Solve a smaller problem first | 小さい部分で成り立つことを検証し、全体に広げる。リストや木など、再帰的な構造に向く |
| （発表資料にない） | Hard to prove, easy to verify | 答えを求めるのは難しくても、答えが正しいかを検証するのは簡単な場合に使う。例: 文字列を単語に分ける処理は、分けた単語をつなぐと元の文字列に戻る |

Wlaschin 氏の7つは標準の分類ではなく著者の経験をまとめたもの。記事にも "In my experience, many properties can be discovered by using one of the seven approaches" とあり、"This is by no means a comprehensive list" と断っている。

## ほかの文献の分類

| 文献 | 分類 |
|---|---|
| John Hughes 氏の [How to Specify it!](https://research.chalmers.se/publication/517894/file/517894_Fulltext.pdf)（2019年）。QuickCheck の作者による論文 | 5つ: Validity、Postconditions、Metamorphic properties、Inductive properties、Model-based properties |
| Fred Hebert 氏の [Property-Based Testing with PropEr, Erlang, and Elixir](https://media.pragprog.com/titles/fhproper/thinking.pdf)（2019年）の第3章 | 4つ: Modeling、Generalizing Example Tests、Invariants、Symmetric Properties |
| Zac Hatfield-Dodds 氏の [Falsify your Software](https://proceedings.scipy.org/articles/Majora-342d178e-016.pdf)（2020年）。Hypothesis の開発者による論文 | 4つ: Outputs within expected bounds、Round-trip properties、Differential testing、Metamorphic properties |
| [次世代ソフトウェアテスト完全ガイド 第2版 第7章](https://zenn.dev/jasagiri/books/d6ba5aa336ad35/viewer/bb1ea2) | 5つ: 対合性（Round-trip / Inverse）、冪等性（Idempotence）、交換法則・結合法則（Commutativity / Associativity）、テストオラクル（Test Oracle / Differential Testing）、不変条件（Invariants） |
| [How the Claude Code team thinks about verification](https://claude.dev/blog/how-the-claude-code-team-thinks-about-verification/#property-tests-constraints-that-cant-break)（2026年） | 4つ: Round-trip encoding、Invariants、Idempotency、Equivalence |

- 複数の文献に繰り返し出てくるのは、往復、不変条件、別の実装やモデルとの比較の3つ。
- 順序不変・可換性と単調性は、Hughes 氏の分類では Metamorphic properties に入る。Metamorphic properties は、関連する2回の呼び出しの結果どうしを比べる性質のこと。単調性を Metamorphic properties に入れるのは、この資料での解釈。論文に単調性という語は出てこない。
- 発表資料の不変条件（結果が必ず守る範囲や制約）は、Hatfield-Dodds 氏の Outputs within expected bounds に当たる。

## 実際に使われている性質

実際のテストコードや開発者を調べた研究もある。

| 研究 | わかったこと |
|---|---|
| [Property-based testing in Python: empirical insights](https://homepages.dcc.ufmg.br/~mtov/pub/2027-esem-pbt-python.pdf)（de Oliveira 氏ら） | Python のテスト367件を分類した。多い順に、Test Oracle が30%、Some Things Never Change が17%、Hard to Prove, Easy to Verify が16%、Roundtrip が14% |
| [Property-Based Testing in Practice](https://cis.upenn.edu/~bcpierce/papers/icse24-pbt-in-practice.pdf)（Goldstein 氏ら、2024年） | 金融系の企業の開発者30人に聞き取りをした。使っていた性質は、別の実装との比較（Differential）が17人、往復（Round-Trip）が11人 |
