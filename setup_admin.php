<?php
require_once __DIR__ . '/config/config.php';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $message = 'Enter a valid name/email and password of at least 10 characters.';
    } else {
        $s=db()->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)');
        $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        $message='Admin created. Delete setup_admin.php now, then sign in.';
        $count=1;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head>
<body class="auth-bg"><div class="container py-5"><div class="auth-card mx-auto"><div class="brand mb-3">LOYAL<span>BOX</span></div><h1 class="h3">Initial admin setup</h1>
<?php if($message): ?><div class="alert alert-info"><?=e($message)?></div><?php endif;?>
<?php if($count>0): ?><p>An admin account already exists. Delete <code>setup_admin.php</code> and continue to <a href="admin/login.php">admin login</a>.</p>
<?php else: ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label class="form-label">Admin name</label><input class="form-control mb-3" name="name" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password (10+ characters)</label><input class="form-control mb-3" type="password" name="password" minlength="10" required><button class="btn btn-primary w-100">Create admin</button></form><?php endif;?></div></div></body></html>
