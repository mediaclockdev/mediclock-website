<?php
/* * US page : common problems — the designer's "problem → fix" rows.
   Each row: the problem on a dark card, an arrow joining it to our fix on
   a warm light card, so the eye reads straight from one to the other.
   Desktop and tablets: side by side; phones: one above the other, with
   the arrow pointing down. As a row comes on screen the problem slides in,
   the dashed line draws itself, the arrow pops and the fix slides in
   (landing-us.js adds .reveal / .is-in; without it, or with reduced
   motion, everything is simply there). */
?>
<section class="section section--dark problems-sec" aria-labelledby="h-problems">
  <div class="wrap">
    <?= us_intro('h-problems', $us['problems_title']) ?>
    <ul class="problems body">
      <?php foreach ($us['problems'] as [$usTitle, $usText, $usFix, $usIcon, $usFixIcon]): ?>
      <li class="problem-row">
        <div class="problem-card">
          <span class="problem-icon" aria-hidden="true"><?= us_icon($usIcon) ?></span>
          <div>
            <h3><?= $e($usTitle) ?></h3>
            <p><?= $e($usText) ?></p>
          </div>
        </div>
        <span class="problem-link" aria-hidden="true"><span class="problem-dot"><?= us_icon('arrow') ?></span></span>
        <div class="problem-card problem-card--fix">
          <span class="problem-icon" aria-hidden="true"><?= us_icon($usFixIcon) ?></span>
          <div>
            <p class="fix-label"><?= us_icon('check') ?><?= $e($us['problems_fix_label']) ?></p>
            <p><?= $e($usFix) ?></p>
          </div>
        </div>
      </li>
      <?php endforeach; unset($usTitle, $usText, $usFix, $usIcon, $usFixIcon); ?>
    </ul>
  </div>
</section>
