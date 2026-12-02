<?php
/* * US page : client reviews — the Melbourne page's Google reviews.
   Centred heading, a small "Excellent ★★★★★ on Google" badge, then a sliding
   row of cards: the reviewer's Google profile picture, name and date, the
   stars and their words. Three cards across on desktop, two on tablets, one
   on phones (whole cards only, as on the v2 page), with the arrows beside
   them and dots underneath. It moves on by itself and loops, with the same
   rules as the v2 portfolio carousel (landing-us.js).
   $us['reviews'] is built in page.php from the shared review data, so a
   review edited there changes here too. */
?>
<section class="section section--tint" id="reviews" aria-labelledby="h-reviews">
  <div class="wrap">
    <?= us_intro('h-reviews', $us['reviews_title']) ?>
    <p class="rating">
      <?= us_google() ?>
      <strong><?= $e($us['reviews_rating']) ?></strong>
      <span class="rating-stars" role="img" aria-label="5 out of 5 stars">★★★★★</span>
      <span><?= $e($us['reviews_rating_note']) ?></span>
    </p>
    <div class="body rail-box rail-box--mid" data-rail data-autoplay="5500">
      <ul class="rail reviews" id="reviews-rail" tabindex="0" aria-label="<?= $e($us['reviews_source']) ?>">
        <?php foreach ($us['reviews'] as $usReview): ?>
        <li>
          <div class="review-head">
            <?php if ($usReview['avatar'] !== ''): ?>
            <img class="review-avatar" src="<?= $e(img_src($usReview['avatar'])) ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
            <?php endif; ?>
            <p class="review-who"><strong><?= $e($usReview['name']) ?></strong><span><?= us_google() ?><span class="sr">Google review, </span><?= $usReview['when'] !== '' ? $e($usReview['when']) : 'Google review' ?></span></p>
          </div>
          <p class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</p>
          <blockquote><p>“<?= $e($usReview['text']) ?>”</p></blockquote>
        </li>
        <?php endforeach; unset($usReview); ?>
      </ul>
      <?= us_rail_nav('review', 'reviews-rail', 'rail-nav--over') ?>
    </div>
  </div>
</section>
