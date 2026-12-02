<?php
/* * US page : common problems — a centred heading, then three white cards.
   Each card: an icon, the problem, and at the foot "How we help" with our
   fix. The fixes line up across the row because they sit at each card's
   bottom. */
?>
<section class="section problems-sec" aria-labelledby="h-problems">
  <div class="wrap">
    <?= us_intro('h-problems', $us['problems_title']) ?>
    <!-- .swipe-box: on phones and tablets the cards slide, with the same
         round arrows as the project and review sliders (hidden on desktop,
         where the cards sit in a grid) -->
    <div class="swipe-box">
    <ul class="problems swipe" id="problems-row">
      <?php foreach ($us['problems'] as [$usTitle, $usText, $usFix, $usIcon]): ?>
      <li>
        <span class="problem-icon"><?= us_icon($usIcon) ?></span>
        <h3><?= $e($usTitle) ?></h3>
        <p><?= $e($usText) ?></p>
        <div class="fix">
          <p class="fix-label"><?= us_icon('check') ?><?= $e($us['problems_fix_label']) ?></p>
          <p><?= $e($usFix) ?></p>
        </div>
      </li>
      <?php endforeach; unset($usTitle, $usText, $usFix, $usIcon); ?>
    </ul>
    <?= us_rail_nav('problem', 'problems-row', 'rail-nav--over') ?>
    </div>
  </div>
</section>
