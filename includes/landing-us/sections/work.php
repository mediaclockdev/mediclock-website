<?php
/* * US page : our work — a sliding row of project images.
   The arrows sit on the slider itself, at the middle of the images (no
   separate row above it), with dots underneath. Whole cards only, as on the
   v2 page: one on a phone, two on a tablet or desktop. It moves on by itself every few seconds
   (data-autoplay, in ms) and goes back to the first project after the last;
   it stops while the visitor hovers, focuses or touches it, and never moves
   on its own for visitors who ask for reduced motion (landing-us.js).
   Each image sits on its own soft background colour ('bg' in the data). */
?>
<section class="section section--dark" id="work" aria-labelledby="h-work">
  <div class="wrap">
    <?= us_intro('h-work', $us['work_title']) ?>
    <div class="body rail-box" data-rail data-autoplay="4500">
      <ul class="rail work" id="work-rail" tabindex="0" aria-label="Projects">
        <?php foreach ($us['work'] as $usItem): ?>
        <li>
          <div class="shot" style="background:<?= $e($usItem['bg']) ?>"><img src="<?= $e(img_src('landing-us/work/' . $usItem['img'])) ?>" alt="<?= $e($usItem['alt']) ?>" width="1000" height="<?= (int) $usItem['h'] ?>" loading="lazy" decoding="async"></div>
          <p class="kind"><?= $e($usItem['kind']) ?></p><h3><?= $e($usItem['name']) ?></h3><p><?= $e($usItem['text']) ?></p>
        </li>
        <?php endforeach; unset($usItem); ?>
      </ul>
      <?= us_rail_nav('project', 'work-rail', 'rail-nav--over') ?>
    </div>
  </div>
</section>
