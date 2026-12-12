<section class="section interests-section"><h2><?=t('personal_title')?></h2><p><?=t('personal_intro')?></p>
<div class="detail-grid hobby-grid"><?php foreach([4,3,5,6] as $i): ?>
<article class="detail-card hobby-card reveal"><span class="hobby-symbol" aria-hidden="true"><?=e($hobbySymbols[$i])?></span><h3><?=t('interest'.$i)?></h3><p><?=t('interest'.$i.'_desc')?></p></article><?php endforeach; ?></div></section>
<section class="section interests-section"><h2><?=t('technical_title')?></h2><div class="detail-grid"><?php foreach([1,2] as $i): ?><article class="detail-card reveal"><h3><?=t('interest'.$i)?></h3><p><?=t('interest'.$i.'_desc')?></p></article><?php endforeach; ?></div></section>
