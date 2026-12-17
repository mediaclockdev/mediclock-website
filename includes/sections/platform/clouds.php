<?php
/* ============================================================
   * Platform pages — picture panels ("Salesforce clouds")
   A row of tall picture panels; the open one is wide and shows its text,
   the others are narrow with their title turned on its side. Hovering
   (desktop), clicking or tapping a panel opens it. On tablets and phones
   the panels stack and the open one is taller. Script: assets/js/platform.js,
   styles: assets/css/platform.css (.pf-clouds).

   Set before including:
     $pf_clouds = [
         'id'      => 'clouds',              // optional, default 'clouds'
         'eyebrow' => 'Salesforce clouds',
         'title'   => 'Clouds Designed Around',  // plain part of the heading
         'accent'  => 'How You Operate.',        // orange part
         'intro'   => '…',
         'items'   => [ ['title' => '…', 'text' => '…', 'image' => 'pages/…/x.webp',
                         'alt' => '…', 'position' => '…' (optional),
                         'points' => ['…', …] (optional: ticks under the text,
                         custom software page)], … ],
         'theme'   => 'dark',                // optional, 'dark' (default) or 'light'
     ];
   Pictures are square (1200 × 1200, with a name-800.webp copy for phones):
   the panels are tall and narrow, then wide, so a square crops well in both.
   ============================================================ */
$pfC = ($pf_clouds ?? []) + [
    'id'      => 'clouds',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfC['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> pf-clouds" id="<?= $e($pfC['id']) ?>" aria-labelledby="pf-<?= $e($pfC['id']) ?>-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfC['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-<?= $e($pfC['id']) ?>-title"><?= $e($pfC['title']) ?> <span class="hn-accent"><?= $e($pfC['accent']) ?></span></h2>
            </div>
            <?php if ($pfC['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfC['intro']) ?></p>
            <?php endif; ?>
        </div>
        <?php /* <div class="pf-cloud-panels hn-reveal" data-pf-clouds> */ ?>
        <!-- --pf-n: how many panels, so the CSS knows how wide the open one ends up -->
        <div class="pf-cloud-panels hn-reveal" data-pf-clouds style="--pf-n:<?= count($pfC['items']) ?>">
            <?php foreach ($pfC['items'] as $pfI => $pfItem):
                $pfSmall = preg_replace('/\.webp$/', '-800.webp', $pfItem['image']);
                $pfHasSmall = is_file(dirname(__DIR__, 3) . '/assets/images/' . $pfSmall);
                $pfTextId = 'pf-' . $pfC['id'] . '-text-' . $pfI;
            ?>
            <?php /* <article class="pf-cloud<?= $pfI === 0 ? ' is-active' : '' ?>"> */ ?>
            <article class="pf-cloud<?= !empty($pfItem['points']) ? ' pf-cloud--points' : '' ?><?= $pfI === 0 ? ' is-active' : '' ?>">
                <img src="<?= $e(img_src($pfItem['image'])) ?>" alt="<?= $e($pfItem['alt'] ?? '') ?>"
                    <?php if ($pfHasSmall): ?>
                    srcset="<?= $e(img_src($pfSmall)) ?> 800w, <?= $e(img_src($pfItem['image'])) ?> 1200w"
                    sizes="(max-width: 991.98px) 100vw, 55vw"
                    <?php endif; ?>
                    width="1200" height="1200" loading="lazy" decoding="async"<?= !empty($pfItem['position']) ? ' style="object-position:' . $e($pfItem['position']) . '"' : '' ?> />
                <span class="pf-cloud-num" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <!-- the sideways title a closed panel shows on desktop (a copy, so
                     the real title below can fade instead of jumping round) -->
                <span class="pf-cloud-label" aria-hidden="true"><?= $e($pfItem['title']) ?></span>
                <div class="pf-cloud-content">
                    <!-- the title is the panel's button (keyboard and screen readers);
                         a click anywhere on the panel opens it too (platform.js) -->
                    <h3><button type="button" class="pf-cloud-toggle" aria-expanded="<?= $pfI === 0 ? 'true' : 'false' ?>" aria-controls="<?= $e($pfTextId) ?>"><?= $e($pfItem['title']) ?></button></h3>
                    <?php /* <p id="<?= $e($pfTextId) ?>"><?= $e($pfItem['text']) ?></p> */ ?>
                    <?php if (empty($pfItem['points'])): ?>
                    <p id="<?= $e($pfTextId) ?>"><?= $e($pfItem['text']) ?></p>
                    <?php else: ?>
                    <div class="pf-cloud-more" id="<?= $e($pfTextId) ?>">
                        <p><?= $e($pfItem['text']) ?></p>
                        <ul class="pf-cloud-points">
                            <?php foreach ($pfItem['points'] as $pfPoint): ?><li><?= $e($pfPoint) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($pfC, $pfI, $pfItem, $pfSmall, $pfHasSmall, $pfTextId, $pfPoint); ?>
