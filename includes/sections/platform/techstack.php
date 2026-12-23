<?php /* * Custom software page — "Tech Stack" (23 Dec, the custom software
   design): heading left and intro right, then the layers as cards, three on
   top and two wider ones below, each with its tools as tags. Tablets: two
   across, the last full width; phones: one column.

     $pf_stack = [
         'id'      => 'tech-stack',            // optional (default 'tech-stack')
         'eyebrow' => 'Tech stack',
         'title'   => 'Modern Foundations',    // plain part of the heading
         'accent'  => 'Built to Last.',        // orange part
         'intro'   => '…',
         'cards'   => [
             ['label' => 'Interface layer', 'title' => 'Frontend', 'text' => '…',
              'tools' => ['React', …]], …
         ],
         'theme'   => 'light',                 // optional (default dark)
     ];
   Styles: platform.css (.pf-ts). */
$pfT = ($pf_stack ?? []) + [
    'id'      => 'tech-stack',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'intro'   => '',
    'cards'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfT['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-ts" id="<?= $e($pfT['id']) ?>" aria-labelledby="pf-ts-title">
    <div class="hn-shell">
        <div class="pf-ts-head">
            <div>
                <span class="hn-eyebrow"><?= $e($pfT['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="pf-ts-title"><?= $e($pfT['title']) ?> <span class="hn-accent"><?= $e($pfT['accent']) ?></span></h2>
            </div>
            <?php if ($pfT['intro'] !== ''): ?>
            <p class="pf-ts-intro hn-reveal"><?= $e($pfT['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="pf-ts-grid hn-reveal">
            <?php foreach ($pfT['cards'] as $pfI => $pfC): ?>
            <article class="pf-ts-card">
                <div class="pf-ts-meta">
                    <span class="pf-ts-no" aria-hidden="true"><?= str_pad((string) ($pfI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="pf-ts-label"><?= $e($pfC['label']) ?></span>
                </div>
                <h3><?= $e($pfC['title']) ?></h3>
                <p><?= $e($pfC['text']) ?></p>
                <ul class="pf-ts-tags">
                    <?php foreach ($pfC['tools'] as $pfTool): ?>
                    <li><?= $e($pfTool) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($pfT, $pfI, $pfC, $pfTool); ?>
