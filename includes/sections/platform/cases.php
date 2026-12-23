<?php /* * Custom software page — "Featured Case Studies" (23 Dec, the custom
   software design): heading left and intro right, then three cards (picture,
   number and type, title, text, "View case study") and a button below.
   Tablets: two across, the last full width; phones: one column.

     $pf_cases = [
         'id'      => 'case-studies',          // optional (default 'case-studies')
         'eyebrow' => 'Featured case studies',
         'title'   => 'Software Built Around', // plain part of the heading
         'accent'  => 'Real Business Challenges.',  // orange part
         'intro'   => '…',
         'cards'   => [
             ['title' => '…', 'type' => 'Inspections · Mobile & Web', 'text' => '…',
              'image' => 'pages/….webp',       // a …-700.webp copy is used on phones
              'alt'   => '…',
              'url'   => '…'],                 // optional (default the portfolio)
             …
         ],
         'more'    => 'View All Case Studies',
         'theme'   => 'dark',                  // optional (default light)
     ];
   Styles: platform.css (.pf-cs). */
$pfS = ($pf_cases ?? []) + [
    'id'      => 'case-studies',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'cards'   => [],
    'more'    => '',
    'theme'   => 'light',
];
?>
<section class="hn-section <?= $pfS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-cs" id="<?= $e($pfS['id']) ?>" aria-labelledby="pf-cs-title">
    <div class="hn-shell">
        <div class="pf-cs-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfS['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-cs-title"><?= $e($pfS['title']) ?> <span class="hn-accent"><?= $e($pfS['accent']) ?></span></h2>
            </div>
            <?php if ($pfS['intro'] !== ''): ?>
            <p class="pf-cs-intro hn-reveal"><?= $e($pfS['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-cs-grid hn-reveal">
            <?php foreach ($pfS['cards'] as $pfI => $pfC):
                $pfFile  = dirname(__DIR__, 3) . '/assets/images/' . $pfC['image'];
                $pfSmall = preg_replace('/\.webp$/', '-700.webp', $pfC['image']);
                $pfSize  = is_file($pfFile) ? getimagesize($pfFile) : false; ?>
            <a class="pf-cs-card" href="<?= $e($pfC['url'] ?? page_url('portfolio')) ?>" aria-label="View the <?= $e($pfC['title']) ?> case study">
                <div class="pf-cs-media">
                    <?php if ($pfSize): ?>
                    <img src="<?= $e(img_src($pfC['image'])) ?>"
                        <?php if (is_file(dirname(__DIR__, 3) . '/assets/images/' . $pfSmall)): ?>
                        srcset="<?= $e(img_src($pfSmall)) ?> 700w, <?= $e(img_src($pfC['image'])) ?> <?= (int) $pfSize[0] ?>w"
                        sizes="(max-width: 767.98px) 92vw, (max-width: 991.98px) 50vw, 380px"
                        <?php endif; ?>
                        width="<?= (int) $pfSize[0] ?>" height="<?= (int) $pfSize[1] ?>" alt="<?= $e($pfC['alt']) ?>" loading="lazy" decoding="async" />
                    <?php endif; ?>
                </div>
                <div class="pf-cs-body">
                    <div class="pf-cs-meta">
                        <span class="pf-cs-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="pf-cs-type"><?= $e($pfC['type']) ?></span>
                    </div>
                    <h3><?= $e($pfC['title']) ?></h3>
                    <p><?= $e($pfC['text']) ?></p>
                    <div class="pf-cs-link">View case study <span aria-hidden="true">↗</span></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php if ($pfS['more'] !== ''): ?>
        <div class="pf-cs-more">
            <a class="hn-btn" href="<?= $e(page_url('portfolio')) ?>"><?= $e($pfS['more']) ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php unset($pfS, $pfI, $pfC, $pfFile, $pfSmall, $pfSize); ?>
