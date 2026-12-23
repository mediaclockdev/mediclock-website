<?php /* * AppSheet page — "What you can build" (18 Dec, the appsheet.html
   design): ruled rows on the left, each with its number, title, text and an
   arrow; the chosen row is orange and its picture shows on the right under an
   orange top line, with "01 / 04" and its name below. Hover (mouse),
   click/tap or the up/down arrow keys choose a row. Phones: one column, the
   picture inside the chosen row, under its text (platform.js).

     $pf_usecases = [
         'id'      => 'use-cases',             // optional (default 'use-cases')
         'eyebrow' => 'What you can build',
         'title'   => 'Practical Apps for',    // plain part of the heading
         'accent'  => 'Real Business Work.',   // orange part
         'intro'   => '…',
         'items'   => [ ['title' => '…', 'text' => '…', 'image' => 'pages/…/x.webp',
                         'alt' => '…'], … ],
     ];
   Pictures: 4:3, 1200 × 900; a name-800.webp copy next to one is used where
   it is big enough. Interaction: assets/js/platform.js ([data-pf-usecases]).
   Styles: platform.css (.pf-uc). */
$pfU = ($pf_usecases ?? []) + [
    'id'      => 'use-cases',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
];
$pfTotal = str_pad((string) count($pfU['items']), 2, '0', STR_PAD_LEFT);
?>
<section class="hn-section hn-light pf-uc" id="<?= $e($pfU['id']) ?>" aria-labelledby="pf-uc-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfU['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-uc-title"><?= $e($pfU['title']) ?> <span class="hn-accent"><?= $e($pfU['accent']) ?></span></h2>
            </div>
            <?php if ($pfU['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfU['intro']) ?></p>
            <?php endif; ?>
        </div>

        <div class="pf-uc-body" data-pf-usecases>
            <ol class="pf-uc-list hn-reveal">
                <?php foreach ($pfU['items'] as $pfI => $pfItem): ?>
                <li class="pf-uc-item<?= $pfI === 0 ? ' is-active' : '' ?>">
                    <span class="pf-uc-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div class="pf-uc-copy">
                        <!-- the button covers its whole row (platform.css) -->
                        <h3><button type="button" class="pf-uc-btn" aria-pressed="<?= $pfI === 0 ? 'true' : 'false' ?>" aria-describedby="pfUcText<?= $pfI ?>"><?= $e($pfItem['title']) ?></button></h3>
                        <p id="pfUcText<?= $pfI ?>"><?= $e($pfItem['text']) ?></p>
                    </div>
                    <svg class="pf-uc-arrow" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 19 19 5M9 5h10v10" /></svg>
                </li>
                <?php endforeach; ?>
            </ol>

            <div class="pf-uc-visual hn-reveal">
                <div class="pf-uc-frame">
                    <?php foreach ($pfU['items'] as $pfI => $pfItem):
                        $pfDir   = dirname(__DIR__, 3) . '/assets/images/';
                        $pfSmall = preg_replace('/\.webp$/', '-800.webp', $pfItem['image']);
                        $pfSmall = is_file($pfDir . $pfSmall) ? $pfSmall : '';
                        $pfSize  = @getimagesize($pfDir . $pfItem['image']) ?: [1200, 900];
                    ?>
                    <img class="pf-uc-pic<?= $pfI === 0 ? ' is-active' : '' ?>" src="<?= $e(img_src($pfItem['image'])) ?>" alt="<?= $e($pfItem['alt']) ?>"
                        <?php if ($pfSmall !== ''): ?>
                        srcset="<?= $e(img_src($pfSmall)) ?> 800w, <?= $e(img_src($pfItem['image'])) ?> <?= (int) $pfSize[0] ?>w"
                        sizes="(max-width: 767.98px) 92vw, (max-width: 1199.98px) 48vw, 560px"
                        <?php endif; ?>
                        width="<?= (int) $pfSize[0] ?>" height="<?= (int) $pfSize[1] ?>" loading="lazy" decoding="async" />
                    <?php endforeach; ?>
                </div>
                <!-- repeats the chosen row, so screen readers skip it -->
                <div class="pf-uc-caption" aria-hidden="true">
                    <span><b class="pf-uc-count">01</b> / <?= $pfTotal ?></span>
                    <span class="pf-uc-name"><?= $e($pfU['items'][0]['title'] ?? '') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>
<?php unset($pfU, $pfTotal, $pfI, $pfItem, $pfDir, $pfSmall, $pfSize); ?>
