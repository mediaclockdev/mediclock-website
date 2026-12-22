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
    <?php if (!empty($hn['hero_3d'])): ?>
    <?php /* LOCAL TEST (16 Dec 2026): the 3D holographic background
             (assets/js/hero-3d.js) in place of the video; 'hero_3d' in
             data/home-new/home.php switches between them. */ ?>
    <div class="hn-hero-media hn-hero-3d" aria-hidden="true">
        <div class="hn-hero-3d-dots"></div>
        <?php /* <div class="hn-hero-3d-canvas"></div> */ ?>
        <?php /* data-three: our own copy of three.js (r128), not the cdnjs one */ ?>
        <div class="hn-hero-3d-canvas" data-three="<?= $e(asset_url('assets/js/vendor/three.min.js')) ?>"></div>
    </div>
    <script src="<?= $e(asset_url('assets/js/hero-3d.js')) ?>" defer></script>
    <?php else: ?>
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
    <?php endif; ?>
    <div class="hn-shell hn-hero-grid">
        <div class="hn-hero-copy">
            <div class="hn-eyebrow">
                <span class="hn-hero-tag"><?= $e($hnFirst['tag']) ?></span>
                <span class="hn-hero-dots" aria-hidden="true">
                    <?php foreach ($hnSlides as $hnI => $hnSlide): ?><i<?= $hnI === 0 ? ' class="is-on"' : '' ?>></i><?php endforeach; ?>
                </span>
            </div>
            <?php /* <h1 class="hn-hero-title" id="hn-hero-title"> — 'k' (17 Dec): a slide's type
               scale, for headlines longer than the usual two short lines */ ?>
            <h1 class="hn-hero-title" id="hn-hero-title"<?= isset($hnFirst['k']) && $hnFirst['k'] != 1 ? ' style="--hn-title-k:' . (float) $hnFirst['k'] . '"' : '' ?>>
                <!-- read by screen readers in full; the typed copy below is visual only -->
                <span class="visually-hidden"><?= $e($hnFirst['a'] . ' ' . $hnFirst['b']) ?></span>
                <span class="hn-typed" aria-hidden="true">
                    <span class="hn-ln"><span class="hn-t1"><?= $e($hnFirst['a']) ?></span><i class="hn-caret"></i></span>
                    <span class="hn-ln hn-ln-accent"><span class="hn-t2"><?= $e($hnFirst['b']) ?></span></span>
                </span>
            </h1>
            <?php /* h2 for SEO (22 Dec; was <p class="hn-hero-lead is-shown">); looks the same, see home-new.css */ ?>
            <h2 class="hn-hero-lead is-shown"><?= $e($hnFirst['sub']) ?></h2>
            <div class="hn-hero-actions">
                <!-- <a class="hn-btn" href="#contact">Discuss your idea <span aria-hidden="true">↗</span></a>
                <a class="hn-btn hn-btn-ghost" href="#work">See our work</a> -->
                <!-- <a class="hn-btn" href="#contact">Discuss Your Idea <span aria-hidden="true">↗</span></a> -->
                <a class="hn-btn" href="#contact">Discuss Your Idea</a>
                <a class="hn-btn hn-btn-ghost" href="#work">See Our Work</a>
            </div>
            <div class="hn-proof">
                <?php foreach ($hn['proof'] as $hnI => $hnP): ?>
                <?php [$hnBig, $hnSmall] = $hnP; ?>
                <?php if ($hnI): ?><i class="hn-proof-line" aria-hidden="true"></i><?php endif; ?>
                <?php if (($hnP[2] ?? '') === 'google'): ?>
                <div class="hn-proof-google">
                    <svg class="hn-proof-g" viewBox="0 0 24 24" width="30" height="30" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <div>
                        <strong><span class="visually-hidden">Google rating </span><?= $e($hnBig) ?><span class="hn-proof-stars" aria-hidden="true">★★★★★</span><span class="visually-hidden"> out of 5,</span></strong><?= $e($hnSmall) ?>
                    </div>
                </div>
                <?php else: ?>
                <div><strong><?= $e($hnBig) ?></strong><?= $e($hnSmall) ?></div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <script type="application/json" class="hn-hero-data"><?= json_encode(
        // array_map(fn($s) => ['tag' => $s['tag'], 'a' => $s['a'], 'b' => $s['b'], 'sub' => $s['sub']], $hnSlides),
        array_map(fn($s) => ['tag' => $s['tag'], 'a' => $s['a'], 'b' => $s['b'], 'sub' => $s['sub'], 'k' => (float) ($s['k'] ?? 1)], $hnSlides),
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
    ) ?></script>
</section>
<?php unset($hnSlides, $hnFirst, $hnI, $hnSlide, $hnP, $hnBig, $hnSmall); ?>
