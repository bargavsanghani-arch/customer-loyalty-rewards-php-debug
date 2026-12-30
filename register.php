<?php
require_once __DIR__.'/config/config.php';
if (!empty($_SESSION['customer_id'])) redirect('customer/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $name=trim($_POST['full_name']??'');$email=strtolower(trim($_POST['email']??''));$phone=trim($_POST['phone']??'');$pass=(string)($_POST['password']??'');
 if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||!preg_match('/^\+?[0-9\s()-]{7,20}$/',$phone)||strlen($pass)<8){$error='Please check your details. Password must be at least 8 characters.';}
 else {try{$s=db()->prepare('INSERT INTO customers(full_name,email,phone,password_hash) VALUES(?,?,?,?)');$s->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);session_regenerate_id(true);$_SESSION['customer_id']=(int)db()->lastInsertId();$_SESSION['customer_name']=$name;redirect('customer/dashboard.php');}catch(PDOException $ex){
    // Keep technical details in the PHP error log; show them only on local XAMPP.
    error_log('Customer registration failed: '.$ex->getMessage());
    $sqlState = (string)$ex->getCode();
    if ($sqlState === '23000') {
        $error = 'This email is already registered. Please use another email or sign in.';
    } elseif (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
        $error = 'Local database error: '.$ex->getMessage();
    } else {
        $error = 'Unable to create account. Please try again or contact the administrator.';
    }
}}
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create account</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body class="auth-bg"><div class="container py-5"><div class="auth-card mx-auto"><a class="brand text-decoration-none" href="index.php">LOYAL<span>BOX</span></a><h1 class="h3 mt-4 fw-bold">Join the rewards club</h1><p class="text-secondary">Create your account to start collecting points.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label class="form-label">Full name</label><input class="form-control mb-3" name="full_name" maxlength="100" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Phone</label><input class="form-control mb-3" name="phone" required><label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" minlength="8" required><button class="btn btn-primary w-100">Create account</button></form><p class="text-center mt-3 mb-0 small">Already registered? <a href="login.php">Sign in</a></p></div></div></body></html>
