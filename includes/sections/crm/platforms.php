<?php
/* * CRM — Salesforce / Zoho CRM cards (no other page has this section).
   Heading uses home-new's .hn-section-head. Each button jumps to the
   enquiry form and notes the platform in the lead's "interest" (crm.js);
   there are no separate platform pages yet. */
$crmP = $crm['platforms'];
?>
<!-- <section class="crm-platforms hn-section hn-dark" id="platforms" aria-labelledby="crm-platforms-title"> -->
<section class="crm-platforms hn-section hn-light" id="platforms" aria-labelledby="crm-platforms-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($crmP['eyebrow']) ?></span>
                <h2 class="hn-reveal" id="crm-platforms-title"><?= $e($crmP['title']) ?> <span class="hn-accent"><?= $e($crmP['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($crmP['intro']) ?></p>
        </div>
        <div class="crm-paths">
            <?php foreach ($crmP['items'] as $crmI => $crmItem): ?>
            <article class="crm-path hn-reveal<?= $crmI ? ' hn-delay-1' : '' ?>" aria-labelledby="crm-path-<?= $e($crmItem['id']) ?>">
                <div class="crm-path-logo">
                    <img src="<?= $e(img_src($crmItem['logo'])) ?>" width="<?= (int) $crmItem['logo_w'] ?>" height="<?= (int) $crmItem['logo_h'] ?>"
                        alt="<?= $e($crmItem['name']) ?> logo" loading="lazy" decoding="async" />
                </div>
                <div class="crm-path-copy">
                    <h3 id="crm-path-<?= $e($crmItem['id']) ?>"><?= $e($crmItem['name']) ?></h3>
                    <strong><?= $e($crmItem['tagline']) ?></strong>
                </div>
                <ul class="crm-path-points">
                    <?php foreach ($crmItem['points'] as [$crmIcon, $crmPoint]): ?>
                    <li><span aria-hidden="true"><?= $e($crmIcon) ?></span><?= $e($crmPoint) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="hn-btn crm-path-btn" href="#contact" data-crm-platform="<?= $e($crmItem['value']) ?>"><?= $e($crmItem['cta']) ?></a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($crmP, $crmI, $crmItem, $crmIcon, $crmPoint); ?>
