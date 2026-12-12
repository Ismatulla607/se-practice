<?php
declare(strict_types=1);
// Shared page controller. Language entry points only select $lang and $page.
if (!in_array($lang, LANGS, true) || !in_array($page, PAGES, true)) {
    throw new LogicException('Invalid page');
}
$tr = require __DIR__.'/lang/'.$lang.'.php';
function t(string $key): string { global $tr; return e($tr[$key] ?? $key); }
function link_to(string $page): string { global $lang; return e(page_url($lang, $page)); }
$projects = require __DIR__.'/projects.php';
$hobbySymbols = [3=>'◇', 4=>'⚽', 5=>'↗', 6=>'♫'];
if ($page === '404') http_response_code(404);
if ($page === 'contact') require __DIR__.'/contact.php';
require __DIR__.'/views/partials/project-cards.php';
require __DIR__.'/views/partials/header.php';
if ($page !== 'home') require __DIR__.'/views/partials/page-heading.php';
require __DIR__.'/views/pages/'.$page.'.php';
require __DIR__.'/views/partials/footer.php';
