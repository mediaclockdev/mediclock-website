<?php
/* * US page : process — a numbered timeline. Desktop: five steps across,
   joined by a dashed line through the numbers. Phones and tablets: the same
   steps down the page, the line running through the numbers on the left.
   The numbers come from the CSS (counter), so the list stays a plain <ol>. */
?>
<section class="section" id="process" aria-labelledby="h-process">
  <div class="wrap">
    <?= us_intro('h-process', $us['process_title']) ?>
    <ol class="process body">
      <?php foreach ($us['process'] as [$usTitle, $usText]): ?>
      <li><h3><?= $e($usTitle) ?></h3><p><?= $e($usText) ?></p></li>
      <?php endforeach; unset($usTitle, $usText); ?>
    </ol>
  </div>
</section>
