# Todoアプリ（todo-practice）

タスクの追加・一覧表示・編集・削除を、PHPとMariaDBで実装するアプリです。XAMPPを使い、各自のPCで動かします。

## 現在の状態

4人がPHPの追加・一覧・更新・削除を分担し、共通の `index.php` に組み込んだ学習用Todoアプリです。各自のPCでXAMPPのPHPとMariaDBを使って動かします。

| ファイル | 用途 |
|---|---|
| `index.html` | AIが作成した完成画面の参考見本。固定サンプルを表示 |
| `index.php` | DBのタスク一覧、追加フォーム、状態表示、編集リンク、削除フォーム |
| `create.php` | タスクの追加処理 |
| `update.php` | 編集画面と更新処理 |
| `delete.php` | 削除処理 |
| `practice.php` | 各処理を個別に試す学習用フォーム。実際のDBを変更します |

## 制作メンバーと担当

| アカウント | 主な実装担当 |
|---|---|
| [ikema3935](https://github.com/ikema3935) | `create.php` の追加処理、一覧の追加フォーム・入力説明、レビュー指摘への修正 |
| [Kokona28](https://github.com/Kokona28) | `index.php` のDB取得・ID降順の一覧表示・一覧説明、mainの取り込みと説明文の統合 |
| [aina-oshiro](https://github.com/aina-oshiro) | `update.php` の編集・更新処理、一覧の状態表示・編集リンク |
| [Bijiamingli](https://github.com/Bijiamingli) | `delete.php` の削除処理、一覧の削除フォーム、mainの取り込みと操作欄の統合 |

HTML見本、共通CSS、DB定義、接続・入力検証・CSRFなどの共通処理、編集フォームのひな形、設計書とPHPの骨組みはAIで準備しました。各メンバーの実装範囲は、上の表とコミット差分で確認できます。AIの支援を含むチーム学習の成果物です。

## 公開用履歴について

このリポジトリは、非公開の開発用リポジトリから作成した公開用コピーです。4人の実装履歴と作者の対応関係を維持し、個人情報保護のため作者・コミッターを各自のGitHubアカウント名と非公開用メールへ統一しました。自己紹介フォルダは履歴から除外しているため、一部のコミットは省略され、コミットID・署名は元の履歴とは異なります。

元のPR・レビュー・承認記録は、このコピーには移行していません。非公開の開発用リポジトリに保存しており、必要に応じて閲覧権限を付与する形で確認いただけます。この公開用コピーのPR番号を、元の開発履歴のPR番号として扱わないでください。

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
