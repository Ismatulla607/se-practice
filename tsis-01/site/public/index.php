<?php
require __DIR__.'/_init.php';
header('Vary: Accept-Language'); header('Cache-Control: no-store');
redirect(page_url(preferred_language($_SERVER['HTTP_ACCEPT_LANGUAGE']??''),'home'),302);
