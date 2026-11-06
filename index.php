<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

// TODO（B / Read）：db()でDBに接続し、tasksをidの降順で取得する。
// 取得した配列を$tasksに代入する。下のHTMLは表示用に用意済み。
$tasks = [];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Todoアプリ</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="page">
    <header class="page-header">
      <div><p class="eyebrow">TEAM TODO</p><h1>Todoアプリ</h1><p class="lead">やることを確認して、ひとつずつ進めよう。</p></div>
      <a class="preview-badge" href="index.html">HTML画面見本</a>
    </header>

    <!-- TODO（B）：Readを実装して表示確認が済んだら、この案内を削除する。 -->
    <aside class="notice"><strong>現在はCRUD実装前の共通土台です。</strong><span>BさんがDBの読み込みを実装すると、下にタスクが表示されます。各ボタンの処理も担当者が実装します。</span></aside>

    <section class="panel" aria-labelledby="create-heading">
      <div class="section-header"><h2 id="create-heading">タスクを追加</h2><span class="role">Create</span></div>
      <form class="task-entry" action="create.php" method="post">
        <?= csrf_field() ?>
        <div class="field"><label for="new-title">タスク名</label><input id="new-title" name="title" type="text" maxlength="100" required placeholder="例：Gitの基本操作を復習する"></div>
        <button class="button" type="submit">追加する</button>
      </form>
      <p class="field-note">1〜100文字。新しいタスクは「未完了」で登録します。</p>
    </section>

    <section class="panel" aria-labelledby="list-heading">
      <div class="section-header"><div><h2 id="list-heading">タスク一覧</h2><p class="section-description">新しいタスクから順に表示します。</p></div><span class="role">Read</span></div>
      <?php if ($tasks === []): ?>
        <p class="empty-state">タスクがありません。上の入力欄から追加してください。</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="task-table">
            <thead><tr><th scope="col" class="id-column">ID</th><th scope="col">タスク</th><th scope="col">状態</th><th scope="col" class="actions-column">操作</th></tr></thead>
            <tbody>
              <?php foreach ($tasks as $task): ?>
                <tr>
                  <td class="task-id"><?= (int) $task['id'] ?></td>
                  <td class="task-title"><?= h($task['title']) ?></td>
                  <td><span class="status <?= (int) $task['is_done'] === 1 ? 'is-done' : '' ?>"><?= (int) $task['is_done'] === 1 ? '完了' : '未完了' ?></span></td>
                  <td><div class="actions">
                    <a class="button button-secondary" href="update.php?id=<?= (int) $task['id'] ?>">編集</a>
                    <form action="delete.php" method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                      <button type="submit" class="button button-danger">削除</button>
                    </form>
                  </div></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <footer class="help"><h2>使い方</h2><p>タスクを追加し、「編集」から名前や完了状態を変更します。不要になったタスクは「削除」で取り除きます。</p></footer>
  </main>
</body>
</html>
