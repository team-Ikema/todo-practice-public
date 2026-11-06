<?php
// update.phpがDBから取得した$taskを渡して読み込む、共通の表示用ファイルです。
if (!isset($task) || !is_array($task)) {
    http_response_code(404);
    exit('update.phpから対象のタスクを指定して開いてください。');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>タスクを編集｜Todoアプリ</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="page edit-page">
    <header class="page-header"><div><p class="eyebrow">TEAM TODO</p><h1>タスクを編集</h1><p class="lead">タスク名と完了状態を変更できます。</p></div></header>
    <section class="panel">
      <form action="update.php" method="post" class="edit-form">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
        <div class="field"><label for="edit-title">タスク名</label><input id="edit-title" name="title" type="text" maxlength="100" required value="<?= h($task['title']) ?>"><p class="field-note">前後の空白を除いて1〜100文字。</p></div>
        <label class="check-label"><input name="is_done" type="checkbox" value="1" <?= (int) $task['is_done'] === 1 ? 'checked' : '' ?>>完了にする</label>
        <div class="form-actions"><button type="submit" class="button">保存する</button><a class="button button-secondary" href="index.php">キャンセル</a></div>
      </form>
    </section>
  </main>
</body>
</html>
