<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/../app/bootstrap.php';
try {
    if (!filter_var(cfg('admin_email'), FILTER_VALIDATE_EMAIL) || empty(password_get_info((string)cfg('admin_password_hash'))['algo'])) throw new RuntimeException('Missing admin configuration');
    $pdo = db();
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'pgsql') throw new RuntimeException('Expected PostgreSQL');
    $pdo->beginTransaction();
    $pdo->exec('SELECT pg_advisory_xact_lock(7301351)');
    $pdo->exec(file_get_contents(__DIR__.'/../database/schema-postgres.sql'));
    $pdo->commit();
    echo "PostgreSQL schema ready.\n";
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Database initialization failed. Check DATABASE_URL, IP_KEY, ADMIN_EMAIL and ADMIN_PASSWORD_HASH.\n");
    exit(1);
}
