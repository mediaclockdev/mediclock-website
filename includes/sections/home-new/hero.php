<?php
/* * Homepage (new) — hero: three rotating slides, typed headline (assets/js/home-new.js)
   The slides ride along as JSON so the script and the markup share one source. */
$hnSlides = $hn['hero'];
$hnFirst  = $hnSlides[0];
?>
<section class="hn-hero" aria-labelledby="hn-hero-title">
    <?php /* One picture per slide, swapped and zoomed with each slide — replaced
             by the single globe video below, so only the text changes.
             Uncomment (and remove the video) to bring them back.
    <div class="hn-hero-sweep" aria-hidden="true"></div>
    <?php foreach ($hnSlides as $hnI => $hnSlide): ?>
    <div class="hn-hero-bg<?= $hnI === 0 ? ' is-on' : '' ?>" data-slide="<?= $hnI ?>" aria-hidden="true"
        style="--hn-bg:url('<?= $e(img_src($hnSlide['bg'])) ?>')"></div>
    <?php endforeach; ?>
    */ ?>
    <?php /* The same background for all three slides. No autoplay here:
             home-new.js starts it, so readers who ask for less motion or save
             data never download it and keep the poster (its first frame). */ ?>
    <div class="hn-hero-media" aria-hidden="true">
        <?php /* Speed: the first frame as a real picture, fetched first (it is
                 the largest thing on screen). The video keeps the same file
                 as its poster (one download), so its first frame never counts
                 as a new, later "largest paint". It plays over the picture
                 once the page has loaded. */ ?>
        <img class="hn-hero-poster" src="<?= $e(img_src($hn['hero_video']['poster'])) ?>"
            width="1280" height="640" alt="" fetchpriority="high" />
        <video class="hn-hero-video" muted loop playsinline preload="none"
            poster="<?= $e(img_src($hn['hero_video']['poster'])) ?>">
            <?php /* <source src="<?= $e(asset_url($hn['hero_video']['src'])) ?>" type="video/mp4"> */ ?>
            <?php if (!empty($hn['hero_video']['src_small'])): ?>
            <source src="<?= $e(asset_url($hn['hero_video']['src_small'])) ?>" type="video/mp4" media="(max-width: 767.98px)">
            <?php endif; ?>
            <source src="<?= $e(asset_url($hn['hero_video']['src'])) ?>" type="video/mp4">
        </video>
    </div>
    <div class="hn-shell hn-hero-grid">
        <div class="hn-hero-copy">
            <div class="hn-eyebrow">
                <span class="hn-hero-tag"><?= $e($hnFirst['tag']) ?></span>
                <span class="hn-hero-dots" aria-hidden="true">
                    <?php foreach ($hnSlides as $hnI => $hnSlide): ?><i<?= $hnI === 0 ? ' class="is-on"' : '' ?>></i><?php endforeach; ?>
                </span>
            </div>
            <h1 class="hn-hero-title" id="hn-hero-title">
                <!-- read by screen readers in full; the typed copy below is visual only -->
                <span class="visually-hidden"><?= $e($hnFirst['a'] . ' ' . $hnFirst['b']) ?></span>
                <span class="hn-typed" aria-hidden="true">
                    <span class="hn-ln"><span class="hn-t1"><?= $e($hnFirst['a']) ?></span><i class="hn-caret"></i></span>
                    <span class="hn-ln hn-ln-accent"><span class="hn-t2"><?= $e($hnFirst['b']) ?></span></span>
                </span>
            </h1>
            <p class="hn-hero-lead is-shown"><?= $e($hnFirst['sub']) ?></p>
            <div class="hn-hero-actions">
                <!-- <a class="hn-btn" href="#contact">Discuss your idea <span aria-hidden="true">↗</span></a>
                <a class="hn-btn hn-btn-ghost" href="#work">See our work</a> -->
                <!-- <a class="hn-btn" href="#contact">Discuss Your Idea <span aria-hidden="true">↗</span></a> -->
                <a class="hn-btn" href="#contact">Discuss Your Idea</a>
                <a class="hn-btn hn-btn-ghost" href="#work">See Our Work</a>
            </div>
            <div class="hn-proof">
                <?php foreach ($hn['proof'] as $hnI => [$hnBig, $hnSmall]): ?>
                <?php if ($hnI): ?><i class="hn-proof-line" aria-hidden="true"></i><?php endif; ?>
                <div><strong><?= $e($hnBig) ?></strong><?= $e($hnSmall) ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <script type="application/json" class="hn-hero-data"><?= json_encode(
        array_map(fn($s) => ['tag' => $s['tag'], 'a' => $s['a'], 'b' => $s['b'], 'sub' => $s['sub']], $hnSlides),
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
    ) ?></script>
</section>
<?php unset($hnSlides, $hnFirst, $hnI, $hnSlide, $hnBig, $hnSmall); ?>
