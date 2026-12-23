<?php /* * Custom software page — "Selected Work" (23 Dec, the custom software
   design): heading left and intro right, then three project cards in a ruled
   grid with an orange line on top, and a button to the portfolio. Each card:
   number and type, picture, name, a short text and the result.
   Tablets: two cards and the last one full width; phones: one column.

     $pf_selected = [
         'id'      => 'selected-work',              // optional
         'eyebrow' => 'Selected work',
         'title'   => 'Custom Software',            // plain part of the heading
         'accent'  => 'Delivered at Scale.',        // orange part
         'intro'   => '…',
         'items'   => [ [
             'title' => '…', 'type' => 'Logistics · Web app', 'text' => '…',
             'result' => '…',
             'image' => 'pages/….webp',             // about 1200px wide; no file yet =
                                                    // an empty grey box. A 900px copy named
                                                    // …-900.webp is used on phones if there
             'alt' => '…',
         ], … ],
         'more' => 'Visit Portfolio', 'more_href' => page_url('portfolio'),
         'theme' => 'dark',                         // optional (default light)
     ];
   Styles: platform.css (.pf-sel). */
$pfS = ($pf_selected ?? []) + [
    'id'        => 'selected-work',
    'eyebrow'   => '',
    'title'     => '',
    'accent'    => '',
    'intro'     => '',
    'items'     => [],
    'more'      => '',
    'more_href' => page_url('portfolio'),
    'theme'     => 'light',
];
?>
<section class="hn-section <?= $pfS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-sel" id="<?= $e($pfS['id']) ?>" aria-labelledby="pf-sel-title">
    <div class="hn-shell">
        <div class="pf-sel-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-sel-title"><?= $e($pfS['title']) ?> <span class="hn-accent"><?= $e($pfS['accent']) ?></span></h2>
            </div>
            <?php if ($pfS['intro'] !== ''): ?>
            <p class="pf-sel-intro hn-reveal"><?= $e($pfS['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-sel-grid hn-reveal">
            <?php foreach ($pfS['items'] as $pfI => $pfP): ?>
            <article class="pf-sel-card">
                <div class="pf-sel-meta">
                    <span class="pf-sel-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="pf-sel-type"><?= $e($pfP['type']) ?></span>
                </div>
                <?php /* no file yet: the empty grey box keeps the card's shape */
                $pfFile  = dirname(__DIR__, 3) . '/assets/images/' . $pfP['image'];
                $pfSmall = preg_replace('/\.webp$/', '-900.webp', $pfP['image']);
                $pfSize  = is_file($pfFile) ? getimagesize($pfFile) : false; ?>
                <div class="pf-sel-media">
                    <?php if ($pfSize): ?>
                    <img src="<?= $e(img_src($pfP['image'])) ?>"
                        <?php if (is_file(dirname(__DIR__, 3) . '/assets/images/' . $pfSmall)): ?>
                        srcset="<?= $e(img_src($pfSmall)) ?> 900w, <?= $e(img_src($pfP['image'])) ?> <?= (int) $pfSize[0] ?>w"
                        sizes="(max-width: 767.98px) 90vw, (max-width: 991.98px) 50vw, 350px"
                        <?php endif; ?>
                        width="<?= (int) $pfSize[0] ?>" height="<?= (int) $pfSize[1] ?>" alt="<?= $e($pfP['alt']) ?>" loading="lazy" decoding="async" />
                    <?php endif; ?>
                </div>
                <h3><?= $e($pfP['title']) ?></h3>
                <p><?= $e($pfP['text']) ?></p>
                <div class="pf-sel-result"><?= $e($pfP['result']) ?> <span aria-hidden="true">→</span></div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php if ($pfS['more'] !== ''): ?>
        <div class="pf-sel-more"><a class="hn-btn" href="<?= $e($pfS['more_href']) ?>"><?= $e($pfS['more']) ?></a></div>
        <?php endif; ?>
    </div>
</section>
<?php unset($pfS, $pfI, $pfP, $pfFile, $pfSmall, $pfSize); ?>
