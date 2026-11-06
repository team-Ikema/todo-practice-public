# 第2回：AIの画面見本を使い、4人でCRUDを実装する

更新日：2026年11月6日

AIが一覧画面の見本 `index.html` と共通のPHP・DB・CSSを用意し、4人がCreate・Read・Update・Deleteを1つずつ実装します。実際の一覧は `index.php` です。従来の「画面を4区画に分ける案」から、このCRUD分担案へ変更しました。

## 読む順番

| 資料 | 内容 |
|---|---|
| [要件定義・仕様](01-requirements.md) | 完成後の動作、DBの項目、URLと送信項目 |
| [一覧画面](02-screen-design-overview.png)・[編集画面](02-screen-design-edit.png) | AIが用意した画面の見本 |
| [CRUDとDBの関係](02-screen-design-components.png) | 4人が実装する処理と共有するDB |
| [担当・進め方・確認](03-team-workflow.md) | 作業範囲、共通関数、Gitの手順、確認リスト |

このフォルダはOutput側の配布用資料です。同じ設計書をリポジトリの `docs/todo-design/` にも配置します。アプリの仕様と起動方法は、リポジトリ直下のREADMEに記載します。

## AIが準備するものと、4人が実装するもの

| 準備する人 | 範囲 |
|---|---|
| AI | `index.html`、共通CSS、PHPの表示枠、DBのSQL、接続と入力チェック、編集フォーム、機能別の確認フォーム |
| A：Create | `create.php` の登録処理 |
| B：Read | `index.php` のDB読込処理 |
| C：Update | `update.php` の1件取得と更新処理 |
| D：Delete | `delete.php` の削除処理 |

SQLで登録・取得・更新・削除する処理本体は、まだ実装していません。初期状態では `index.php` にタスクが表示されず、未実装処理への正規の操作はHTTP 501になります。

## 最初に共通土台をmainへ取り込む

1. 4人で仕様とA〜Dの対応を決める。
2. 今回の共通土台を準備用PRでレビューし、mainへマージする。
3. 全員がmainをpullし、各自のXAMPPでDBを準備する。
4. そのmainから、各自のCRUD担当ブランチを作る。

共通土台の作業ブランチ名は `chore/crud-starter` です。担当ブランチは、土台をmainに取り込んでから作ります。不明点や仕様変更はPRで相談し、他の3人に共有します。

## 用語

| 用語 | 意味 |
|---|---|
| CRUD | Create：追加、Read：取得・一覧、Update：更新、Delete：削除 |
| main | レビューを終えた変更を集める共通ブランチ |
| PR | 変更を確認してmainへ取り込むための依頼 |
| PDO | PHPからDBを操作するために使う仕組み |

この分担と仕様は、このチャットでの修正依頼に基づく学習用の案です。Gitの進め方は[GitHub公式のGitHub flow](https://docs.github.com/en/get-started/using-github/github-flow)を参考にしています。
