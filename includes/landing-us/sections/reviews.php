<?php
/* * US page : client reviews — the Melbourne page's Google reviews, each on
   /home-new/'s "Client perspective" quote card: a big orange quote mark,
   the words in large type, then the reviewer — their Google picture (or
   their initials on a navy disc, as home-new), name and "Google review ·
   when". One card at a time, the arrows and dots under it; it moves on by
   itself and loops, with the same rules as the v2 portfolio carousel
   (landing-us.js). (The "Excellent ★★★★★ on Google" badge and the stars on
   each card were removed to match home-new.)
   $us['reviews'] is built in page.php from the shared review data, so a
   review edited there changes here too. */
?>
<section class="section section--light" id="reviews" aria-labelledby="h-reviews">
  <div class="wrap">
    <?= us_intro('h-reviews', $us['reviews_title']) ?>
    <div class="body rail-box rail-box--mid" data-rail data-autoplay="5500">
      <ul class="rail reviews" id="reviews-rail" tabindex="0" aria-label="<?= $e($us['reviews_source']) ?>">
        <?php foreach ($us['reviews'] as $usReview): ?>
        <li>
          <figure class="review">
            <span class="quote-mark" aria-hidden="true">“</span>
            <blockquote><p><?= $e($usReview['text']) ?></p></blockquote>
            <figcaption class="review-person">
              <?php if ($usReview['avatar'] !== ''): ?>
              <img class="review-avatar" src="<?= $e(img_src($usReview['avatar'])) ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
              <?php else: ?>
              <span class="review-avatar review-avatar--initials" aria-hidden="true"><?= $e(implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($usReview['name'])), 0, 2)))) ?></span>
              <?php endif; ?>
              <span class="review-who"><strong><?= $e($usReview['name']) ?></strong><span><?= $e(implode(' · ', array_filter(['Google review', $usReview['when']]))) ?></span></span>
            </figcaption>
          </figure>
        </li>
        <?php endforeach; unset($usReview); ?>
      </ul>
      <?= us_rail_nav('review', 'reviews-rail', 'rail-nav--over') ?>
    </div>
  </div>
</section>
