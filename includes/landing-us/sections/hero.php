<?php
/* * US page : hero — /home-new/'s hero, laid out and animated as its
   "App development" slide, with this ad page's own words:
   the full-width picture behind, darker on the left; the two-line headline typed out letter by letter (white,
   then orange) with a blinking caret; the intro fading in once it is
   typed; two buttons; three figures with thin lines between them.
   landing-us.js types it, holds it, clears it and types it again, as
   home-new does; the picture slowly zooms in and a soft orange light
   sweeps across each time it starts again. The headline is also in the
   page as plain text (for search and screen readers, and without the
   script). Words in data/landing-us/common.php ('hero_…'). */
$usTitle = $us['hero_a'] . ' ' . $us['hero_b'];
?>
<section class="hero" id="hero" aria-labelledby="hero-title">
    <div class="hero-sweep" aria-hidden="true"></div>
    <div class="hero-bg is-on" aria-hidden="true" style="--hero-bg:url('<?= $e(img_src($us['hero_bg'])) ?>')"></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <h1 class="hero-title" id="hero-title">
                <span class="sr"><?= $e($usTitle) ?></span>
                <span class="hero-typed" aria-hidden="true">
                    <span class="hero-ln"><span class="hero-t1"><?= $e($us['hero_a']) ?></span><i class="hero-caret"></i></span>
                    <span class="hero-ln hero-ln--accent"><span class="hero-t2"><?= $e($us['hero_b']) ?></span></span>
                </span>
            </h1>
            <p class="hero-lead is-shown"><?= $e($us['hero_lead']) ?></p>
            <div class="actions">
                <a class="btn" href="#book-a-call"><?= $e($us['hero_cta']) ?> <?= us_icon('arrow') ?></a>
                <a class="btn btn--line" href="#work"><?= $e($us['hero_cta_2']) ?></a>
            </div>
            <div class="proof">
                <?php foreach ($us['hero_proof'] as $usI => [$usBig, $usSmall]): ?>
                <?php if ($usI): ?><i class="proof-line" aria-hidden="true"></i><?php endif; ?>
                <div><strong><?= $e($usBig) ?></strong><?= $e($usSmall) ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <script type="application/json" class="hero-data"><?= json_encode(
        [['a' => $us['hero_a'], 'b' => $us['hero_b']]],
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
    ) ?></script>
</section>
<?php unset($usTitle, $usI, $usBig, $usSmall); ?>
