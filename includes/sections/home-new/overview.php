<?php
/* * Overview — heading, intro and numbered points on the left, a framed
   picture on the right (first used on the Zoho page)

   Built from the new design's existing pieces: the eyebrow (.hn-eyebrow),
   the section heading size (--hn-h2), the about band's intro text, the
   process steps' orange numbers and the pillars' thin dividers. Styles are
   in home-new.css under "Overview".

     $hn_overview = [
         'id'      => 'overview',
         'eyebrow' => 'Overview',
         'title'   => 'Zoho Configured Around',   // plain part of the heading
         'accent'  => 'How Your Business Runs.',  // orange part
         'text'    => '…',
         'points'  => ['…', '…', '…'],              // or [['Title', 'Text'], …]:
                                                    // a short bold title above each
         'image'   => 'pages/…/overview.webp',     // 1200 × 900
         'image_sm'=> 'pages/…/overview-800.webp', // 800 × 600 (optional)
         'alt'     => '…',
         'theme'   => 'light',                      // or 'dark'
     ];
*/
$hnO = ($hn_overview ?? []) + ['id' => 'overview', 'eyebrow' => 'Overview', 'points' => [], 'theme' => 'light'];
?>
<section class="hn-section <?= $hnO['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> hn-overview" id="<?= $e($hnO['id']) ?>" aria-labelledby="hn-overview-title">
    <div class="hn-shell hn-overview-grid">
        <div class="hn-overview-copy hn-reveal">
            <span class="hn-eyebrow"><?= $e($hnO['eyebrow']) ?></span>
            <h2 id="hn-overview-title"><?= $e($hnO['title']) ?> <span class="hn-accent"><?= $e($hnO['accent']) ?></span></h2>
            <p><?= $e($hnO['text']) ?></p>
            <ol class="hn-overview-points">
                <?php foreach ($hnO['points'] as $hnI => $hnPoint): ?>
                <?php /* <li><b><?= sprintf('%02d', $hnI + 1) ?></b><span><?= $e($hnPoint) ?></span></li> */ ?>
                <?php if (is_array($hnPoint)): // [title, text] (Salesforce page) ?>
                <li><b><?= sprintf('%02d', $hnI + 1) ?></b><span><strong><?= $e($hnPoint[0]) ?></strong><?= $e($hnPoint[1]) ?></span></li>
                <?php else: ?>
                <li><b><?= sprintf('%02d', $hnI + 1) ?></b><span><?= $e($hnPoint) ?></span></li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </div>
        <?php /* <figure class="hn-overview-media hn-reveal hn-delay-1">
            <img src="<?= $e(img_src($hnO['image'])) ?>"
                <?php if (!empty($hnO['image_sm'])): ?>srcset="<?= $e(img_src($hnO['image_sm'])) ?> 800w, <?= $e(img_src($hnO['image'])) ?> 1200w"
                sizes="(max-width: 991.98px) calc(100vw - 28px), 560px"<?php endif; ?>
                alt="<?= $e($hnO['alt']) ?>" width="1200" height="900" loading="lazy" decoding="async">
        </figure> */ ?>
        <?php /* 17 Dec: optional 'size' => [w, h], 'size_sm' => w for a picture
                 that is not 1200 × 900 / 800 wide (the Salesforce portrait photo) */
        $hnSize = $hnO['size'] ?? [1200, 900];
        $hnSmW  = $hnO['size_sm'] ?? 800; ?>
        <figure class="hn-overview-media hn-reveal hn-delay-1">
            <img src="<?= $e(img_src($hnO['image'])) ?>"
                <?php if (!empty($hnO['image_sm'])): ?>srcset="<?= $e(img_src($hnO['image_sm'])) ?> <?= (int) $hnSmW ?>w, <?= $e(img_src($hnO['image'])) ?> <?= (int) $hnSize[0] ?>w"
                sizes="(max-width: 991.98px) calc(100vw - 28px), 560px"<?php endif; ?>
                alt="<?= $e($hnO['alt']) ?>" width="<?= (int) $hnSize[0] ?>" height="<?= (int) $hnSize[1] ?>" loading="lazy" decoding="async">
        </figure>
    </div>
</section>
<?php unset($hnO, $hnI, $hnPoint, $hnSize, $hnSmW); ?>
