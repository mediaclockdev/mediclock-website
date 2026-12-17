<?php
/* ============================================================
   * Platform pages — numbered value columns ("Built for responsible growth")
   A heading row, then three numbered columns between two rules, divided
   by thin lines; on phones they stack. As the band comes into view the
   top rule draws across and the columns rise in one after another.
   Styles: assets/css/platform.css (.pf-value).

   Set before including:
     $pf_value = [
         'id'      => 'value',               // optional, default 'value'
         'eyebrow' => 'Built for responsible growth',
         'title'   => 'More Than a CRM.',    // plain part of the heading
         'accent'  => 'A Governed Operating Platform.',  // orange part
         'intro'   => '…',
         'items'   => [ ['Title', 'Text'], … ],   // three read best; four (custom
                                                 // software page) sit 2 × 2 on tablets
         'theme'   => 'dark',                // optional, 'dark' (default) or 'light'
     ];
   ============================================================ */
$pfV = ($pf_value ?? []) + [
    'id'      => 'value',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfV['theme'] === 'light' ? 'hn-light' : 'hn-dark' ?> pf-value" id="<?= $e($pfV['id']) ?>" aria-labelledby="pf-<?= $e($pfV['id']) ?>-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfV['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-<?= $e($pfV['id']) ?>-title"><?= $e($pfV['title']) ?> <span class="hn-accent"><?= $e($pfV['accent']) ?></span></h2>
            </div>
            <?php if ($pfV['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfV['intro']) ?></p>
            <?php endif; ?>
        </div>
        <!-- the top rule draws across once the grid is in view (.is-in, home-new.js) -->
        <?php /* <div class="pf-value-grid hn-reveal"> */ ?>
        <div class="pf-value-grid<?= count($pfV['items']) === 4 ? ' pf-value-grid--4' : '' ?> hn-reveal">
            <?php foreach ($pfV['items'] as $pfI => $pfItem): ?>
            <article class="pf-value-item" style="--pf-i:<?= (int) $pfI ?>">
                <span class="pf-value-num"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <h3><?= $e($pfItem[0]) ?></h3>
                <p><?= $e($pfItem[1]) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($pfV, $pfI, $pfItem); ?>
