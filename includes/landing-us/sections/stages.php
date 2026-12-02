<?php
/* * US page : how we help — the four stages side by side in one white panel
   (four columns on desktop, two on tablets, one under another on phones).
   Each stage: an icon, "Stage 1", its name, one line and three ticks.
   Everything is visible at once — no accordions to open. */
?>
<section class="section section--tint" aria-labelledby="h-stages">
  <div class="wrap">
    <?= us_intro('h-stages', $us['stages_title']) ?>
    <ol class="body stages">
      <?php foreach ($us['stages'] as $usI => [$usTitle, $usText, $usChecks, $usIcon]): ?>
      <li>
        <span class="stage-icon"><?= us_icon($usIcon) ?></span>
        <p class="stage-step">Stage <?= $usI + 1 ?></p>
        <h3><?= $e($usTitle) ?></h3>
        <p class="stage-text"><?= $e($usText) ?></p>
        <?= us_checks($usChecks) ?>
      </li>
      <?php endforeach; unset($usI, $usTitle, $usText, $usChecks, $usIcon); ?>
    </ol>
  </div>
</section>
