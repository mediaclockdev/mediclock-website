<?php /* * Custom software page — "What We Build" (23 Dec, the custom software
   design): the heading on the left, then the services in a ruled grid, three
   across under an orange line, each with a tick. Tablets: two across;
   phones: one column. The design has no intro or pictures here.

     $pf_solutions = [
         'id'      => 'services',                 // optional (default 'services')
         'eyebrow' => 'What we build',
         'title'   => 'Custom Software for',      // plain part of the heading
         'accent'  => 'Every Part of Your Business.',  // orange part
         'items'   => [ ['title' => '…', 'text' => '…'], … ],
         'theme'   => 'light',                    // optional (default dark)
     ];
   Styles: platform.css (.pf-sol). */
$pfB = ($pf_solutions ?? []) + [
    'id'      => 'services',
    'eyebrow' => '',
    'title'   => '',
    'accent'  => '',
    'items'   => [],
    'theme'   => 'dark',
];
?>
<section class="hn-section <?= $pfB['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> pf-sol" id="<?= $e($pfB['id']) ?>" aria-labelledby="pf-sol-title">
    <div class="hn-shell">
        <div class="pf-sol-head">
            <span class="hn-eyebrow"><?= $e($pfB['eyebrow']) ?></span>
            <h2 class="hn-reveal" id="pf-sol-title"><?= $e($pfB['title']) ?> <span class="hn-accent"><?= $e($pfB['accent']) ?></span></h2>
        </div>
        <div class="pf-sol-grid hn-reveal">
            <?php foreach ($pfB['items'] as $pfItem): ?>
            <article class="pf-sol-item">
                <span class="pf-sol-check" aria-hidden="true">✓</span>
                <h3><?= $e($pfItem['title']) ?></h3>
                <p><?= $e($pfItem['text']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($pfB, $pfItem); ?>
