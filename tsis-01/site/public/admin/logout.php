<?php
declare(strict_types=1);
require dirname(__DIR__).'/_init.php'; admin_required();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Allow: POST');http_response_code(405);exit('Method not allowed');}
if(!valid_csrf()){http_response_code(403);exit('Invalid CSRF token');}
$_SESSION=[];$p=session_get_cookie_params();setcookie(session_name(),'', ['expires'=>time()-3600,'path'=>$p['path'],'secure'=>$p['secure'],'httponly'=>true,'samesite'=>'Lax']);session_destroy();redirect(url('admin/login.php'));
