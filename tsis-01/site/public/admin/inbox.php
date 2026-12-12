<?php
declare(strict_types=1);
require dirname(__DIR__).'/_init.php'; require __DIR__.'/_layout.php'; admin_required();
$error='';$messages=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!valid_csrf()){http_response_code(403);$error='Invalid CSRF token.';}
 elseif(!ctype_digit(posted('id'))||strlen(posted('id'))>20){http_response_code(400);$error='Invalid message ID.';}
 else try{$s=db()->prepare('DELETE FROM messages WHERE id=?');$s->execute([posted('id')]);redirect(url('admin/inbox.php'));}catch(Throwable $ex){http_response_code(503);$error='Unable to delete message.';error_log('Portfolio deletion failed');}
}
try{$pageNum=filter_var($_GET['page']??1,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100000]])?:1;$offset=($pageNum-1)*30;$s=db()->prepare('SELECT id,name,email,message,created_at FROM messages ORDER BY created_at DESC,id DESC LIMIT 31 OFFSET ?');$s->bindValue(1,$offset,PDO::PARAM_INT);$s->execute();$messages=$s->fetchAll();$more=count($messages)>30;if($more)array_pop($messages);}catch(Throwable $ex){$error='Inbox is temporarily unavailable.';http_response_code(503);error_log('Portfolio inbox failed');$pageNum=1;$more=false;}
admin_head('Inbox'); ?>
<div class="admin-actions"><p>Contact messages · UTC</p><form method="post" action="<?=e(url('admin/logout.php'))?>"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><button class="button secondary">Sign out</button></form></div><?php if($error):?><p class="notice error" role="alert"><?=e($error)?></p><?php endif;?><?php if(!$messages&&!$error):?><p class="detail-card">No messages on this page.</p><?php endif;?><?php foreach($messages as $msg):?><article class="detail-card"><span class="mono">#<?=e((string)$msg['id'])?> · <?=e($msg['created_at'])?></span><h2><?=e($msg['name'])?></h2><p class="admin-meta"><?=e($msg['email'])?></p><p class="admin-message"><?=e($msg['message'])?></p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=e((string)$msg['id'])?>"><button class="button secondary" type="submit">Delete message</button></form></article><?php endforeach;?><div class="actions"><?php if($pageNum>1):?><a class="button secondary" href="?page=<?=$pageNum-1?>">Previous</a><?php endif;?><?php if($more):?><a class="button secondary" href="?page=<?=$pageNum+1?>">Next</a><?php endif;?></div><?php admin_foot(); ?>
