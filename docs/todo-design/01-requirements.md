# 要件定義・仕様：XAMPPで動くTodoアプリ

更新日：2026年11月6日

## 1. HTMLの見本を、DBに保存できるアプリにする

AIが作った `index.html` を完成イメージとして、4人がPHPでCRUDを実装します。対象は1人分のタスク一覧です。ログイン・ユーザー別管理・検索・期限・ページ分割は今回の範囲に含めません。

`index.html` は固定サンプルの見本として残します。DBの内容を表示する実際のページは `index.php` です。今回用意したPHPファイルにはTODOがあり、CRUD処理は担当者が実装します。

## 2. 実行環境

| 項目 | 仕様 |
|---|---|
| 環境 | Windows、XAMPPのPHPとMariaDB |
| PHP拡張 | `pdo_mysql`、`mbstring`、`session` |
| DB名・テーブル | `todo_practice.tasks` |
| 文字コード | HTML・PHP・SQLはUTF-8、DB接続はutf8mb4 |
| ブラウザ | ChromeまたはEdge |
| 見た目 | AIが用意した `assets/style.css` を共通で使う |

XAMPP Control Panelの「MySQL」は、現在のXAMPPではMariaDBです。[XAMPP公式FAQ](https://www.apachefriends.org/faq_windows.html)

## 3. CRUDの完成条件

| 要件ID | 機能 | 完成後の仕様 | 担当 |
|---|---|---|---|
| F01 | Create | タスク名を1件登録し、未完了で保存して一覧へ戻る | A |
| F02 | Read | DBの全タスクをID降順で表示する。0件なら案内文を表示する | B |
| F03 | Update | 対象の現在値を編集フォームに表示し、名前と完了状態を保存する | C |
| F04 | Delete | 指定したタスク1件だけを削除して一覧へ戻る | D |

| 共通要件 | 仕様 |
|---|---|
| N01：タスク名 | 文字列の前後の空白をtrimし、1〜100文字。空文字・空白だけ・100文字超は422。長さはmb_strlenで判断する |
| N02：ID | 1以上の整数。不正なIDは400、存在しない対象は404 |
| N03：完了状態 | `0`＝未完了、`1`＝完了。更新フォームのチェックありは1、未送信は0。その他は422 |
| N04：送信 | DBを変更する操作はPOST。成功時は303で `index.php` へ戻す |
| N05：SQLと表示 | 値はプリペアドステートメントで渡し、画面に出すタスク名は `h()` で変換する |
| N06：フォーム | POSTのCSRFトークンを共通関数で確認する。不一致・未送信は403 |
| N07：既存データ | 前回の自己紹介ファイル `members/` は残す |

エラー時は共通のエラー画面を表示し、DBを変更しません。変更がない値で保存する場合も、Updateの成功として扱います。削除ボタンは直接POSTし、確認ダイアログは今回作りません。

## 4. DBはtasksの1テーブル

| カラム | 型 | 制約・意味 |
|---|---|---|
| `id` | INT UNSIGNED | 主キー、自動採番。1以上のタスクID |
| `title` | VARCHAR(100) | NOT NULL。タスク名 |
| `is_done` | TINYINT UNSIGNED | NOT NULL、初期値0、0または1 |

`database/schema.sql` でDBとテーブルを作り、`database/sample-data.sql` で初回のサンプルを入れます。SQLは既存DBやテーブルをDROPしません。サンプル投入は、同じIDのレコードを上書きしません。

| サンプルID | タスク名 | 状態 |
|---|---|---|
| 3 | チームでレビューする | 1：完了 |
| 2 | プルリクエストを作る | 0：未完了 |
| 1 | Gitの基本操作を復習する | 0：未完了 |

各自のDBは別々です。Gitで共有するのはコード・設計書・SQLであり、画面で追加したレコードが他の人のPCへ自動で送られるわけではありません。

## 5. URLと送信項目を固定する

| メソッド・ファイル | 送信項目 | 完成後の動作 |
|---|---|---|
| GET `index.php` | なし | DBの一覧を表示 |
| POST `create.php` | `title`、`csrf_token` | 1件登録して一覧へ戻る |
| GET `update.php` | クエリの `id` | 対象1件の編集フォームを表示 |
| POST `update.php` | `id`、`title`、`is_done`、`csrf_token` | 対象1件を更新して一覧へ戻る |
| POST `delete.php` | `id`、`csrf_token` | 対象1件を削除して一覧へ戻る |

`is_done` はチェックがない場合に未送信になります。CreateとDeleteへのGETは405、UpdateへのGET/POST以外も405にします。共通土台にメソッドとトークンの確認を用意しています。

一覧にはID・タスク名・状態・編集リンク・削除ボタンを表示します。編集画面にはタスク名・「完了にする」チェック・保存ボタン・キャンセルを表示します。データはDBに保存し、再読み込み後も同じ内容を取得します。

## 6. 画面と技術資料

完成イメージは[一覧画面](02-screen-design-overview.png)と[編集画面](02-screen-design-edit.png)、処理の関係は[CRUDとDBの図](02-screen-design-components.png)で確認します。

入力値をSQLへ渡す方法は[PHP公式：プリペアドステートメント](https://www.php.net/manual/ja/pdo.prepared-statements.php)、HTMLへ表示する方法は[PHP公式：htmlspecialchars](https://www.php.net/manual/ja/function.htmlspecialchars.php)を参照します。本書の具体的な仕様は、このチーム練習向けに決めたものです。
