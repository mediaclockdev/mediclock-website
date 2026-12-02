<?php
/* * US page : what happens if… — three answer cards on the dark band
   (was three tabs, which hid two of the three answers behind a click).
   Each card: an icon, the "if" in orange, then our answer. */
?>
<section class="section section--dark" aria-labelledby="h-whatif">
  <div class="wrap">
    <?= us_intro('h-whatif', $us['whatif_title']) ?>
    <ul class="body whatif">
      <?php foreach ($us['whatif'] as $usItem): ?>
      <li>
        <span class="whatif-icon"><?= us_icon($usItem['icon']) ?></span>
        <p class="whatif-if"><?= $e($usItem['if']) ?></p>
        <h3><?= $e($usItem['title']) ?></h3>
        <p><?= $e($usItem['text']) ?></p>
      </li>
      <?php endforeach; unset($usItem); ?>
    </ul>
  </div>
</section>
