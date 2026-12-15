<?php
/* ============================================================
   * Platform pages — "Is it the right fit?" (honest comparison)
   A heading row, then a "Best fit" card with ticks on the left and a list
   of alternatives on the right, each with a short line and an "Explore"
   link (the arrow slides on hover). On tablets and phones they stack.
   Used on the Zoho and Salesforce pages. Styles: assets/css/platform.css
   (.pf-fit).

   Set before including:
     $pf_fit = [
         'id'      => 'comparison',          // optional, default 'comparison'
         'eyebrow' => 'Honest comparison',
         'title'   => 'Is Zoho',             // plain part of the heading
         'accent'  => 'the Right Fit?',      // orange part
         'intro'   => '…',
         'best'    => ['label' => 'Best fit', 'title' => 'Choose Zoho', 'points' => ['…', '…']],
         'alt_label' => 'Or consider an alternative',
         'alternatives' => [
             ['name' => 'Salesforce', 'text' => '…', 'link' => 'Explore Salesforce',
              'page' => 'salesforce-implementation' (optional: a page slug; without
              one the link opens the enquiry form, #contact)], …
         ],
         'theme'   => 'light',               // optional, 'light' (default) or 'dark'
     ];
   ============================================================ */
$pfF = ($pf_fit ?? []) + [
    'id'           => 'comparison',
    'eyebrow'      => '',
    'title'        => '',
    'accent'       => '',
    'intro'        => '',
    'best'         => ['label' => 'Best fit', 'title' => '', 'points' => []],
    'alt_label'    => 'Or consider an alternative',
    'alternatives' => [],
    'theme'        => 'light',
];
?>
<section class="hn-section <?= $pfF['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-fit" id="<?= $e($pfF['id']) ?>" aria-labelledby="pf-<?= $e($pfF['id']) ?>-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfF['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-<?= $e($pfF['id']) ?>-title"><?= $e($pfF['title']) ?> <span class="hn-accent"><?= $e($pfF['accent']) ?></span></h2>
            </div>
            <?php if ($pfF['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfF['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-fit-layout">
            <article class="pf-fit-best hn-reveal">
                <span class="pf-fit-label"><?= $e($pfF['best']['label']) ?></span>
                <h3><?= $e($pfF['best']['title']) ?></h3>
                <ul>
                    <?php foreach ($pfF['best']['points'] as $pfPoint): ?>
                    <li><span class="pf-fit-tick" aria-hidden="true">✓</span><span><?= $e($pfPoint) ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <div class="pf-fit-alts hn-reveal hn-delay-1">
                <p class="pf-fit-label pf-fit-alt-label"><?= $e($pfF['alt_label']) ?></p>
                <ol class="pf-fit-list">
                    <?php foreach ($pfF['alternatives'] as $pfI => $pfAlt): ?>
                    <li class="pf-fit-row">
                        <span class="pf-fit-num" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h3><?= $e($pfAlt['name']) ?></h3>
                        <p><?= $e($pfAlt['text']) ?></p>
                        <a class="pf-fit-link" href="<?= $e(!empty($pfAlt['page']) ? page_url($pfAlt['page']) : '#contact') ?>"><?= $e($pfAlt['link']) ?> <span aria-hidden="true">→</span></a>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
    </div>
</section>
<?php unset($pfF, $pfI, $pfAlt, $pfPoint); ?>
