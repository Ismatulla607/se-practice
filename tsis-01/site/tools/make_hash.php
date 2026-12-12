<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
fwrite(STDERR,"Enter a unique password (at least 12 characters). Input is hidden on Unix.\n");
$hidden=PHP_OS_FAMILY!=='Windows' && function_exists('shell_exec') && trim((string)shell_exec('stty -echo 2>/dev/null && echo ok'))==='ok';
try{$password=rtrim((string)fgets(STDIN),"\r\n");}finally{if($hidden){shell_exec('stty echo 2>/dev/null');fwrite(STDERR,"\n");}}
if(strlen($password)<12||strlen($password)>72){fwrite(STDERR,"Password must be 12–72 bytes.\n");exit(1);}
echo password_hash($password,PASSWORD_DEFAULT),PHP_EOL;
