<?php
/* * US page : process — "From first call to launch" as the designer's road.
   Desktop (992px and up): a winding road across the band; as the page
   scrolls it fills with orange, a rocket rides along its front edge, and
   each step's pin lights up as the rocket reaches it. The pins sit on the
   road's peaks and dips (data-at), their cards above or below in turn.
   Tablets, phones and without the script: the same steps as a list down a
   dashed line, each pin lighting as it scrolls up the screen.
   landing-us.js ("Process road") places the pins on the road, moves the
   rocket and lights the pins; with reduced motion everything shows lit. */
$usPath = 'M20,120 C80,20 160,20 200,60 S300,220 400,200 S520,30 600,40 S720,220 800,200 S930,60 980,120';
/* where the five pins sit along the road (0 = its start, 1 = its end):
   on its peaks and dips, so the cards take turns above and below and never
   meet. Any other number of steps is spread evenly instead. */
$usStops = [0.124, 0.371, 0.6, 0.813, 0.971];
$usSteps = count($us['process']);
if (count($usStops) !== $usSteps) {
    $usStops = array_map(fn($i) => round(($i + 0.5) / $usSteps, 3), range(0, $usSteps - 1));
}
?>
<section class="section section--dark" id="process" aria-labelledby="h-process">
    <div class="wrap">
        <?= us_intro('h-process', $us['process_title']) ?>
        <div class="journey body" data-journey>
            <div class="journey-box">
                <svg class="journey-road" viewBox="0 0 1000 240" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="journey-grad" x1="0" x2="1">
                            <stop offset="0" stop-color="#ff9a6e" />
                            <stop offset=".5" stop-color="#f15a26" />
                            <stop offset="1" stop-color="#c7410f" />
                        </linearGradient>
                    </defs>
                    <path class="journey-base" d="<?= $usPath ?>" />
                    <path class="journey-fill" pathLength="100" d="<?= $usPath ?>" />
                    <path class="journey-mid" d="<?= $usPath ?>" />
                </svg>
                <span class="journey-car" aria-hidden="true"><?= us_icon('rocket') ?></span>
                <ol class="journey-steps">
                    <?php foreach ($us['process'] as $usI => [$usTitle, $usText, $usIcon]): ?>
                    <li class="journey-step" data-at="<?= $usStops[$usI] ?>">
                        <span class="journey-pin" aria-hidden="true"><?= us_icon($usIcon) ?><b><?= $usI + 1 ?></b></span>
                        <div class="journey-card">
                            <h3><?= $e($usTitle) ?></h3>
                            <p><?= $e($usText) ?></p>
                        </div>
                    </li>
                    <?php endforeach; unset($usI, $usTitle, $usText, $usIcon); ?>
                </ol>
            </div>
        </div>
    </div>
</section>
<?php unset($usPath, $usStops, $usSteps); ?>
