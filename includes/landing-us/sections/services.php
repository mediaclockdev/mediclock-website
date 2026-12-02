<?php
/* * US page : services — tick-box cards. landing-us.js copies what is
   ticked into the form's hidden "interest" field and the "You selected" line,
   and updates the bar below (its texts come from the data-* attributes). */
?>
<section class="section section--tint" id="services" aria-labelledby="h-services">
  <div class="wrap">
    <?= us_intro('h-services', $us['services_title']) ?>
    <fieldset class="body">
      <legend class="sr">Services you need</legend>
      <div class="services">
        <?php foreach ($us['services'] as $usI => [$usName, $usText]): ?>
        <label class="service">
          <input type="checkbox" value="<?= $e($usName) ?>">
          <span class="service-top"><span><?= sprintf('%02d', $usI + 1) ?></span><span class="tick"><?= us_icon('check') ?></span></span>
          <span class="service-name"><?= $e($usName) ?></span>
          <span class="service-text"><?= $e($usText) ?></span>
        </label>
        <?php endforeach; unset($usI, $usName, $usText); ?>
      </div>
    </fieldset>
    <div class="brief"
         data-empty-count="<?= $e($us['brief_empty_count']) ?>" data-empty-text="<?= $e($us['brief_empty_text']) ?>"
         data-count="<?= $e($us['brief_count']) ?>" data-text="<?= $e($us['brief_text']) ?>">
      <p aria-live="polite"><strong id="brief-count"><?= $e($us['brief_empty_count']) ?></strong><span id="brief-text"><?= $e($us['brief_empty_text']) ?></span></p>
      <a class="btn btn--pill" href="#book-a-call"><?= $e($us['brief_cta']) ?> <?= us_icon('arrow') ?></a>
    </div>
  </div>
</section>
