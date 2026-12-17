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
                      // or ['UI', 'Frontend', '…', ['React', 'Next.js', …]]:
                      // the tools as small tags under the text (custom software)
         'theme'   => 'dark',                 // or 'light'
         'sticky'  => true,                   // optional (custom software page):
                                              // on desktop the card keeps its own
                                              // height and stays in view while the
                                              // rows scroll past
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
        <?php /* <div class="hn-eco-grid"> */ ?>
        <div class="hn-eco-grid<?= !empty($hnE['sticky']) ? ' hn-eco-grid--sticky' : '' ?>">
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
                <?php /* foreach ($hnE['apps'] as $hnI => [$hnCode, $hnName, $hnText]): */ ?>
                <?php foreach ($hnE['apps'] as $hnI => $hnApp): [$hnCode, $hnName, $hnText] = $hnApp; ?>
                <li class="hn-eco-app<?= !empty($hnApp[3]) ? ' hn-eco-app--tags' : '' ?> hn-reveal<?= $hnI ? ' hn-delay-1' : '' ?>">
                    <span class="hn-eco-code" aria-hidden="true"><?= $e($hnCode) ?></span>
                    <h3><?= $e($hnName) ?></h3>
                    <p><?= $e($hnText) ?></p>
                    <?php if (!empty($hnApp[3])): ?>
                    <ul class="hn-eco-tags" aria-label="<?= $e($hnName) ?> tools">
                        <?php foreach ($hnApp[3] as $hnTool): ?><li><?= $e($hnTool) ?></li><?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?php unset($hnE, $hnSuite, $hnI, $hnCode, $hnName, $hnText, $hnApp, $hnTool); ?>
