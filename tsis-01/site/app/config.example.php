<?php
declare(strict_types=1);
return [
    'db_host' => 'localhost',
    'db_name' => 'portfolio',
    'db_user' => 'portfolio',
    'db_password' => '',
    'admin_email' => 'owner@example.invalid', // TODO(owner): replace with your login email
    'admin_password_hash' => '', // generate with tools/make_hash.php
    'ip_key' => '', // generate with php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
    'public_email' => '', // TODO(owner): optional public email, separate from login
    'base_path' => '', // empty for a site at the root of a domain
];
