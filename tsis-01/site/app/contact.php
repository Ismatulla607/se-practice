<?php
$errors=[]; $values=['name'=>'','email'=>'','message'=>'']; $success=false;
if($page==='contact') {
 session_open(); header('Cache-Control: no-store');
 if($_SERVER['REQUEST_METHOD']==='POST') {
  foreach($values as $k=>$v) $values[$k]=posted($k);
  if(!valid_csrf()) { $errors[]='err_csrf'; http_response_code(403); }
  elseif(!is_string($_POST['website']??null) || posted('website')!=='') { $errors[]='err_spam'; http_response_code(400); }
  else {
   if(!valid_text($values['name'],100)) $errors[]='err_name';
   if(strlen($values['email'])>254 || !filter_var($values['email'],FILTER_VALIDATE_EMAIL)) $errors[]='err_email';
   if(!valid_text($values['message'],2000)) $errors[]='err_message';
   if($errors) http_response_code(422);
   else try {
    $ok=limited('contact',3,function(PDO $pdo) use($values){$s=$pdo->prepare('INSERT INTO messages (name,email,message) VALUES (?,?,?)');$s->execute([$values['name'],$values['email'],$values['message']]);});
    if(!$ok) { $errors[]='err_rate'; http_response_code(429); }
    else { $_SESSION['contact_success']=true; redirect(page_url($lang,'contact')); }
   } catch(Throwable $ex){error_log('Portfolio contact failed');$errors[]='err_service';http_response_code(503);}
  }
 }
 if(!empty($_SESSION['contact_success'])) {$success=true;unset($_SESSION['contact_success']);}
}
