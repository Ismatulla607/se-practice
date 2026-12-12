<?php
require __DIR__.'/_init.php';
$path = parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH) ?: '';
$path=substr($path,strlen((string)cfg('base_path')));
$first=explode('/',trim($path,'/'))[0];
$lang=in_array($first,LANGS,true)?$first:preferred_language($_SERVER['HTTP_ACCEPT_LANGUAGE']??'');
$page='404'; require $app.'/page.php';
