<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require_post();
require_csrf();

// TODO（A / Create）
// 1. task_title($_POST['title'] ?? null)でタスク名を検証する。

$title = task_title($_POST['title'] ?? null);

// 2. db()とプリペアドステートメントでtasksに1件登録する。
//    新規タスクのis_doneは0（未完了）。

$pdo = db();

$stmt = $pdo->prepare('INSERT INTO tasks(title, is_done) VALUES(:title, 0)');

$stmt->execute(['title' => $title]);

// 3. redirect_to_list()で一覧へ戻る。
redirect_to_list();
// 完成したら、下のnot_implemented()を取り除く。
// not_implemented('Create');
