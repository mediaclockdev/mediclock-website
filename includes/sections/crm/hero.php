<?php
/* * CRM — hero. The home-new hero (same box, label, lead, buttons and
   home-new.css styles) with one photo in place of the globe video and a
   fixed two-line title instead of the typed slides. The photo is a real
   <img> so phones get the 960px file and it loads early as the main image.
   crm.css only adds a stronger tint, as the copy sits over the monitors.
   Also the Zoho page's hero (zoho-implementation.php sets $crm to its own
   content); 'cta_2_href' picks the second button's target (default #included). */
$crmH = $crm['hero'];
?>
<section class="hn-hero crm-hero" aria-labelledby="crm-hero-title">
    <div class="hn-hero-media" aria-hidden="true">
        <img src="<?= $e(img_src($crmH['image'])) ?>"
            srcset="<?= $e(img_src($crmH['image_sm'])) ?> 960w, <?= $e(img_src($crmH['image'])) ?> 1920w" sizes="100vw"
            width="1920" height="1080" alt="" fetchpriority="high" decoding="async" />
    </div>
    <div class="hn-shell hn-hero-grid">
        <div class="hn-hero-copy">
            <span class="hn-eyebrow"><?= $e($crmH['eyebrow']) ?></span>
            <h1 class="crm-hero-title" id="crm-hero-title"><?= $e($crmH['title_a']) ?><br /><?= $e($crmH['title_b']) ?><span class="hn-accent"><?= $e($crmH['title_accent']) ?></span></h1>
            <?php /* h2 for SEO (22 Dec; was <p class="hn-hero-lead is-shown">); looks the same, see home-new.css */ ?>
            <h2 class="hn-hero-lead is-shown"><?= $e($crmH['lead']) ?></h2>
            <div class="hn-hero-actions">
                <a class="hn-btn" href="#contact"><?= $e($crmH['cta']) ?></a>
                <?php /* <a class="hn-btn hn-btn-ghost" href="#included"><?= $e($crmH['cta_2']) ?></a> */ ?>
                <a class="hn-btn hn-btn-ghost" href="<?= $e($crmH['cta_2_href'] ?? '#included') ?>"><?= $e($crmH['cta_2']) ?></a>
            </div>
        </div>
    </div>
</section>
<?php unset($crmH); ?>
