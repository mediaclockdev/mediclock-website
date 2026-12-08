<?php
/* * Homepage (new) — "Client perspective": a carousel of quote cards.
   First the curated quote picked by name from data/shared/testimonials.php
   ($hn['testimonial']), then Google reviews: reviewer, picture and age from
   data/landing/reviews.php, the shortened text the ad pages use
   (data/landing-v2/common.php v2_reviews_excerpt), in $hn['reviews_order'].
   One card at a time; arrows and dots under it; it moves on by itself and
   loops (assets/js/home-new.js), and can be swiped on phones.
   (Was a single quote card; the old markup is kept below, commented out.) */
$hnRoot    = dirname(__DIR__, 3);
$hnReviews = [];
$hnInit    = fn($n) => implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($n)), 0, 2)));

foreach (require $hnRoot . '/data/shared/testimonials.php' as $hnT) {
    if ($hnT['name'] === $hn['testimonial']) {
        $hnReviews[] = [
            'name'   => $hnT['name'],
            // the design uses curly apostrophes
            'text'   => str_replace("'", '’', $hnT['quote']),
            'meta'   => implode(' · ', (array) $hnT['role']),
            'avatar' => '',
        ];
        break;
    }
}
$hnGoogle = require $hnRoot . '/data/landing/reviews.php';
$hnTexts  = (require $hnRoot . '/data/landing-v2/common.php')['v2_reviews_excerpt'] ?? [];
foreach ($hn['reviews_order'] ?? [] as $hnI) {
    if (isset($hnGoogle[$hnI]['name'], $hnTexts[$hnI])) {
        $hnReviews[] = [
            'name'   => ucwords($hnGoogle[$hnI]['name']),
            'text'   => $hnTexts[$hnI],
            'meta'   => implode(' · ', array_filter(['Google review', $hnGoogle[$hnI]['when'] ?? ''])),
            'avatar' => $hnGoogle[$hnI]['avatar'] ?? '',
        ];
    }
}

if ($hnReviews):
?>
<section class="hn-section hn-light hn-testimonial" aria-labelledby="hn-quote-title">
    <div class="hn-shell">
        <div class="hn-section-head">
            <div>
                <span class="hn-eyebrow">Client perspective</span>
                <!-- <h2 class="hn-reveal" id="hn-quote-title">Good work earns <span class="hn-accent">confidence.</span></h2> -->
                <h2 class="hn-reveal" id="hn-quote-title">Good Work Earns <span class="hn-accent">Confidence.</span></h2>
            </div>
        </div>
        <?php /* single quote card, before the carousel:
        <figure class="hn-quote-card hn-reveal">
            <div class="hn-quote-mark" aria-hidden="true">“</div>
            <blockquote><?= $e($hnText) ?></blockquote>
            <figcaption class="hn-quote-person">
                <div class="hn-avatar" aria-hidden="true"><?= $e($hnInitials) ?></div>
                <div><strong><?= $e($hnQuote['name']) ?></strong><span><?= $e(implode(' · ', (array) $hnQuote['role'])) ?></span></div>
            </figcaption>
        </figure> */ ?>
        <div class="hn-reviews hn-reveal" data-autoplay="6000">
            <!-- the window clips the row; the row (ul) slides inside it -->
            <div class="hn-reviews-view">
            <ul class="hn-reviews-track" id="hnReviewsTrack" tabindex="0" aria-label="Client reviews">
                <?php foreach ($hnReviews as $hnI => $hnR): ?>
                <li class="hn-review-slide" aria-label="<?= $hnI + 1 ?> of <?= count($hnReviews) ?>">
                    <figure class="hn-quote-card">
                        <div class="hn-quote-mark" aria-hidden="true">“</div>
                        <blockquote><?= $e($hnR['text']) ?></blockquote>
                        <figcaption class="hn-quote-person">
                            <?php if ($hnR['avatar'] !== ''): ?>
                            <img class="hn-avatar" src="<?= $e(img_src($hnR['avatar'])) ?>" alt="" width="48" height="48" loading="lazy" decoding="async" />
                            <?php else: ?>
                            <div class="hn-avatar" aria-hidden="true"><?= $e($hnInit($hnR['name'])) ?></div>
                            <?php endif; ?>
                            <div><strong><?= $e($hnR['name']) ?></strong><span><?= $e($hnR['meta']) ?></span></div>
                        </figcaption>
                    </figure>
                </li>
                <?php endforeach; ?>
            </ul>
            </div>
            <?php if (count($hnReviews) > 1): ?>
            <div class="hn-reviews-nav">
                <button type="button" class="hn-reviews-arrow" data-dir="-1" aria-label="Previous review" aria-controls="hnReviewsTrack">←</button>
                <div class="hn-reviews-dots">
                    <?php foreach ($hnReviews as $hnI => $hnR): ?>
                    <button type="button" data-to="<?= $hnI ?>" aria-label="Show review <?= $hnI + 1 ?>"<?= $hnI === 0 ? ' aria-current="true"' : '' ?>></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="hn-reviews-arrow" data-dir="1" aria-label="Next review" aria-controls="hnReviewsTrack">→</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif;
unset($hnRoot, $hnReviews, $hnInit, $hnT, $hnGoogle, $hnTexts, $hnI, $hnR); ?>
