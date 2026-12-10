<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

//　保存
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    
    // 入力を検証する。
    $id    = task_id($_POST['id'] ?? null);
    $title = task_title($_POST['title'] ?? null);
    $done  = task_done($_POST['is_done'] ?? null);

    $pdo = db();
    // 1.存在確認
    $stmt = $pdo->prepare('SELECT id FROM tasks WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        fail('指定したタスクは見つかりませんでした。', 404);
    }

    // 2. 更新
    $stmt = $pdo->prepare('UPDATE tasks SET title = ?, is_done = ? WHERE id = ?');
    $stmt->execute([$title, $done, $id]);

    redirect_to_list();
    // 同じ値で保存した場合も、正常な保存として扱う。
    
}

// 編集画面
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    fail('GETまたはPOSTで操作してください。', 405);
}

// IDを検証する。
    $id = task_id($_GET['id'] ?? null);

// 2. DBから対象の1件を取得し、$taskに代入。存在しなければ404
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, title, is_done FROM tasks WHERE id = ?');
    $stmt->execute([$id]);
    $task = $stmt->fetch();

    if ($task === false) {
        fail('指定したタスクは見つかりませんでした。', 404);
    }

// 用意済みのフォームを表示
    require __DIR__ . '/views/edit-form.php';

