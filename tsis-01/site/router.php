<?php
// Local PHP server router, matching Apache's directory and 404 behavior.
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH) ?: '/';
$decoded=rawurldecode($path);
if (preg_match('~(?:^|/)(?:\.|_init\.php|_layout\.php|app(?:/|$)|database(?:/|$)|tools(?:/|$)|docs(?:/|$))~i',$decoded)) { http_response_code(403); exit('Forbidden'); }
$root=realpath(__DIR__.'/public');
$file=realpath($root.$decoded);
if($file && str_starts_with($file,$root.'/') && is_file($file)) return false;
if($file && ($file===$root || str_starts_with($file,$root.'/')) && is_dir($file) && is_file($file.'/index.php')) return false;
require $root.'/404.php';
