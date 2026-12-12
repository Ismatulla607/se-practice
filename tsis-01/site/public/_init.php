<?php
declare(strict_types=1);
$app = is_file(__DIR__.'/../app/bootstrap.php') ? __DIR__.'/../app' : __DIR__.'/app';
require_once $app.'/bootstrap.php';
