<?php
declare(strict_types=1);
function admin_head(string $title): void { ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?=e($title)?> | Portfolio admin</title><script src="<?=e(url('assets/js/theme.js'))?>"></script><link rel="stylesheet" href="<?=e(url('assets/css/site.css'))?>"></head><body><main class="shell admin-shell"><p class="eyebrow">ID / PRIVATE ADMIN</p><h1><?=e($title)?></h1><p><a class="text-link" href="<?=e(page_url('en','home'))?>">← Public website</a></p><?php }
function admin_foot(): void { ?></main></body></html><?php }
