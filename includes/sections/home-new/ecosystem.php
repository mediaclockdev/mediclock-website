<?php
/* * Ecosystem — a featured suite card on the left, the apps as rows on the
   right (first used on the Zoho page: the design's "Zoho ecosystem")

   Built from the new design's existing pieces: the section heading row
   (.hn-section-head), the step tags' orange outline for the app codes,
   the dark band's thin lines and body colour. Styles are in home-new.css
   under "Ecosystem".

     $hn_ecosystem = [
         'id'      => 'ecosystem',
         'eyebrow' => 'Zoho ecosystem',
         'title'   => 'Zoho Apps',            // plain part of the heading
         'accent'  => 'We Work With.',        // orange part
         'intro'   => '…',
         'suite'   => ['pill' => 'Unified suite', 'title' => 'Zoho One', 'text' => '…',
                       'more' => '40+', 'more_label' => 'more apps'],
         'apps'    => [ ['CRM', 'Zoho CRM', 'What it does…'], … ],
         'theme'   => 'dark',                 // or 'light'
     ];
   The suite card's foot shows each app's code as a small tile, then the
   'more' tile, so the card needs no picture. */
$hnE = ($hn_ecosystem ?? []) + ['id' => 'ecosystem', 'apps' => [], 'theme' => 'dark'];
$hnSuite = $hnE['suite'];
?>
<section class="hn-section <?= $hnE['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> hn-ecosystem" id="<?= $e($hnE['id']) ?>" aria-labelledby="hn-ecosystem-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($hnE['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="hn-ecosystem-title"><?= $e($hnE['title']) ?> <span class="hn-accent"><?= $e($hnE['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($hnE['intro']) ?></p>
        </div>
        <div class="hn-eco-grid">
            <article class="hn-eco-suite hn-reveal">
                <span class="hn-eco-pill"><?= $e($hnSuite['pill']) ?></span>
                <h3><?= $e($hnSuite['title']) ?></h3>
                <p><?= $e($hnSuite['text']) ?></p>
                <ul class="hn-eco-tiles" aria-label="<?= $e($hnSuite['title']) ?> includes">
                    <?php foreach ($hnE['apps'] as [$hnCode, $hnName]): ?>
                    <li><abbr class="hn-eco-code" title="<?= $e($hnName) ?>"><?= $e($hnCode) ?></abbr></li>
                    <?php endforeach; ?>
                    <?php if (!empty($hnSuite['more'])): ?>
                    <li class="hn-eco-more"><strong><?= $e($hnSuite['more']) ?></strong> <span><?= $e($hnSuite['more_label'] ?? '') ?></span></li>
                    <?php endif; ?>
                </ul>
            </article>
            <ul class="hn-eco-apps">
                <?php foreach ($hnE['apps'] as $hnI => [$hnCode, $hnName, $hnText]): ?>
                <li class="hn-eco-app hn-reveal<?= $hnI ? ' hn-delay-1' : '' ?>">
                    <span class="hn-eco-code" aria-hidden="true"><?= $e($hnCode) ?></span>
                    <h3><?= $e($hnName) ?></h3>
                    <p><?= $e($hnText) ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?php unset($hnE, $hnSuite, $hnI, $hnCode, $hnName, $hnText); ?>
