<?php
/* * US page : how we help — /home-new/'s "Our process" roadmap on a light band.
   Desktop: the heading, a line of text and "Book a free call" stay in view on
   the left while the four stages scroll by on the right, along an orange
   route that draws itself down to each stage's point as the page scrolls
   (assets/js/landing-us.js, "Stages roadmap"). The stage the route has
   reached is lit, the ones before it settle back. Tablets and phones: the
   heading on top, the route down the left of the stages.
   Without the script, or with reduced motion, every stage is shown in full. */
?>
<section class="section section--light" id="stages" aria-labelledby="h-stages">
    <div class="wrap road-grid">
        <div class="road-intro">
            <h2 id="h-stages"><?= $e($us['stages_title']) ?></h2>
            <p class="lead"><?= $e($us['stages_lead']) ?></p>
            <!-- <a class="btn" href="#book-a-call"><?= $e($us['hero_cta']) ?> <?= us_icon('arrow') ?></a> -->
        </div>
        <ol class="road" data-road>
            <?php foreach ($us['stages'] as $usI => [$usTitle, $usText, $usChecks, $usIcon]): ?>
            <li class="road-step">
                <span class="road-dot" aria-hidden="true"></span>
                <div class="road-head">
                    <span class="stage-icon" aria-hidden="true"><?= us_icon($usIcon) ?></span>
                    <div>
                        <p class="stage-step">Stage <?= sprintf('%02d', $usI + 1) ?></p>
                        <h3><?= $e($usTitle) ?></h3>
                    </div>
                </div>
                <p class="stage-text"><?= $e($usText) ?></p>
                <ul class="road-tags">
                    <?php foreach ($usChecks as $usCheck): ?>
                    <li><?= us_icon('check') ?><span><?= $e($usCheck) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </li>
            <?php endforeach; unset($usI, $usTitle, $usText, $usChecks, $usIcon, $usCheck); ?>
        </ol>
    </div>
</section>