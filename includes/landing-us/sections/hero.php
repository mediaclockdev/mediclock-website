<?php
/* * US page : hero — headline, three promises, two buttons, two app
   screens (the front one is the page's largest image, so it loads first),
   then four short facts in a row. */
?>
<section class="hero" id="hero">
  <div class="wrap">
    <div class="hero-grid">
      <div class="hero-copy">
        <h1><?= $e($us['hero_title']) ?></h1>
        <p class="lead"><?= $e($us['hero_lead']) ?></p>
        <?= us_checks($us['hero_checks']) ?>
        <div class="actions">
          <a class="btn" href="#book-a-call"><?= $e($us['hero_cta']) ?> <?= us_icon('arrow') ?></a>
          <a class="btn btn--line" href="#services"><?= $e($us['hero_cta_2']) ?></a>
        </div>
      </div>
      <div class="stage">
        <?php foreach ($us['hero_phones'] as $usPhone): ?>
        <span class="phone phone--<?= $e($usPhone['class']) ?>"><img src="<?= $e(img_src($usPhone['src'])) ?>" alt="<?= $e($usPhone['alt']) ?>" width="<?= (int) $usPhone['w'] ?>" height="<?= (int) $usPhone['h'] ?>"<?= $usPhone['class'] === 'front' ? ' fetchpriority="high"' : '' ?>></span>
        <?php endforeach; unset($usPhone); ?>
      </div>
    </div>
    <ul class="facts">
      <?php foreach ($us['facts'] as [$usStrong, $usSmall]): ?>
      <li><strong><?= $e($usStrong) ?></strong><span><?= $e($usSmall) ?></span></li>
      <?php endforeach; unset($usStrong, $usSmall); ?>
    </ul>
  </div>
</section>
