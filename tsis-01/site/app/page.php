<?php
declare(strict_types=1);
if (!in_array($lang,LANGS,true) || !in_array($page,PAGES,true)) throw new LogicException('Invalid page');
$tr=require __DIR__.'/lang/'.$lang.'.php';
function t(string $key): string { global $tr; return e($tr[$key]??$key); }
function link_to(string $page): string { global $lang; return e(page_url($lang,$page)); }
$projects=[
 ['p1','01','Python · React · TypeScript','https://github.com/Ismatulla607/se-practice','repo','project_note'],
 ['p2','02','Unity · C# · LAN',null,null,'team_note'], // TODO(owner): project repository
 ['p3','03','Python · JavaScript','https://english-battle-mk88.onrender.com','live','project_note'], // TODO(owner): confirm deployment/link
 ['p4','04','Java · Maven',null,null,'project_note'], // TODO(owner): confirm repository and permission to share
];
$errors=[]; $values=['name'=>'','email'=>'','message'=>'']; $success=false;
if($page==='404') http_response_code(404);
if($page==='contact') {
 session_open(); header('Cache-Control: no-store');
 if($_SERVER['REQUEST_METHOD']==='POST') {
  foreach($values as $k=>$v) $values[$k]=posted($k);
  if(!valid_csrf()) { $errors[]='err_csrf'; http_response_code(403); }
  elseif(!is_string($_POST['website']??null) || posted('website')!=='') { $errors[]='err_spam'; http_response_code(400); }
  else {
   if(!valid_text($values['name'],100)) $errors[]='err_name';
   if(strlen($values['email'])>254 || !filter_var($values['email'],FILTER_VALIDATE_EMAIL)) $errors[]='err_email';
   if(!valid_text($values['message'],2000)) $errors[]='err_message';
   if($errors) http_response_code(422);
   else try {
    $ok=limited('contact',3,function(PDO $pdo) use($values){$s=$pdo->prepare('INSERT INTO messages (name,email,message) VALUES (?,?,?)');$s->execute([$values['name'],$values['email'],$values['message']]);});
    if(!$ok) { $errors[]='err_rate'; http_response_code(429); }
    else { $_SESSION['contact_success']=true; redirect(page_url($lang,'contact')); }
   } catch(Throwable $ex){error_log('Portfolio contact failed');$errors[]='err_service';http_response_code(503);}
  }
 }
 if(!empty($_SESSION['contact_success'])) {$success=true;unset($_SESSION['contact_success']);}
}
function project_cards(array $items): void { foreach($items as [$id,$num,$stack,$link,$linkType,$note]): ?>
 <article class="project-card reveal"><div class="project-top"><span class="mono"><?=e($num)?> / <?=t($note)?></span><span class="project-icon" aria-hidden="true">↗</span></div><div class="project-visual visual-<?=e($num)?>" aria-hidden="true"><span><?= ['01'=>'{ }','02'=>'＋','03'=>'Q?','04'=>'[ ]'][$num] ?></span><i></i><i></i><i></i></div><h3><?=t($id)?></h3><p><?=t($id.'_desc')?></p><div class="stack"><?=e($stack)?></div><?php if($link): ?><a class="text-link" href="<?=e($link)?>" target="_blank" rel="noopener noreferrer"><?=t($linkType)?> <span aria-hidden="true">↗</span></a><?php endif;?></article>
<?php endforeach; }
$nav=['home','about','projects','activities','plans','contact'];
?>
<!doctype html>
<html lang="<?=e($lang)?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="<?=t($page.'_desc')?>"><meta name="color-scheme" content="light dark"><title><?=t($page)?> | <?=t('name')?></title>
<?php foreach(LANGS as $l): ?><link rel="alternate" hreflang="<?=e($l)?>" href="<?=e(page_url($l,$page))?>"><?php endforeach; ?><link rel="alternate" hreflang="x-default" href="<?=e(page_url('en',$page))?>">
<link rel="icon" href="<?=e(url('assets/img/mark.svg'))?>" type="image/svg+xml"><script src="<?=e(url('assets/js/theme.js'))?>"></script><link rel="stylesheet" href="<?=e(url('assets/css/site.css'))?>"><script defer src="<?=e(url('assets/js/site.js'))?>"></script></head>
<body><a class="skip" href="#main"><?=t('skip')?></a><header class="site-header"><div class="shell header-inner"><a class="brand" href="<?=link_to('home')?>"><span class="brand-mark" aria-hidden="true">ID<span>.</span></span><span class="brand-label">IS<span>MATULLA</span><small><?=t('label_portfolio')?> / 2026</small></span></a><button class="menu-button icon-button" type="button" aria-controls="navigation" aria-expanded="false" aria-label="<?=t('menu')?>">☰</button><nav id="navigation" aria-label="<?=t('label_navigation')?>"><?php foreach($nav as $item): ?><a href="<?=link_to($item)?>" <?=$page===$item?'aria-current="page"':''?>><?=t($item)?></a><?php endforeach;?></nav><div class="header-controls"><div class="languages" aria-label="Language / Язык / Тіл"><?php foreach(['en'=>'EN','ru'=>'RU','kk'=>'KZ'] as $l=>$label): ?><a href="<?=e(page_url($l,$page))?>" lang="<?=e($l)?>" hreflang="<?=e($l)?>" <?=$l===$lang?'aria-current="true"':''?>><?=e($label)?></a><?php endforeach;?></div><button type="button" class="icon-button theme-button" aria-label="<?=t('theme')?>" title="<?=t('theme')?>"><span aria-hidden="true">◐</span></button></div></div></header>
<main id="main" class="shell">
<?php if($page==='home'): ?>
<section class="hero"><div class="hero-copy reveal"><p class="eyebrow"><span class="status-dot"></span><?=t('eyebrow')?></p><h1><?=t('name')?><span class="accent">.</span></h1><p class="hero-heading"><?=nl2br(t('hero_title'))?></p><p class="intro"><?=t('intro')?></p><div class="actions"><a class="button primary" href="<?=link_to('projects')?>"><?=t('view_projects')?> <span aria-hidden="true">↗</span></a><a class="button secondary" href="<?=link_to('contact')?>"><?=t('get_in_touch')?></a></div></div><div class="portrait-frame reveal"><div class="portrait-meta mono"><span>01 / <?=t('label_profile')?></span><span>●</span></div><?php $imgRoot=dirname(__DIR__).'/public/assets/img/'; if(!is_dir($imgRoot)) $imgRoot=dirname(__DIR__).'/assets/img/'; if(is_file($imgRoot.'profile.jpg')): $dims=@getimagesize($imgRoot.'profile.jpg')?:[600,600]; ?><picture><?php if(is_file($imgRoot.'profile.webp')): ?><source srcset="<?=e(url('assets/img/profile.webp'))?>" type="image/webp"><?php endif;?><img src="<?=e(url('assets/img/profile.jpg'))?>" width="<?=$dims[0]?>" height="<?=$dims[1]?>" alt="<?=t('profile_alt')?>" loading="eager" fetchpriority="high"></picture><?php else: ?><div class="portrait-placeholder" role="img" aria-label="<?=t('placeholder')?>"><div class="orb"></div><span>ID<span>.</span></span><div class="portrait-code mono">&lt; / &gt;</div></div><?php endif;?><div class="portrait-bottom"><div><strong><?=t('name')?></strong><small><?=t('focus')?></small></div><span class="mono">KZ</span></div></div></section>
<div class="facts reveal"><div><span class="mono">01 / KBTU</span><strong><?=t('year')?></strong><small><?=t('major')?></small></div><div><span class="mono">02 / <?=t('label_dev')?></span><strong><?=t('focus')?></strong><small>Python · Java · SQL</small></div><div><span class="mono">03 / <?=t('label_location')?></span><strong><?=t('location')?></strong><small>KZ</small></div></div>
<section class="section"><div class="section-heading"><div><p class="eyebrow">02 / <?=t('label_work')?></p><h2><?=t('selected')?></h2></div><a class="text-link" href="<?=link_to('projects')?>"><?=t('all_projects')?> ↗</a></div><div class="project-grid"><?php project_cards($projects);?></div></section>
<section class="section skills-section reveal"><div><p class="eyebrow">03 / <?=t('label_stack')?></p><h2><?=t('skills')?></h2></div><div class="chips"><?php foreach(['Python','Java','C++','PostgreSQL','Git / GitHub','React','TypeScript','Unity','C#','Cisco NetAcad'] as $skill):?><span><?=e($skill)?></span><?php endforeach;?></div></section>
<?php else: ?><section class="page-heading reveal"><p class="eyebrow"><span class="status-dot"></span><?=t('label_portfolio')?> / <?=t($page)?></p><h1><?=t($page)?><span class="accent">.</span></h1><p><?=t($page.'_desc')?></p></section>
<?php if($page==='about'): ?>
<section class="education reveal"><div class="edu-mark">KBTU<span>.</span></div><div><p class="eyebrow"><?=t('education')?></p><h2><?=t('university')?></h2><p><?=t('major')?> · <?=t('year')?></p></div></section><!-- TODO(owner): previous school, if desired -->
<section class="section"><h2><?=t('coursework')?></h2><div class="detail-grid"><?php for($i=1;$i<=6;$i++):?><article class="detail-card reveal"><span class="mono">0<?=$i?> / <?=t('label_course')?></span><h3><?=t('course'.$i)?></h3><p><?=t('course'.$i.'_desc')?></p></article><?php endfor;?></div></section><section class="section"><h2><?=t('experience')?></h2><div class="timeline"><?php for($i=1;$i<=2;$i++):?><article class="reveal"><span class="mono"><?=t('job'.$i.'_date')?></span><h3><?=t('job'.$i)?></h3></article><?php endfor;?></div></section>
<?php elseif($page==='projects'): ?><div class="project-grid"><?php project_cards($projects);?></div>
<?php elseif($page==='activities'||$page==='plans'): $prefix=$page==='activities'?'interest':'plan';?><div class="detail-grid"><?php for($i=1;$i<=3;$i++):?><article class="detail-card reveal"><span class="mono">0<?=$i?> / <?=t('label_'.$prefix)?></span><h2><?=t($prefix.$i)?></h2><p><?=t($prefix.$i.'_desc')?></p></article><?php endfor;?></div><!-- TODO(owner): add confirmed activities, awards or specific career plans -->
<?php elseif($page==='contact'): ?><div class="contact-grid"><aside class="detail-card reveal"><h2><?=t('get_in_touch')?></h2><p><?=t('contact_desc')?></p><a class="text-link" href="https://github.com/Ismatulla607" target="_blank" rel="noopener noreferrer">GitHub / Ismatulla607 ↗</a><?php $publicEmail=(string)cfg('public_email');if(filter_var($publicEmail,FILTER_VALIDATE_EMAIL)): [$local,$domain]=explode('@',$publicEmail,2);?><p><?=t('email')?>: <span class="obfuscated-email" data-local="<?=e($local)?>" data-domain="<?=e($domain)?>"><?=e($local)?> [at] <?=e($domain)?></span></p><?php endif;?></aside><section class="detail-card reveal"><h2><?=t('form_title')?></h2><?php if($success):?><p class="notice success" role="status"><?=t('success')?></p><?php endif;?><?php if($errors):?><div class="notice error" role="alert"><ul><?php foreach($errors as $error):?><li><?=t($error)?></li><?php endforeach;?></ul></div><?php endif;?><form method="post" action="<?=link_to('contact')?>"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><div class="honeypot" aria-hidden="true"><label><?=t('label_website')?><input name="website" tabindex="-1" autocomplete="off"></label></div><label for="name"><?=t('form_name')?></label><input id="name" name="name" autocomplete="name" maxlength="100" required value="<?=e($values['name'])?>"><label for="email"><?=t('form_email')?></label><input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?=e($values['email'])?>"><label for="message"><?=t('form_message')?></label><textarea id="message" name="message" maxlength="2000" rows="6" required><?=e($values['message'])?></textarea><p class="form-note"><?=t('form_notice')?> <a href="<?=link_to('privacy')?>"><?=t('privacy')?></a></p><button class="button primary" type="submit"><?=t('send')?> ↗</button></form></section></div>
<?php elseif($page==='privacy'): ?><article class="detail-card privacy-copy reveal"><?php for($i=1;$i<=4;$i++):?><p><?=t('privacy'.$i)?></p><?php endfor;?></article>
<?php elseif($page==='404'):?><a class="button primary" href="<?=link_to('home')?>"><?=t('back_home')?> ↗</a><?php endif; endif;?>
</main><footer class="site-footer"><div class="shell footer-inner"><div><strong><?=t('name')?><span class="accent">.</span></strong><p><?=t('footer')?></p></div><div class="footer-links"><a href="https://github.com/Ismatulla607" target="_blank" rel="noopener noreferrer">GitHub ↗</a><a href="<?=link_to('privacy')?>"><?=t('privacy')?></a><span class="mono">© <?=date('Y')?></span></div></div></footer></body></html>
