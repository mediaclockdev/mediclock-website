<?php
/* * US page : what happens if… — three answer cards on the dark band
   (was three tabs, which hid two of the three answers behind a click).
   Each card: an icon, the "if" in orange, then our answer. */
?>
<section class="section section--dark" aria-labelledby="h-whatif">
  <div class="wrap">
    <?= us_intro('h-whatif', $us['whatif_title']) ?>
    <!-- .swipe-box: see problems.php -->
    <div class="body swipe-box">
    <ul class="whatif swipe" id="whatif-row">
      <?php foreach ($us['whatif'] as $usItem): ?>
      <li>
        <span class="whatif-icon"><?= us_icon($usItem['icon']) ?></span>
        <p class="whatif-if"><?= $e($usItem['if']) ?></p>
        <h3><?= $e($usItem['title']) ?></h3>
        <p><?= $e($usItem['text']) ?></p>
      </li>
      <?php endforeach; unset($usItem); ?>
    </ul>
    <?= us_rail_nav('answer', 'whatif-row', 'rail-nav--over') ?>
    </div>
  </div>
</section>
