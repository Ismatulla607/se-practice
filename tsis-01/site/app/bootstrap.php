<?php
declare(strict_types=1);
const LANGS = ['en','ru','kk'];
const PAGES = ['home','about','projects','activities','plans','contact','privacy','404'];
$config = is_file(__DIR__.'/config.php') ? require __DIR__.'/config.php' : [];
// PORTFOLIO_POSTGRES_SUPPORT: runtime secrets override local config.
function cfg(string $key, mixed $default = ''): mixed {
    global $config;
    $env = getenv(strtoupper($key));
    return $env !== false ? $env : ($config[$key] ?? $default);
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return rtrim((string)cfg('base_path'), '/').'/'.ltrim($path,'/'); }
function page_url(string $lang, string $page): string { return url($lang.'/'.($page === 'home' ? '' : $page.'/')); }
function secure_request(): bool {
    return (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (getenv('RENDER') === 'true' && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
}
function session_open(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1');
    session_name('portfolio_session');
    session_set_cookie_params(['lifetime'=>0,'path'=>url(),'secure'=>secure_request(),'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
function csrf(): string { session_open(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function posted(string $key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function valid_csrf(): bool { return hash_equals(csrf(), posted('csrf')); }
function redirect(string $to, int $code=303): never { header('Location: '.$to,true,$code); exit; }
function db(): PDO {
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    if (strlen((string)cfg('ip_key')) < 32) throw new RuntimeException('Missing configuration');
    $options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false];
    $databaseUrl = (string)cfg('database_url');
    if ($databaseUrl !== '') {
        $u = parse_url($databaseUrl);
        if (!$u || !in_array($u['scheme'] ?? '', ['postgres','postgresql'], true) || !isset($u['host'], $u['user'], $u['pass'], $u['path'])) throw new RuntimeException('Invalid database configuration');
        $host = $u['host']; $name = rawurldecode(ltrim($u['path'], '/')); $port = (int)($u['port'] ?? 5432);
        if (!preg_match('/^[a-zA-Z0-9.-]+$/D', $host) || !preg_match('/^[a-zA-Z0-9_-]+$/D', $name) || $port < 1 || $port > 65535) throw new RuntimeException('Invalid database configuration');
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$name;sslmode=require;connect_timeout=10", rawurldecode($u['user']), rawurldecode($u['pass']), $options);
        $pdo->exec("SET TIME ZONE 'UTC'");
    } else {
        if (!cfg('db_name') || !cfg('db_user')) throw new RuntimeException('Missing configuration');
        $pdo = new PDO('mysql:host='.cfg('db_host').';dbname='.cfg('db_name').';charset=utf8mb4', (string)cfg('db_user'), (string)cfg('db_password'), $options);
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}
function ip_hash(): string {
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    // Render's public Cloudflare ingress overwrites CF-Connecting-IP.
    $forwarded = (string)($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
    if (getenv('RENDER') === 'true' && filter_var($forwarded, FILTER_VALIDATE_IP)) $ip = $forwarded;
    return hash_hmac('sha256', $ip, (string)cfg('ip_key'));
}
function text_len(string $s): int { return preg_match_all('/./us',$s,$m) ?: 0; }
function valid_text(string $s,int $max): bool { return strlen($s)<=4*$max && preg_match('//u',$s)===1 && text_len($s)>=1 && text_len($s)<=$max && !str_contains($s,"\0"); }
// Serializes submissions from a single IP and scope; the attempt and action commit together.
function limited(string $scope,int $limit,callable $action): bool {
    $table = match($scope) {'contact'=>'contact_attempts','login'=>'login_attempts',default=>throw new LogicException('Invalid scope')};
    $pdo=db(); $ip=ip_hash();
    $pg = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql';
    $cutoff = $pg ? "CURRENT_TIMESTAMP - INTERVAL '1 hour'" : 'UTC_TIMESTAMP() - INTERVAL 1 HOUR';
    $lock = $pg ? 'INSERT INTO rate_locks (scope,ip_hash) VALUES (?,?) ON CONFLICT (scope,ip_hash) DO UPDATE SET touched_at=CURRENT_TIMESTAMP' : 'INSERT INTO rate_locks (scope,ip_hash) VALUES (?,?) ON DUPLICATE KEY UPDATE touched_at=CURRENT_TIMESTAMP';
    $pdo->beginTransaction();
    try {
        $s=$pdo->prepare($lock); $s->execute([$scope,$ip]);
        $s=$pdo->prepare("SELECT COUNT(*) FROM $table WHERE ip_hash=? AND created_at > $cutoff"); $s->execute([$ip]);
        if ((int)$s->fetchColumn()>=$limit) { $pdo->rollBack(); return false; }
        $s=$pdo->prepare("INSERT INTO $table (ip_hash) VALUES (?)"); $s->execute([$ip]);
        $action($pdo); $pdo->commit();
    } catch(Throwable $ex) { if($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
    // Best-effort bounded cleanup after releasing the per-IP lock.
    try { $pdo->exec($pg ? "DELETE FROM $table WHERE id IN (SELECT id FROM $table WHERE created_at <= $cutoff LIMIT 500)" : "DELETE FROM $table WHERE created_at <= $cutoff LIMIT 500"); } catch(Throwable $ex) { error_log('Portfolio rate cleanup failed'); }
    if (!$pg) try { $pdo->exec("DELETE FROM rate_locks WHERE touched_at <= $cutoff LIMIT 500"); } catch(Throwable $ex) { error_log('Portfolio lock cleanup failed'); }
    return true;
}
function admin_required(): void {
    session_open(); header('Cache-Control: no-store');
    if (empty($_SESSION['admin']) || time()-(int)($_SESSION['last_seen']??0)>1800) { unset($_SESSION['admin'],$_SESSION['last_seen']); redirect(url('admin/login.php')); }
    $_SESSION['last_seen']=time();
}
function header_security(): void {
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY'); header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'");
}
header_security();
function preferred_language(string $header): string {
    $best='en'; $weight=-1.0;
    foreach(explode(',',$header) as $part){ $bits=explode(';',trim($part)); $lang=strtolower(explode('-',trim($bits[0]))[0]); $q=1.0;
        if(isset($bits[1]) && preg_match('/q\s*=\s*([0-9.]+)/i',$bits[1],$m)) $q=(float)$m[1];
        if(in_array($lang,LANGS,true)&&$q>0&&$q<=1&&$q>$weight){$best=$lang;$weight=$q;}
    } return $best;
}
