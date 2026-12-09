<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require_post();
require_csrf();

// TODO（D / Delete）
// 1. task_id($_POST['id'] ?? null)でIDを検証する。
$id = task_id($_POST['id'] ?? null);

// 2. プリペアドステートメントで対象の1件だけを削除する。
$stmt = db()->prepare('DELETE FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);

//    対象が存在しなければfail(..., 404)。
if ($stmt->rowCount() === 0) {
    fail('Task not found', 404);
}

// 3. redirect_to_list()で一覧へ戻る。
redirect_to_list();

// 完成したら、下のnot_implemented()を取り除く。
not_implemented('Delete');
