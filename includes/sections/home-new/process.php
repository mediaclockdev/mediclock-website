<?php
/* * Homepage (new) — "Our process": sticky intro + scroll-drawn orange roadmap (assets/js/home-new.js)
   Shared: any page in the new design can include it. Set $hn_process before
   including to change the copy and steps; leave it unset for the homepage's.

     $hn_process = [
         'eyebrow' => 'How we deliver',
         'title'   => 'From CRM Strategy to',   // plain part of the heading
         'accent'  => 'Ongoing Support.',       // orange part
         'intro'   => '…',
         'steps'   => [ ['Title', 'Text', 'Tag (optional)'], … ],
     ];
*/
$hnP = ($hn_process ?? []) + [
    'eyebrow' => 'Our process',
    'title'   => 'The Road from',
    'accent'  => 'Idea to Impact.',
    'intro'   => 'Follow the orange route. Each milestone becomes clear as the journey reaches it, then settles back as the next stage takes focus.',
    'steps'   => $hn['process'] ?? [],
];
// one point per step, spread down the route (9% … 89%, as for the homepage's five)
$hnGap = count($hnP['steps']) > 1 ? 80 / (count($hnP['steps']) - 1) : 0;
?>
<section class="hn-section hn-dark hn-process" id="process" aria-labelledby="hn-process-title">
    <div class="hn-shell hn-process-grid">
        <div class="hn-process-sticky hn-reveal">
            <span class="hn-eyebrow"><?= $e($hnP['eyebrow']) ?></span>
            <!-- <h2 id="hn-process-title">The road from <span class="hn-accent">idea to impact.</span></h2> -->
            <!-- <h2 id="hn-process-title">The Road from <span class="hn-accent">Idea to Impact.</span></h2> -->
            <h2 id="hn-process-title"><?= $e($hnP['title']) ?> <span class="hn-accent"><?= $e($hnP['accent']) ?></span></h2>
            <p><?= $e($hnP['intro']) ?></p>
        </div>
        <div class="hn-roadmap">
            <svg class="hn-road-svg" viewBox="0 0 66 1000" preserveAspectRatio="none" aria-hidden="true">
                <path class="hn-road-base" d="M24 0 L24 1000"></path>
                <path class="hn-road-glow" d="M24 0 L24 1000"></path>
            </svg>
            <?php foreach ($hnP['steps'] as $hnI => $hnStep): ?>
            <i class="hn-road-point" style="top:<?= round(9 + $hnI * $hnGap, 2) ?>%" aria-hidden="true"></i>
            <?php endforeach; ?>
            <ol class="hn-steps">
                <?php foreach ($hnP['steps'] as $hnI => $hnStep): [$hnTitle, $hnText] = $hnStep; $hnTag = $hnStep[2] ?? ''; ?>
                <li class="hn-step">
                    <b><?= str_pad((string) ($hnI + 1), 2, '0', STR_PAD_LEFT) ?></b>
                    <div>
                        <h3><?= $e($hnTitle) ?></h3>
                        <p><?= $e($hnText) ?></p>
                        <?php if ($hnTag !== ''): ?>
                        <span class="hn-step-tag"><?= $e($hnTag) ?></span>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
<?php unset($hnP, $hnGap, $hnI, $hnStep, $hnTitle, $hnText, $hnTag); ?>
