<?php
declare(strict_types=1);

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'customer_loyalty');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('APP_URL', rtrim(getenv('APP_URL') ?: '', '/'));

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('loyalty_session');
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
    return $pdo;
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf'] ?? '', (string)$_POST['csrf_token'])) {
        http_response_code(419); exit('Session expired. Please go back and try again.');
    }
}
function redirect(string $path): never { header('Location: ' . $path); exit; }
function flash(string $message, string $type='success'): void {
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}
function customer_required(): void {
    if (empty($_SESSION['customer_id'])) redirect('login.php');
}
function admin_required(): void {
    if (empty($_SESSION['admin_id'])) redirect('admin/login.php');
}
function points_balance(int $customerId): int {
    $s = db()->prepare('SELECT COALESCE(SUM(points_change),0) FROM points_ledger WHERE customer_id=?');
    $s->execute([$customerId]); return (int)$s->fetchColumn();
}
function app_base(): string {
    if (APP_URL !== '') return APP_URL;
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $folder = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $folder = preg_replace('~/admin$~', '', $folder);
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($folder ?: '');
}
