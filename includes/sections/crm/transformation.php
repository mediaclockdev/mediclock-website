<?php
/* * CRM — "From CRM frustration to clarity": Before → After rows
   (no other page has this section; it took the place of "What you get",
   includes/sections/crm/included.php). Heading uses home-new's
   .hn-section-head. Styles: assets/css/crm.css (.crm-transform).

   The movement (CSS only, on home-new's reveal-on-scroll): when the rows
   come into view the Before / After labels rise in, then the arrows slide
   in one after another, then each row's pair fades up in turn.

   Each row is its own <li>, so a screen reader hears it as one line:
   "Before: … becomes After: …".

   Also on the AppSheet page (18 Dec), with two optional settings the CRM
   page leaves out: 'intro' (a line beside the heading) and 'theme' => 'dark'. */
$crmT = $crm['transformation'];
?>
<section class="crm-transform hn-section <?= ($crmT['theme'] ?? 'light') === 'dark' ? 'hn-dark' : 'hn-light' ?>" id="transformation" aria-labelledby="crm-transform-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($crmT['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="crm-transform-title"><?= $e($crmT['title']) ?> <span class="hn-accent"><?= $e($crmT['accent']) ?></span></h2>
            </div>
            <?php if (!empty($crmT['intro'])): ?>
            <p class="hn-reveal"><?= $e($crmT['intro']) ?></p>
            <?php endif; ?>
        </div>
        <div class="crm-transform-grid hn-reveal">
            <div class="crm-transform-heads" aria-hidden="true">
                <span class="crm-transform-head is-before"><?= $e($crmT['before_label']) ?></span>
                <span class="crm-transform-rule"></span>
                <span class="crm-transform-head is-after"><?= $e($crmT['after_label']) ?></span>
            </div>
            <ul class="crm-transform-rows" aria-label="<?= $e($crmT['list_label']) ?>">
                <?php foreach ($crmT['rows'] as $crmI => [$crmBefore, $crmAfter]): ?>
                <li class="crm-transform-row" style="--crm-row:<?= $crmI ?>">
                    <span class="crm-transform-cell is-before"><span class="visually-hidden"><?= $e($crmT['before_label']) ?>: </span><?= $e($crmBefore) ?></span>
                    <span class="crm-transform-arrow" aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M5 16h22m-9-9 9 9-9 9" /></svg></span>
                    <span class="visually-hidden"> becomes </span>
                    <span class="crm-transform-cell is-after"><span class="visually-hidden"><?= $e($crmT['after_label']) ?>: </span><?= $e($crmAfter) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?php unset($crmT, $crmI, $crmBefore, $crmAfter); ?>
