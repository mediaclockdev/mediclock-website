<?php
/* * US page : what happens if… — the designer's chat cards on the light band.
   Each card is a short chat with the Media Clock team: a header with the
   topic, the visitor's question in a navy bubble on the right, then our
   answer in an orange bubble on the left, signed "✓ Media Clock".
   As a card comes on screen the question pops in, three dots show the
   team typing, then the answer arrives (landing-us.js adds .reveal /
   .is-in; the look is in landing-us.css). Without the script, or with
   reduced motion, the whole chat is simply there and the dots never show.
   Three across on desktop; one under another, centred, below 900px. */
?>
<section class="section section--light" aria-labelledby="h-whatif">
  <div class="wrap">
    <?= us_intro('h-whatif', $us['whatif_title']) ?>
    <ul class="whatif body">
      <?php foreach ($us['whatif'] as $usItem): ?>
      <li class="whatif-chat">
        <div class="chat-top">
          <span class="chat-icon" aria-hidden="true"><?= us_icon($usItem['icon']) ?></span>
          <p><strong><?= $e($usItem['topic']) ?></strong><span><?= $e($us['whatif_team']) ?></span></p>
        </div>
        <p class="bubble bubble--q"><span><?= $e($us['whatif_ask']) ?></span> <?= $e($usItem['if']) ?>?</p>
        <div class="chat-reply">
          <span class="chat-typing" aria-hidden="true"><i></i><i></i><i></i></span>
          <div class="bubble bubble--a">
            <h3><?= $e($usItem['title']) ?></h3>
            <p><?= $e($usItem['text']) ?></p>
          </div>
        </div>
        <p class="chat-seen" aria-hidden="true"><?= us_icon('check') ?><?= $e($us['whatif_sign']) ?></p>
      </li>
      <?php endforeach; unset($usItem); ?>
    </ul>
  </div>
</section>
