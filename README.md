# Todoアプリ（todo-practice）

タスクの追加・一覧表示・編集・削除を、PHPとMariaDBで実装するアプリです。XAMPPを使い、各自のPCで動かします。

## 現在の状態

画面見本・DB定義・接続処理・入力チェックを用意した、CRUD実装前の土台です。担当者が各PHPファイルのTODOと、共通の `index.php` の画面部品を実装します。完成時の一覧の見た目は `index.html` で確認できます。

| ファイル | 用途 |
|---|---|
| `index.html` | AIが作った一覧画面の見本。固定データ3件を表示し、操作は無効 |
| `index.php` | 実際の一覧の骨組み。読込・追加フォーム・状態表示・編集リンク・削除フォームを組み込む |
| `create.php` | 追加処理の実装先 |
| `update.php` | 編集画面・更新処理の実装先 |
| `delete.php` | 削除処理の実装先 |
| `practice.php` | 一覧が未実装でも、追加・編集・削除を送信できる確認フォーム |

`index.php` は、初期状態では追加フォーム等の実装場所と空の一覧を表示します。各処理は `practice.php` からも確認できます。未実装の処理は、正規の操作時に「未実装」の画面（HTTP 501）を表示します。

## 完成後の仕様

| 機能 | 動作 |
|---|---|
| 追加（Create） | タスク名を入力して追加。初期状態は「未完了」 |
| 一覧（Read） | DBにある全タスクをIDの降順で表示。0件の場合は案内文を表示 |
| 編集（Update） | 指定したタスクの名前と完了状態を変更。現在の値をフォームに表示 |
| 削除（Delete） | 指定した1件を削除。一覧の削除ボタンから直接送信する |
| 保存 | タスクはDBに保存し、再読み込み後も反映される |

タスク名は前後の空白を除いて1〜100文字です。空文字・空白だけ・100文字超は登録や更新をせず、エラーを表示します。完了状態は「未完了＝0」「完了＝1」です。編集画面の「キャンセル」は保存せず一覧に戻ります。

追加・更新・削除はPOSTで行い、成功後は一覧へリダイレクトします。編集対象のIDは1以上の整数とし、存在しないタスクは404エラーにします。検索・ログイン・ユーザー別管理は今回の範囲に含めません。

## 使用環境

- XAMPPのPHP・MariaDB（Control Panel上の表示は「MySQL」）
- PHPの `pdo_mysql`、`mbstring`、`session` 拡張
- ChromeまたはEdge

XAMPPではMySQLの代わりにMariaDBが同梱されています。[XAMPP公式FAQ](https://www.apachefriends.org/faq_windows.html)

## 初回のDB準備

1. XAMPP Control Panelで「Apache」と「MySQL」をStartします。
2. `http://localhost/phpmyadmin/` を開きます。Apacheのポートを変更している場合は、そのポートで開きます。
3. 「インポート」で `database/schema.sql` を読み込みます。
4. 初回の確認データが必要なら、続けて `database/sample-data.sql` を読み込みます。
5. `config.example.php` を `config.local.php` にコピーし、各自のDB接続設定を確認します。

接続設定の例は、ホスト `127.0.0.1`、ポート `3306`、DB `todo_practice`、ユーザー `root`、空のパスワードです。これはXAMPPの初期設定向けの例なので、自分の設定に合わせて変更してください。`config.local.php` はGit管理の対象外です。未作成の場合は例の設定を使います。

DB名は `todo_practice`、テーブル名は `tasks` です。

| カラム | 型 | 内容 |
|---|---|---|
| `id` | INT UNSIGNED / 主キー / 自動採番 | タスクID |
| `title` | VARCHAR(100) / NOT NULL | タスク名 |
| `is_done` | TINYINT UNSIGNED / 初期値0 | 0：未完了、1：完了 |

DBの内容は各自のPCに保存されます。Gitで共有するのはコードとSQLファイルです。

## 起動方法：今のcloneフォルダを使う場合

XAMPPのMySQLを起動した状態で、リポジトリのフォルダに移動し、PowerShellで次を実行します。

```powershell
& "C:\xampp\php\php.exe" -S localhost:8000 -t .
```

XAMPPのインストール先が違う場合は、PHPのパスを変更します。サーバーはPowerShellを開いている間動作し、Ctrl+Cで終了します。

- 画面見本：`http://localhost:8000/index.html`
- 実際の一覧：`http://localhost:8000/index.php`
- 機能別の確認：`http://localhost:8000/practice.php`

この方法ではXAMPPのPHPを使ってWebサーバーを起動します。MariaDBはXAMPP Control Panelから起動します。

## XAMPPのApacheから開く場合

プロジェクトを `C:\xampp\htdocs\todo-practice` に配置し、ApacheとMySQLを起動します。

- 画面見本：`http://localhost/todo-practice/index.html`
- 実際の一覧：`http://localhost/todo-practice/index.php`
- 機能別の確認：`http://localhost/todo-practice/practice.php`

編集するのは、選んだ起動方法で参照しているフォルダです。`.php` はファイルを直接ダブルクリックせず、上記のHTTP URLで開きます。画面名はURLで明示し、`index.html` と `index.php` の自動選択には頼りません。

## 共通処理

DB接続、入力値の検証、表示時の文字変換、CSRFトークン、一覧へのリダイレクトは `bootstrap.php` に用意しています。SQLの値はプリペアドステートメントで渡し、表示するタスク名は `h()` を通します。[PHP公式：プリペアドステートメント](https://www.php.net/manual/ja/pdo.prepared-statements.php)、[PHP公式：htmlspecialchars](https://www.php.net/manual/ja/function.htmlspecialchars.php)

## 設計書

[要件定義](docs/todo-design/01-requirements.md)、[一覧の画面設計](docs/todo-design/02-screen-design-overview.png)、[編集の画面設計](docs/todo-design/02-screen-design-edit.png)、[共同編集とDBの関係](docs/todo-design/02-screen-design-components.png)、[4人の実装手順](docs/todo-design/03-team-workflow.md)、[Gitの練習手順](docs/todo-design/04-git-practice.md)を参照してください。
