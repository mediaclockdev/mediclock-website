<?php
/* * Homepage (new) — about: years since 2017 + intro copy + three pillars

   Shared: any page in the new design can include it. Set $hn_about before
   including to change the copy; leave it unset for the homepage's.

     $hn_about = [
         'id'      => 'why-zoho',                // section id (default 'about')
         'number'  => '45+',                     // the big number
         'label'   => 'Zoho apps under one login',
         'eyebrow' => 'Why Zoho',                // optional, above the heading
         'title'   => 'One Ecosystem Built',     // plain part of the heading
         'accent'  => 'to Grow with You.',       // orange part
         'text'    => '…',
         'pillars' => [ ['Title', 'Text'], … ],   // or ['Title', 'Text', 'Tag · Tag'] (Zoho):
                                                 // a small pill under the text
         'theme'   => 'light',                   // 'dark' (default) or 'light', so the
                                                 // page's bands keep alternating
     ];
*/
$hnA = $hn_about ?? null;
$hnYears = str_pad((string) max(1, (int) date('Y') - 2017), 2, '0', STR_PAD_LEFT);
?>
<?php if ($hnA === null): ?>
<section class="hn-section hn-dark hn-about" id="about" aria-labelledby="hn-about-title">
    <div class="hn-shell hn-about-grid">
        <?php /* <div class="hn-reveal"> — hn-about-side (17 Dec): the years stay in view
           while the copy beside them scrolls, as on the Zoho and Salesforce pages */ ?>
        <div class="hn-about-side hn-reveal">
            <div class="hn-big-number"><?= $e($hnYears) ?></div>
            <p class="hn-eyebrow hn-about-eyebrow">Years of thoughtful delivery</p>
        </div>
        <div class="hn-about-copy hn-reveal hn-delay-1">
            <!-- <h2 id="hn-about-title">Technology should feel <span class="hn-accent">clear</span>, not complicated.</h2> -->
            <h2 id="hn-about-title">Technology Should Feel <span class="hn-accent">Clear</span>, Not Complicated.</h2>
            <p>We bring product thinking, thoughtful design and dependable development into one practical team. The result is software that looks polished, explains itself quickly and supports the way your business actually works.</p>
            <div class="hn-pillars">
                <?php foreach ($hn['pillars'] as [$hnStrong, $hnText]): ?>
                <div class="hn-pillar"><strong><?= $e($hnStrong) ?></strong><span><?= $e($hnText) ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php else: ?>
<section class="hn-section <?= ($hnA['theme'] ?? 'dark') === 'light' ? 'hn-light' : 'hn-dark' ?> hn-about" id="<?= $e($hnA['id'] ?? 'about') ?>" aria-labelledby="hn-about-title">
    <div class="hn-shell hn-about-grid">
        <?php /* <div class="hn-reveal"> */ ?>
        <!-- hn-about-side: the big number stays in view (sticky) while the
             copy beside it scrolls past, on desktop -->
        <div class="hn-reveal hn-about-side">
            <div class="hn-big-number"><?= $e($hnA['number']) ?></div>
            <p class="hn-eyebrow hn-about-eyebrow"><?= $e($hnA['label']) ?></p>
        </div>
        <div class="hn-about-copy hn-reveal hn-delay-1">
            <?php if (!empty($hnA['eyebrow'])): ?>
            <span class="hn-eyebrow"><?= $e($hnA['eyebrow']) ?></span>
            <?php endif; ?>
            <h2 id="hn-about-title"><?= $e($hnA['title']) ?> <span class="hn-accent"><?= $e($hnA['accent']) ?></span></h2>
            <p><?= $e($hnA['text']) ?></p>
            <?php /* <div class="hn-pillars"> */ ?>
            <?php // with tags (Zoho): titles, text and tags each line up across the columns
                  $hnHasTags = (bool) array_filter($hnA['pillars'], fn($p) => !empty($p[2])); ?>
            <?php /* <div class="hn-pillars<?= $hnHasTags ? ' hn-pillars--tags' : '' ?>"> */ ?>
            <?php // four pillars (custom software page): 2 × 2, not three and one left over ?>
            <div class="hn-pillars<?= $hnHasTags ? ' hn-pillars--tags' : '' ?><?= count($hnA['pillars']) === 4 ? ' hn-pillars--4' : '' ?>">
                <?php /* <?php foreach ($hnA['pillars'] as [$hnStrong, $hnText]): ?>
                <div class="hn-pillar"><strong><?= $e($hnStrong) ?></strong><span><?= $e($hnText) ?></span></div> */ ?>
                <?php // a tag line wraps only after a "·", never inside an item ("Enterprise Ready"):
                      // each item with its dot is one unbreakable span ?>
                <?php foreach ($hnA['pillars'] as $hnPillar): [$hnStrong, $hnText] = $hnPillar; ?>
                <div class="hn-pillar"><strong><?= $e($hnStrong) ?></strong><span><?= $e($hnText) ?></span><?php if (!empty($hnPillar[2])): ?><em class="hn-pillar-tag"><?php $hnTags = explode(' · ', $hnPillar[2]); foreach ($hnTags as $hnTi => $hnTag): ?><span><?= $e($hnTag) ?><?= $hnTi < count($hnTags) - 1 ? ' ·' : '' ?></span> <?php endforeach; ?></em><?php endif; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
<?php unset($hnA, $hnYears, $hnStrong, $hnText, $hnPillar, $hnTags, $hnTi, $hnTag, $hnHasTags); ?>
