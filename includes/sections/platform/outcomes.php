<?php
/* ============================================================
   * Platform pages — outcome cards ("Business outcomes", Zoho)
   Three cards, each with a picture, a number, a title and a "before →
   after" line; a card lifts and its picture zooms a little on hover.
   Three across on desktop, two on tablets (the third below, half width),
   one on phones. Styles: assets/css/platform.css (.pf-outcomes).

   Set before including:
     $pf_outcomes = [
         'id'      => 'outcomes',            // optional, default 'outcomes'
         'eyebrow' => 'Business outcomes',
         'title'   => 'What Changes',        // plain part of the heading
         'accent'  => 'with Zoho.',          // orange part
         'intro'   => '',                    // optional
         'items'   => [ ['title' => '…', 'from' => 'Spreadsheets', 'to' => 'Unified CRM',
                         'image' => 'pages/…/x.webp' (optional), 'alt' => '…'], … ],
         'theme'   => 'dark',                // optional, 'dark' (default) or 'light'
     ];
   Pictures are 1200 × 900 (4:3), with a name-800.webp copy for phones.
   A card without 'image', or whose picture file is not there yet, shows
   no picture.
   ============================================================ */
$pfO = ($pf_outcomes ?? []) + [
    'id'      => 'outcomes',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfO['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> pf-outcomes" id="<?= $e($pfO['id']) ?>" aria-labelledby="pf-<?= $e($pfO['id']) ?>-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfO['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-<?= $e($pfO['id']) ?>-title"><?= $e($pfO['title']) ?> <span class="hn-accent"><?= $e($pfO['accent']) ?></span></h2>
            </div>
            <?php if ($pfO['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfO['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-outcome-grid">
            <?php foreach ($pfO['items'] as $pfI => $pfItem):
                // no picture until its file is there (no broken image)
                $pfImg = $pfItem['image'] ?? '';
                if ($pfImg !== '' && !is_file(dirname(__DIR__, 3) . '/assets/images/' . $pfImg)) {
                    $pfImg = '';
                }
                $pfSmall = $pfImg !== '' ? preg_replace('/\.webp$/', '-800.webp', $pfImg) : '';
                $pfHasSmall = $pfSmall !== '' && is_file(dirname(__DIR__, 3) . '/assets/images/' . $pfSmall);
            ?>
            <article class="pf-outcome hn-reveal<?= $pfI > 0 ? ' hn-delay-1' : '' ?>">
                <?php if ($pfImg !== ''): ?>
                <div class="pf-outcome-media">
                    <img src="<?= $e(img_src($pfImg)) ?>" alt="<?= $e($pfItem['alt'] ?? '') ?>"
                        <?php if ($pfHasSmall): ?>
                        srcset="<?= $e(img_src($pfSmall)) ?> 800w, <?= $e(img_src($pfImg)) ?> 1200w"
                        sizes="(max-width: 767.98px) 100vw, (max-width: 991.98px) 50vw, 380px"
                        <?php endif; ?>
                        width="1200" height="900" loading="lazy" decoding="async" />
                </div>
                <?php endif; ?>
                <span class="pf-outcome-num"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <h3><?= $e($pfItem['title']) ?></h3>
                <p class="pf-outcome-shift"><span><?= $e($pfItem['from']) ?></span><span class="pf-outcome-arrow" aria-label="to">→</span><span><?= $e($pfItem['to']) ?></span></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($pfO, $pfI, $pfItem, $pfImg, $pfSmall, $pfHasSmall); ?>
