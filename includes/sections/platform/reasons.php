<?php /* * AppSheet page — "Why AppSheet" (18 Dec, the appsheet.html design):
   the heading and intro on the left, numbered reasons on the right with a
   thin line between them. Tablets and phones: the reasons go under the intro.

     $pf_reasons = [
         'id'      => 'why-appsheet',             // optional (default 'reasons')
         'eyebrow' => 'Why AppSheet',
         'title'   => 'Your Business Needs',      // plain part of the heading
         'accent'  => 'More Than Spreadsheets.',  // orange part
         'intro'   => '…',
         'items'   => [ ['Title', 'Text'], … ],
         'theme'   => 'dark',                     // optional (default light)
         'split'   => true,                       // optional: the custom software design's
                                                  // look (23 Dec): a line down the middle,
                                                  // bigger titles, "01" without the slash and
                                                  // a heading that stays in view on scroll
     ];
   Styles: platform.css (.pf-why). */
$pfR = ($pf_reasons ?? []) + [
    'id'      => 'reasons',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'light',
    'split'   => false,
];
?>
<section class="hn-section <?= $pfR['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-why<?= $pfR['split'] ? ' pf-why--split' : '' ?>" id="<?= $e($pfR['id']) ?>" aria-labelledby="pf-why-title">
    <div class="hn-shell pf-why-grid">
        <div class="pf-why-copy">
            <span class="hn-eyebrow"><?= $e($pfR['eyebrow']) ?></span>
            <h2 class="hn-reveal" id="pf-why-title"><?= $e($pfR['title']) ?> <span class="hn-accent"><?= $e($pfR['accent']) ?></span></h2>
            <?php if ($pfR['intro'] !== ''): ?>
            <p class="pf-why-intro hn-reveal"><?= $e($pfR['intro']) ?></p>
            <?php endif; ?>
        </div>
        <ol class="pf-why-list">
            <?php foreach ($pfR['items'] as $pfI => [$pfTitle, $pfText]): ?>
            <li class="pf-why-item hn-reveal" style="--pf-i:<?= $pfI ?>">
                <span class="pf-why-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?><?= $pfR['split'] ? '' : ' /' ?></span>
                <div>
                    <h3><?= $e($pfTitle) ?></h3>
                    <p><?= $e($pfText) ?></p>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php unset($pfR, $pfI, $pfTitle, $pfText); ?>
