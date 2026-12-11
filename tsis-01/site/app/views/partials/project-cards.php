<?php
function project_cards(array $items): void { foreach($items as [$id,$num,$stack,$link,$linkType,$note]): ?>
 <article class="project-card reveal"><div class="project-top"><span class="mono"><?=e($num)?> / <?=t($note)?></span></div><h3><?=t($id)?></h3><p><?=t($id.'_desc')?></p><div class="stack"><?=e($stack)?></div><?php if($link): ?><a class="text-link" href="<?=e($link)?>" target="_blank" rel="noopener noreferrer"><?=t($linkType)?> <span aria-hidden="true">↗</span></a><?php endif;?></article>
<?php endforeach; }
