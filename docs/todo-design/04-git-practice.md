# Gitの練習：修正追加・main取り込み・競合解消

更新日：2026年11月11日

全員が、G01：レビュー後の修正追加、G02：作業途中のmain取り込み、G03：競合解消を経験します。初回のCRUDではA・Cを先にマージし、B・Dが競合を解消します。その後の短いペア練習でA・Cも解消役を担当します。

## 0. 全員が同じ出発点から担当ブランチを作る

この別案の共通土台をmainに入れたら、4人全員がmainをpullし、各自の担当ブランチを作ります。Aの例です。

```powershell
git switch main
git pull --ff-only origin main
git switch -c feature/create
```

Bは `feature/read`、Cは `feature/update`、Dは `feature/delete` とします。この時点では、誰のCRUDもmainへマージしません。

## 1. 実装してPRを出し、同じPRに修正を追加する（G01）

担当の処理とindex.phpの担当箇所を実装し、commit・pushしてmain向けのPRを出します。AとBはentry-help、CとDは操作欄の共通行も、それぞれ自分の担当内容に変更しておきます。

Aの例です。

```powershell
git add create.php index.php
git diff --staged
git commit -m "追加処理と一覧の追加フォームを実装"
git push -u origin feature/create
```

レビュー担当は、実際の改善点を1つ提案します。改善点が見つからなければ、処理の説明や確認記録の補足を依頼します。わざと不具合を作る必要はありません。

作成者は同じブランチで修正し、add・commit・pushします。新しいPRを作らず、既存のPRへ追加コミットが載ったことを確認します。レビューで確認できても、まだマージしません。

## 2. 別のPRでmainを更新し、全員が取り込む（G02）

4人のPRが開いたら、代表者が担当作業をコミットしたうえで、別ブランチ `docs/team-checkpoint` をmainから作ります。`docs/todo-design/checkpoint.md` の1行を次の内容に更新し、PRを出してレビュー・マージします。

```text
共通確認：PRにはブラウザでの操作結果と、DBの確認結果を記載する。
```

この共通更新のPRは、CRUDのPRより先にマージします。代表者を含め、全員が自分の担当ブランチへ戻り、次を実行します。Aの例です。

```powershell
git switch feature/create
git fetch origin
git merge --no-edit origin/main
git push
```

自分の実装とmainに入った共通確認の文章が両方あることを確認します。mainをpullするだけでは、担当ブランチは更新されません。完了したら、PR本文に取り込み元のコミットIDと確認結果を追記します。

## 3. 共通index.phpの競合を解消する：B・Dが担当（G03）

4人が共通行の変更をcommit・pushしたことを確認してから、次の順で進めます。競合練習のため、ここまではペア相手の担当ブランチを取り込みません。

| 順番 | 行うこと |
|---|---|
| 1 | AのPRをレビューし、Aがmainにマージする |
| 2 | Bが作業ブランチにmainをマージし、entry-helpの競合を解消する |
| 3 | Bの追加コミットをAが再確認し、BがPRをマージする |
| 4 | CのPRをレビューし、必要な最新mainを取り込み、Cがマージする |
| 5 | Dが作業ブランチにmainをマージし、操作欄の競合を解消する |
| 6 | Dの追加コミットをCが再確認し、DがPRをマージする |

AとBは次の同じ1行を、入力説明・一覧説明へ変更するため競合します。

```html
<p id="entry-help">入力したタスクを一覧で確認します。</p>
```

CとDは次の同じ操作欄を、それぞれ編集リンク・削除フォームへ置き換えるため競合します。

```html
<td><div class="actions"><!-- C：編集リンク / D：削除フォーム --></div></td>
```

両方が同じ出発点から別々の内容に変更した場合に競合を起こせます。無関係な行の変更だけなら自動マージされることもあります。競合箇所は、片方を機械的に選ぶのではなく、両方の説明・機能を残す形に直します。

Bの操作例です。Dはブランチ名を `feature/delete` に置き換えます。

```powershell
git switch feature/read
git fetch origin
git merge origin/main
# 競合をindex.phpで解消し、<<<<<<<、=======、>>>>>>>を取り除く
php -l index.php
git add index.php
git commit -m "入力と一覧の説明を統合して競合を解消"
git push
```

phpにPATHが通っていない場合は `C:\xampp\php\php.exe` を使います。解消後は画面とPHPの構文を確認します。操作欄では編集リンクと削除フォームを同じdivに残し、削除フォームのID・csrf_field()も維持します。

## 4. 解消役を交代する：A・Cの短いペア練習（G03）

CRUDのPRが4つともマージされたら、最新のmainから次の新しいブランチを作ります。前の担当ブランチを再利用しません。各ペアは、両者が同じmainから分岐し、同じ1行を変更してcommit・pushするまで、どちらもマージしません。

| ペア | 対象ファイル | ブランチ | 先にマージ | 解消する人 |
|---|---|---|---|---|
| A・B | `practice/input-note.md` | A：`practice/input-a`、B：`practice/input-b` | BのPR | A |
| C・D | `practice/action-note.md` | C：`practice/action-c`、D：`practice/action-d` | DのPR | C |

上の対象ファイルは `docs/todo-design/` 配下です。Aは入力の文字数、Bは追加後の一覧表示の説明へ同じ1行を変更します。Cは編集、Dは削除の説明へ同じ1行を変更します。それぞれ新しいPRを出し、表の順でマージして、A・Cがmain取り込み時の競合を解消します。

最終的には、入力の制限と追加後の表示、編集と削除の説明がそれぞれ両方残る文章へまとめます。これで全員が解消役を1回経験できます。

<a id="completion"></a>

## 5. PRに学習の記録を残す

- [ ] G01：レビューコメントと、それに対応する追加コミットがある。
- [ ] G02：共通更新を担当ブランチへ取り込み、確認結果をPRに記載した。
- [ ] G03：自分で競合箇所を直してcommit・pushし、相手が結果を確認した。
- [ ] 4人分の実装を取り込んだmainで、追加→一覧→編集→削除を確認した。

基本の流れは[GitHub flow](https://docs.github.com/en/get-started/using-github/github-flow)、競合解消は[GitHub公式の手順](https://docs.github.com/en/pull-requests/how-tos/merge-and-close-pull-requests/resolving-a-merge-conflict-using-the-command-line)を参照します。この実装順と共通行の指定は、このチーム練習向けの設計です。
