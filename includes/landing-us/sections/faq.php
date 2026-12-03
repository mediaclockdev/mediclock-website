<?php
/* * US page : FAQ — seven questions in one centred column, each in its own
   rounded box that opens in place (<details>: works without JavaScript and
   with the keyboard). All share name="faq", so only one is open at a time:
   opening one closes the other (older browsers: landing-us.js does it).
   The first starts open. Under the list, a link to the form. */
?>
<section class="section section--dark" id="questions" aria-labelledby="h-faq">
  <div class="wrap">
    <?= us_intro('h-faq', $us['faq_title']) ?>
    <div class="body faq">
      <?php foreach ($us['faq'] as $usI => [$usQ, $usA]): ?>
      <?= us_fold($usQ, '<p>' . $e($usA) . '</p>', $usI === 0, 'faq') ?>
      <?php endforeach; unset($usI, $usQ, $usA); ?>
    </div>
    <p class="faq-more"><?= $e($us['faq_more']) ?> <a href="#book-a-call"><?= $e($us['faq_more_cta']) ?> <?= us_icon('arrow') ?></a></p>
  </div>
</section>
