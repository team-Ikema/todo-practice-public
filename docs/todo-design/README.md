# 第2回：CRUDと共通の一覧画面を4人で実装する

更新日：2026年11月11日

AIの `index.html` を画面見本として、4人がPHPのCRUD処理と、同じ `index.php` への画面の組み込みを担当します。レビュー後の追加修正、作業ブランチへのmain取り込み、競合の解消も練習します。

## 読む順番

| 資料 | 内容 |
|---|---|
| [要件定義・仕様](01-requirements.md) | 完成後の動作、DB、URL、Git練習の完了条件 |
| [一覧画面](02-screen-design-overview.png)・[編集画面](02-screen-design-edit.png) | 完成時の画面見本 |
| [共同編集とDBの図](02-screen-design-components.png) | 各自のCRUDと共通index.phpの関係 |
| [担当・実装・確認](03-team-workflow.md) | 編集する範囲、共通関数、動作確認 |
| [Gitの練習手順](04-git-practice.md) | PRへの修正追加、main取り込み、2回の競合練習 |

## 共通土台と4人の分担

| 人 | 担当 |
|---|---|
| AI | HTML見本、共通CSS、DB定義、接続・検証、編集フォーム、確認フォーム、PHPの骨組み |
| A | `create.php` ＋ `index.php` の追加フォーム・入力の説明 |
| B | `index.php` のDB取得・IDとタスク名の表示・一覧の説明 |
| C | `update.php` ＋ `index.php` の状態表示・編集リンク |
| D | `delete.php` ＋ `index.php` の削除フォーム |

CRUDのSQL処理とindex.phpの担当部品はTODOです。実装前のindex.phpには入力場所の案内と空の一覧が出ます。画面を完成させた結果はindex.htmlの見本に合わせます。

## この別案をmainへ取り込んでから、全員が分岐する

1. この共通土台のPRをレビューし、mainへ取り込む。
2. 全員がmainをpullし、各自のXAMPPでDBを準備する。
3. 4人全員が、その時点のmainから担当ブランチを作る。
4. [Gitの練習手順](04-git-practice.md)の順番で進める。最初のPRはレビュー後すぐにマージしない。

共通土台は `chore/shared-crud-practice` ブランチです。自分の機能が正しく動くことに加え、他人の変更と組み合わせて動くことを確認します。DBの内容は各自のPCに保存され、コードのpullでは同期されません。

## 元の案へ戻りたい場合

元の案は[PR #5](https://github.com/team-Ikema/todo-practice/pull/5)と `chore/crud-starter` ブランチに残しています。元案のコミットは `0d21bb6becdd078f1ad88c1e2aea9e4896490500` です。

この別案をまだマージしていなければ、別案のPRを閉じて元のPR #5を採用できます。マージ後は、その変更を取り消すPRでコードを戻します。DBに行った登録・更新・削除は、Gitでは元に戻りません。

Output側の資料は `todo-practice-shared-design` に保存し、旧資料の `todo-practice-design` は残します。この分担と演習は、チャットでの依頼を具体化したものです。
