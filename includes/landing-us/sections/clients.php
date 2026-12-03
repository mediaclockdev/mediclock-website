<?php
/* * US page : client logos — a dark band with the logos sliding past.
   The list is printed twice so the loop is seamless; the copy is hidden from
   screen readers. It holds still under the mouse, and with reduced motion
   the logos simply wrap onto rows instead. (The pause button was removed.) */
?>
<section class="clients" id="clients" aria-label="Our clients">
  <div class="wrap">
    <div class="clients-head">
      <?php /* heading removed: <h2 id="h-clients">clients_title</h2> */ ?>
    </div>
    <div class="clients-view">
      <div class="clients-track">
        <?php foreach ([false, true] as $usCopy): ?>
        <ul<?= $usCopy ? ' aria-hidden="true"' : '' ?>>
          <?php foreach ($us['clients'] as [$usFile, $usW, $usH, $usName]): ?>
          <li><img src="<?= $e(img_src('landing-us/clients/' . $usFile)) ?>" alt="<?= $usCopy ? '' : $e($usName) ?>" width="<?= (int) $usW ?>" height="<?= (int) $usH ?>" decoding="async"></li>
          <?php endforeach; ?>
        </ul>
        <?php endforeach; unset($usCopy, $usFile, $usW, $usH, $usName); ?>
      </div>
    </div>
  </div>
</section>
