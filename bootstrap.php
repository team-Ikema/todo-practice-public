<?php
declare(strict_types=1);

// 共通処理です。CRUD担当者は、このファイルをrequireして使います。
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $local = __DIR__ . '/config.local.php';
    $config = require (is_file($local) ? $local : __DIR__ . '/config.example.php');
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'], (int) $config['port'], $config['database']
    );
    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        fail('DBへ接続できません。MySQLの起動、SQLの取り込み、接続設定を確認してください。', 503);
    }
    return $pdo;
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        fail('この操作はフォームから送信してください。', 405);
    }
}

function require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        fail('送信内容を確認できません。一覧画面を開き直して操作してください。', 403);
    }
}

function task_id(mixed $value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail('タスクIDは1以上の整数で指定してください。', 400);
    }
    return $id;
}

function task_title(mixed $value): string
{
    if (!is_string($value)) {
        fail('タスク名を入力してください。', 422);
    }
    $title = trim($value);
    if ($title === '' || mb_strlen($title, 'UTF-8') > 100) {
        fail('タスク名は前後の空白を除いて1〜100文字で入力してください。', 422);
    }
    return $title;
}

function task_done(mixed $value): int
{
    if ($value === null || $value === '0' || $value === 0) {
        return 0;
    }
    if ($value === '1' || $value === 1) {
        return 1;
    }
    fail('完了状態の指定が正しくありません。', 422);
}

function redirect_to_list(): void
{
    header('Location: index.php', true, 303);
    exit;
}

function fail(string $message, int $status): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="ja"><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>Todoアプリ</title><link rel="stylesheet" href="assets/style.css">';
    echo '<main class="page error-page"><section class="panel">';
    echo '<p class="eyebrow">Todoアプリ</p><h1>操作を確認してください</h1>';
    echo '<p>' . h($message) . '</p><a class="button" href="index.php">一覧に戻る</a>';
    echo '</section></main></html>';
    exit;
}

function not_implemented(string $operation): void
{
    fail($operation . 'は未実装です。担当ファイルのTODOを実装してください。', 501);
}
