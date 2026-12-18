<?php /* * AppSheet page — "Core AppSheet services" (18 Dec, the appsheet.html
   design): heading left and intro right, then the services two across with a
   large orange number each and thin lines between them. Phones: one column.

     $pf_service_grid = [
         'id'      => 'services',              // optional (default 'services')
         'eyebrow' => 'Core AppSheet services',
         'title'   => 'The Right App for',     // plain part of the heading
         'accent'  => 'the Work You Do.',      // orange part
         'intro'   => '…',
         'items'   => [ ['title' => '…', 'text' => '…'], … ],
         'theme'   => 'light',                 // optional (default dark)
     ];
   Styles: platform.css (.pf-sg). */
$pfG = ($pf_service_grid ?? []) + [
    'id'      => 'services',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'items'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfG['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-sg" id="<?= $e($pfG['id']) ?>" aria-labelledby="pf-sg-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfG['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-sg-title"><?= $e($pfG['title']) ?> <span class="hn-accent"><?= $e($pfG['accent']) ?></span></h2>
            </div>
            <?php if ($pfG['intro'] !== ''): ?>
            <p class="hn-reveal"><?= $e($pfG['intro']) ?></p>
            <?php endif; ?>
        </div>
        <ol class="pf-sg-grid">
            <?php foreach ($pfG['items'] as $pfI => $pfItem): ?>
            <li class="pf-sg-cell">
                <!-- the cell keeps its lines still; what is in it fades in -->
                <div class="pf-sg-in hn-reveal" style="--pf-i:<?= $pfI % 2 ?>">
                    <span class="pf-sg-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div>
                        <h3><?= $e($pfItem['title']) ?></h3>
                        <p><?= $e($pfItem['text']) ?></p>
                    </div>
                </div>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php unset($pfG, $pfI, $pfItem); ?>
