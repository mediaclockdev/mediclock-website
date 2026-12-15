<?php
/* * CRM — Salesforce / Zoho CRM cards (no other page has this section).
   Heading uses home-new's .hn-section-head. Each button jumps to the
   enquiry form and notes the platform in the lead's "interest" (crm.js);
   there are no separate platform pages yet.
   (Now: a card with a 'page' in data/crm/crm.php links to that page;
   Salesforce and Zoho both do, since 15 Dec 2026.) */
$crmP = $crm['platforms'];
/* line icons for the points (24×24, drawn in the text colour: orange in CSS).
   Replaced the text symbols ↗ ⚙ ◇ ϟ ▣ ✣ (tester: they did not match the points). */
$crmIcons = [
    // two steps joined by a path
    'workflow' => '<rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/><path d="M7 11v4a2 2 0 0 0 2 2h4"/>',
    // a plug: systems connecting
    'plug'     => '<path d="M9 2v6M15 2v6M12 17v5"/><path d="M6 8h12v4a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5Z"/>',
    // rising bars: reports that grow
    'chart'    => '<path d="M3 3v18h18"/><path d="M8 17v-4M13 17V9M18 17V5"/>',
    // lightning bolt: quick automation
    'zap'      => '<path d="M13 2 4 14h7l-1 8 9-12h-7Z"/>',
    // dollar sign: running costs
    'dollar'   => '<path d="M12 2v20"/><path d="M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    // three linked points: connected tools
    'network'  => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M10.9 7.3 6.1 16.7M13.1 7.3l4.8 9.4M7.5 19h9"/>',
];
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
                    <?php /* <li><span aria-hidden="true"><?= $e($crmIcon) ?></span><?= $e($crmPoint) ?></li> */ ?>
                    <li><span aria-hidden="true"><?php if (isset($crmIcons[$crmIcon])): ?><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $crmIcons[$crmIcon] ?></svg><?php else: ?><?= $e($crmIcon) ?><?php endif; ?></span><?= $e($crmPoint) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php /* <a class="hn-btn crm-path-btn" href="#contact" data-crm-platform="<?= $e($crmItem['value']) ?>"><?= $e($crmItem['cta']) ?></a> */ ?>
                <?php if (!empty($crmItem['page'])): // a platform with its own page (Zoho) links there ?>
                <a class="hn-btn crm-path-btn" href="<?= $e(page_url($crmItem['page'])) ?>"><?= $e($crmItem['cta']) ?></a>
                <?php else: // no page yet (Salesforce): the enquiry form, noting the platform ?>
                <a class="hn-btn crm-path-btn" href="#contact" data-crm-platform="<?= $e($crmItem['value']) ?>"><?= $e($crmItem['cta']) ?></a>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php unset($crmIcons, $crmP, $crmI, $crmItem, $crmIcon, $crmPoint); ?>
