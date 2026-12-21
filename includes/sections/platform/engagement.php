<?php
/* ============================================================
   * Platform pages — engagement models as rows (custom software page)
   One row per model: the picture on the left; on the right its number and
   label, a heading, a short text and ticked-off points. Thin lines divide
   the rows, with one button under the last. No script. Styles:
   assets/css/platform.css (.pf-eng).

   Set before including:
     $pf_engagement = [
         'id'      => 'engagement',       // optional, default 'engagement'
         'eyebrow' => 'Engagement models',
         'title'   => 'Choose the Way',      // plain part of the heading
         'accent'  => 'We Build Together.',  // orange part
         'intro'   => '…',
         'items'   => [ ['label' => '…', 'heading' => '…', 'text' => '…',
                         'points' => ['…', …], 'image' => 'pages/…/x.webp',
                         'alt' => '…', 'position' => '…' (optional)], … ],
         'cta'     => 'Discuss Your Project',  // optional button …
         'cta_href'=> '#contact',              // … and where it goes
         'theme'   => 'light',               // optional, 'light' (default) or 'dark'
     ];
   An optional name-800.webp beside a picture is used on small screens.
   ============================================================ */
$pfE = ($pf_engagement ?? []) + [
    'id'       => 'engagement',
    'eyebrow'  => '',
    'title'    => '',
    'accent'   => '',
    'intro'    => '',
    'items'    => [],
    'cta'      => '',
    'cta_href' => '#contact',
    'theme'    => 'light',
];
?>
<section class="hn-section <?= $pfE['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-eng" id="<?= $e($pfE['id']) ?>" aria-labelledby="pf-<?= $e($pfE['id']) ?>-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfE['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-<?= $e($pfE['id']) ?>-title"><?= $e($pfE['title']) ?> <span class="hn-accent"><?= $e($pfE['accent']) ?></span></h2>
            </div>
            <?php if ($pfE['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfE['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-eng-list">
            <?php foreach ($pfE['items'] as $pfI => $pfItem):
                $pfRoot  = dirname(__DIR__, 3) . '/assets/images/';
                $pfSmall = preg_replace('/\.webp$/', '-800.webp', $pfItem['image']);
                $pfSize  = @getimagesize($pfRoot . $pfItem['image']) ?: [1200, 1200];
            ?>
            <article class="pf-eng-row hn-reveal">
                <div class="pf-eng-media">
                    <img src="<?= $e(img_src($pfItem['image'])) ?>" alt="<?= $e($pfItem['alt'] ?? '') ?>"
                        <?php if (is_file($pfRoot . $pfSmall)): ?>
                        srcset="<?= $e(img_src($pfSmall)) ?> 800w, <?= $e(img_src($pfItem['image'])) ?> <?= (int) $pfSize[0] ?>w"
                        sizes="(max-width: 767.98px) calc(100vw - 28px), 520px"
                        <?php endif; ?>
                        width="<?= (int) $pfSize[0] ?>" height="<?= (int) $pfSize[1] ?>" loading="lazy" decoding="async"<?= !empty($pfItem['position']) ? ' style="object-position:' . $e($pfItem['position']) . '"' : '' ?> />
                </div>
                <div class="pf-eng-copy">
                    <p class="pf-eng-meta"><span class="pf-eng-no"><?= sprintf('%02d', $pfI + 1) ?>.</span> <?= $e($pfItem['label']) ?></p>
                    <h3><?= $e($pfItem['heading']) ?></h3>
                    <p class="pf-eng-text"><?= $e($pfItem['text']) ?></p>
                    <ul class="pf-eng-points">
                        <?php foreach ($pfItem['points'] ?? [] as $pfPoint): ?><li><?= $e($pfPoint) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php if ($pfE['cta'] !== ''): ?>
        <div class="pf-eng-action hn-reveal">
            <a class="hn-btn" href="<?= $e($pfE['cta_href']) ?>"><?= $e($pfE['cta']) ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php unset($pfE, $pfI, $pfItem, $pfRoot, $pfSmall, $pfSize, $pfPoint); ?>
