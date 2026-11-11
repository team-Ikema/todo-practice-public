<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    // TODO（C / Update・保存）
    // task_id()、task_title()、task_done()で入力を検証する。
    // 対象の存在を確認し、名前と完了状態を更新してredirect_to_list()する。
    // 同じ値で保存した場合も、正常な保存として扱う。
    not_implemented('Update（保存）');
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    fail('GETまたはPOSTで操作してください。', 405);
}

// TODO（C / Update・編集画面）
// 1. task_id($_GET['id'] ?? null)でIDを検証する。
// 2. DBから対象の1件を取得し、$taskに代入する。存在しなければfail(..., 404)。
// 3. require __DIR__ . '/views/edit-form.php'; で用意済みのフォームを表示する。
not_implemented('Update（編集画面）');
