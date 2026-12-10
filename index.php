<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

// tasksをIDの降順で取得する。
// 下の一覧のID・タスク名の表示もBが実装する。
$stmt = db()->query('SELECT id, title, is_done FROM tasks ORDER BY id DESC');
$tasks = $stmt->fetchAll();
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

    <!-- B：4人の一覧への組み込みまで完了したら、この案内を削除する。 -->
    <aside class="notice"><strong>現在は共同編集演習用の骨組みです。</strong><span>A＝追加フォーム、B＝一覧、C＝状態と編集リンク、D＝削除フォームを、このindex.phpに実装します。</span><a href="practice.php">個別処理の確認フォームを開く →</a></aside>

    <section class="panel" aria-labelledby="create-heading">
      <div class="section-header">
        <h2 id="create-heading">タスクを追加</h2>
        <span class="role">Create</span>
      </div>

      <form action="create.php" method="post" class="task-entry">
        <?= csrf_field() ?>

        <div class="field">
          <label for="new-title">タスク名</label>
          <input id="new-title" name="title" type="text"
            required maxlength="100" placeholder="例：Gitの基本操作を復習する">
        </div>

        <button class="button" type="submit">追加する</button>
      </form>

      <p class="field-note">100文字以内で入力してください。</p>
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
                  <!-- B：IDは整数化、タスク名はh()を使って表示する。 -->
                  <td class="task-id"><?= (int) $task['id'] ?></td>
                  <td class="task-title"><?= h($task['title']) ?></td>


                  <!-- C：is_doneに応じて「完了」「未完了」を表示する。 -->
                  <td><?= (int) $task['is_done'] === 1 ? '完了' : '未完了' ?></td>


<td><div class="actions"><!-- C：編集リンク / D：削除フォーム -->
    <a href="update.php?id=<?= (int) $task['id'] ?>">編集</a> 
    <form action="delete.php" method="post">                
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= h($task['id']) ?>">
        <button class="button button-danger" type="submit">削除</button>
    </form>
</div></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <footer class="help">
      <h2>使い方</h2>
      <!-- AとB：次の同じ説明行を、各自の機能に合わせて変更する。 -->
      <p id="entry-help">タスクはID降順に表示されます。IDとタスク名を一覧で確認できます。</p>
      <p id="entry-help">タスク名を入力して「追加する」を押してください。</p>


      <p>編集からタスク名と完了状態を変更できます。削除は指定した1件に対して行います。</p>
    </footer>
  </main>
</body>
</html>
