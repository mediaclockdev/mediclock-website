<?php
/* * US page : client logos — a dark band with the logos sliding past.
   The list is printed twice so the loop is seamless; the copy is hidden from
   screen readers. The pause button stops it (landing-us.js), and with
   reduced motion the logos simply wrap onto rows instead. */
?>
<section class="clients" id="clients" aria-labelledby="h-clients">
  <div class="wrap">
    <div class="clients-head">
      <h2 id="h-clients"><?= $e($us['clients_title']) ?></h2>
      <button class="pause" id="clients-pause" type="button" aria-label="Pause client logos"><svg class="stop" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 2h4v12H3zM9 2h4v12H9z"/></svg><svg class="play" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 2l10 6-10 6z"/></svg></button>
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
