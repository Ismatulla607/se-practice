<?php
declare(strict_types=1);
$base=array_keys(require __DIR__.'/../app/lang/en.php'); sort($base);
foreach(['en','ru','kk'] as $lang){$data=require __DIR__.'/../app/lang/'.$lang.'.php';$keys=array_keys($data);sort($keys);if($keys!==$base || in_array('', $data,true)){fwrite(STDERR,"Translation mismatch: $lang\n");exit(1);}}
echo 'PASS: '.count($base)." identical translation keys in en/ru/kk\n";
