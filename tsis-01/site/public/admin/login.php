<?php
declare(strict_types=1);
require dirname(__DIR__).'/_init.php'; require __DIR__.'/_layout.php';
session_open(); header('Cache-Control: no-store');
if(!empty($_SESSION['admin']) && time()-(int)($_SESSION['last_seen']??0)<=1800) redirect(url('admin/inbox.php'));
$error=''; $email='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $email=posted('email'); $password=is_string($_POST['password']??null)?$_POST['password']:'';
 if(!valid_csrf()){http_response_code(403);$error='Session expired. Try again.';}
 else try {
  $hash=(string)cfg('admin_password_hash'); if(!$hash||!cfg('admin_email')) throw new RuntimeException('Admin not configured');
  $valid=false;
  $allowed=limited('login',5,function(PDO $pdo) use($email,$password,$hash,&$valid){
   $passwordOk=strlen($password)<=4096 && password_verify($password,$hash);
   $emailOk=strlen($email)<=254 && hash_equals(strtolower((string)cfg('admin_email')),strtolower($email));
   $valid=$passwordOk&&$emailOk;
  });
  if(!$allowed){http_response_code(429);$error='Too many attempts. Try again later.';}
  elseif(!$valid){http_response_code(401);$error='Wrong email or password.';}
  else {session_regenerate_id(true);$_SESSION=['admin'=>true,'last_seen'=>time(),'csrf'=>bin2hex(random_bytes(32))];redirect(url('admin/inbox.php'));}
 }catch(Throwable $ex){error_log('Portfolio login failed');http_response_code(503);$error='Login is temporarily unavailable.';}
}
admin_head('Admin login'); ?>
<section class="detail-card"><p>Authorized owner only.</p><?php if($error):?><p class="notice error" role="alert"><?=e($error)?></p><?php endif;?><form class="admin-form" method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><label for="email">Email</label><input id="email" type="email" name="email" autocomplete="username" required maxlength="254" value="<?=e($email)?>"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required maxlength="4096"><button class="button primary" type="submit">Sign in</button></form></section><?php admin_foot(); ?>
