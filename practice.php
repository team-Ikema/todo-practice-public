<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>機能別の確認フォーム｜Todoアプリ</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="page edit-page">
    <header class="page-header"><div><p class="eyebrow">TEAM TODO</p><h1>機能別の確認フォーム</h1><p class="lead">一覧の実装前でも、各担当が自分の処理を送信できます。</p></div></header>
    <aside class="notice"><span>処理結果はphpMyAdminでも確認してください。これは学習用の確認ページです。</span><a href="index.php">一覧画面に戻る →</a></aside>
    <section class="panel"><h2>Create：タスクを追加</h2>
      <form action="create.php" method="post" class="edit-form">
        <?= csrf_field() ?>
        <div class="field"><label for="practice-title">タスク名</label><input id="practice-title" name="title" type="text" maxlength="100" required></div>
        <button class="button" type="submit">追加を試す</button>
      </form>
    </section>
    <section class="panel"><h2>Update：編集画面を開く</h2>
      <form action="update.php" method="get" class="edit-form">
        <div class="field"><label for="update-id">編集するID</label><input id="update-id" name="id" type="number" min="1" required></div>
        <button class="button button-secondary" type="submit">編集画面を開く</button>
      </form>
    </section>
    <section class="panel"><h2>Delete：タスクを削除</h2>
      <form action="delete.php" method="post" class="edit-form">
        <?= csrf_field() ?>
        <div class="field"><label for="delete-id">削除するID</label><input id="delete-id" name="id" type="number" min="1" required></div>
        <button class="button button-danger" type="submit">このIDのタスクを削除する</button>
      </form>
    </section>
  </main>
</body>
</html>
