<?php /* * Homepage (new) — "What we do": service list on the left; hovering, focusing or
   tapping one shows its picture on the right, with "01 / TITLE" and its description
   ($hn['services'][…]['text']) over the top of the picture

   Shared: any page in the new design can include it. Set $hn_services before
   including to change the copy and the services; leave it unset for the homepage's.

     $hn_services = [
         'eyebrow' => 'What we do',
         'title'   => 'Practical Zoho Services,',   // plain part of the heading
         'accent'  => 'Delivered End to End.',      // orange part
         'intro'   => '…',
         'items'   => [ ['title' => '…', 'text' => '…', 'image' => 'pages/…/x.webp',
                         'alt' => '…', 'position' => '…' (optional)], … ],
         'theme'   => 'dark',   // optional: the band's colour (default light)
     ];
   Pictures are 1672 × 941; a name-800.webp copy next to one is used for phones. */
$hnS = ($hn_services ?? []) + [
    'eyebrow' => 'What we do',
    'title'   => 'One Team for the Full',
    'accent'  => 'Digital Journey.',
    'intro'   => 'From the first sketch to a working product and the campaigns that help people find it.',
    'items'   => $hn['services'] ?? [],
    'theme'   => 'light',
];
?>
<!-- <section class="hn-section hn-light hn-services" id="services" aria-labelledby="hn-services-title"> -->
<section class="hn-section <?= $hnS['theme'] === 'dark' ? 'hn-dark' : 'hn-light' ?> hn-services" id="services" aria-labelledby="hn-services-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow"><?= $e($hnS['eyebrow']) ?></span>
                <!-- <h2 class="hn-reveal" id="hn-services-title">One team for the full <span class="hn-accent">digital journey.</span></h2> -->
                <?php /* <h2 class="hn-reveal" id="hn-services-title">One Team for the Full <span class="hn-accent">Digital Journey.</span></h2> */ ?>
                <h2 class="hn-reveal" id="hn-services-title"><?= $e($hnS['title']) ?> <span class="hn-accent"><?= $e($hnS['accent']) ?></span></h2>
            </div>
            <p class="hn-reveal"><?= $e($hnS['intro']) ?></p>
        </div>
        <div class="hn-spotlight hn-reveal">
            <?php foreach ($hnS['items'] as $hnI => $hnService): ?>
            <!-- the picture, with "01 / TITLE" and the description over its top -->
            <?php /* <div class="hn-service-bg<?= $hnI === 0 ? ' is-active' : '' ?>" id="hnService<?= $hnI ?>" data-service-bg="<?= $hnI ?>" aria-hidden="<?= $hnI === 0 ? 'false' : 'true' ?>"> */ ?>
            <!-- --hn-row: on phones the list becomes an accordion, and each panel
                 opens right under its own button (button = row 2i+1, panel = 2i+2) -->
            <div class="hn-service-bg<?= $hnI === 0 ? ' is-active' : '' ?>" id="hnService<?= $hnI ?>" data-service-bg="<?= $hnI ?>" aria-hidden="<?= $hnI === 0 ? 'false' : 'true' ?>" style="--hn-row:<?= 2 * $hnI + 2 ?>">
                <!-- wrapper for the phone accordion's slide (it has no box elsewhere) -->
                <div class="hn-service-body">
                <!-- 'position' (optional): where the picture's subject is, so a narrow
                     panel crops the empty side, not the subject -->
                <?php
                // speed: an 800px copy (name-800.webp, ~15 KB instead of ~50 KB) for
                // phones and tablets, and for the blurred backdrop, when one exists
                $hnSvcSmall = preg_replace('/\.webp$/', '-800.webp', $hnService['image']);
                $hnSvcHasSmall = is_file(dirname(__DIR__, 3) . '/assets/images/' . $hnSvcSmall);
                ?>
                <?php /* <img src="<?= $e(img_src($hnService['image'])) ?>" alt="<?= $e($hnService['alt']) ?>"
                    width="1672" height="941" loading="lazy" decoding="async"<?= !empty($hnService['position']) ? ' style="object-position:' . $e($hnService['position']) . '"' : '' ?> /> */ ?>
                <img src="<?= $e(img_src($hnService['image'])) ?>" alt="<?= $e($hnService['alt']) ?>"
                    <?php if ($hnSvcHasSmall): ?>
                    srcset="<?= $e(img_src($hnSvcSmall)) ?> 800w, <?= $e(img_src($hnService['image'])) ?> 1672w"
                    sizes="(max-width: 991.98px) 100vw, 60vw"
                    <?php endif; ?>
                    width="1672" height="941" loading="lazy" decoding="async"<?= !empty($hnService['position']) ? ' style="object-position:' . $e($hnService['position']) . '"' : '' ?> />
                <!-- desktop: the same picture, blurred, fills the panel above the
                     uncropped one (the small copy: the blur hides the detail) -->
                <?php /* <img class="hn-service-backdrop" src="<?= $e(img_src($hnService['image'])) ?>" alt=""
                    width="1672" height="941" loading="lazy" decoding="async" aria-hidden="true" /> */ ?>
                <img class="hn-service-backdrop" src="<?= $e(img_src($hnSvcHasSmall ? $hnSvcSmall : $hnService['image'])) ?>" alt=""
                    width="1672" height="941" loading="lazy" decoding="async" aria-hidden="true" />
                <?php if (!empty($hnService['text'])): ?>
                <div class="hn-service-info">
                    <h3><?= str_pad((string) ($hnI + 1), 2, '0', STR_PAD_LEFT) ?> / <?= $e($hnService['title']) ?></h3>
                    <p><?= $e($hnService['text']) ?></p>
                </div>
                <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="hn-service-menu" role="group" aria-label="Services">
                <?php foreach ($hnS['items'] as $hnI => $hnService): ?>
                <button type="button" class="hn-service-choice<?= $hnI === 0 ? ' is-active' : '' ?>" data-service="<?= $hnI ?>"
                    aria-pressed="<?= $hnI === 0 ? 'true' : 'false' ?>" aria-controls="hnService<?= $hnI ?>" style="--hn-row:<?= 2 * $hnI + 1 ?>">
                    <span class="hn-choice-num"><?= str_pad((string) ($hnI + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <span class="hn-choice-title"><?= $e($hnService['title']) ?></span>
                    <span class="hn-choice-arrow" aria-hidden="true">↗</span>
                </button>
                <?php endforeach; ?>
            </div>
            <!-- keeps the panel's height and lightens the picture behind the list -->
            <div class="hn-service-stage" aria-hidden="true"></div>
        </div>
    </div>
</section>
<?php unset($hnS, $hnI, $hnService, $hnSvcSmall, $hnSvcHasSmall); ?>
