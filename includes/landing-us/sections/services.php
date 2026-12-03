<?php
/* * US page : services — six tick-box cards and the dark bar under them.
   Each card is a real checkbox inside its label, so a click or tap
   anywhere on it, Space on the keyboard and screen readers all work.
   The card's number and its "Select / Selected" row are drawn for the eye
   only (aria-hidden); the box is named by the service and its line.
   landing-us.js copies what is ticked into the form's hidden "interest"
   field and its "You selected" line, and fills the bar: the count beside
   its title, the line under it and a chip for each pick (the texts come
   from the bar's data-* attributes). */
?>
<section class="section section--light" id="services" aria-labelledby="h-services">
    <div class="wrap">
        <?= us_intro('h-services', $us['services_title']) ?>
        <fieldset class="body">
            <legend class="sr">Services you need</legend>
            <div class="services">
                <?php foreach ($us['services'] as $usI => [$usName, $usText, $usIcon]): ?>
                <label class="service">
                    <input type="checkbox" value="<?= $e($usName) ?>">
                    <span class="service-top" aria-hidden="true">
                        <span class="service-icon"><?= us_icon($usIcon) ?></span>
                        <span class="service-num"><?= sprintf('%02d', $usI + 1) ?></span>
                    </span>
                    <span class="service-name"><?= $e($usName) ?></span>
                    <span class="service-text"><?= $e($usText) ?></span>
                    <span class="service-pick" aria-hidden="true">
                        <span class="pick-off">Select</span><span class="pick-on">Selected</span>
                        <span class="tick"><?= us_icon('check') ?></span>
                    </span>
                </label>
                <?php endforeach; unset($usI, $usName, $usText, $usIcon); ?>
            </div>
        </fieldset>
        <div class="brief" data-count="<?= $e($us['brief_count']) ?>"
            data-empty-text="<?= $e($us['brief_empty_text']) ?>" data-text="<?= $e($us['brief_text']) ?>">
            <div class="brief-copy" aria-live="polite">
                <p class="brief-title">
                    <strong><?= $e($us['brief_title']) ?></strong>
                    <span class="brief-count" id="brief-count" hidden></span>
                </p>
                <p class="brief-text" id="brief-text"><?= $e($us['brief_empty_text']) ?></p>
                <ul class="brief-picks" id="brief-picks" hidden></ul>
            </div>
            <a class="btn btn--pill" href="#book-a-call"><?= $e($us['brief_cta']) ?> <?= us_icon('arrow') ?></a>
        </div>
    </div>
</section>
