<?php
/* * US page : contact — one rounded panel: a dark side with the heading,
   the three next steps and three short promises; a white side with the form.
   Side by side on desktop, the dark part on top on phones.
   The form posts to send-contact.php as a "landing" lead with source "USA"
   (the email badge reads "Mobile App Development | USA"). landing-us.js
   checks the fields, sends it in the background and shows the thank-you
   in place; the error texts come from the form's data-* attributes. */
?>
<section class="section section--tint" id="contact" aria-labelledby="h-contact">
  <div class="wrap">
   <div class="contact">
    <div class="contact-copy">
      <h2 id="h-contact"><?= $e($us['contact_title']) ?></h2>
      <p class="lead"><?= $e($us['contact_lead']) ?></p>
      <ol class="next">
        <?php foreach ($us['contact_next'] as [$usStrong, $usText]): ?>
        <li><strong><?= $e($usStrong) ?></strong><span><?= $e($usText) ?></span></li>
        <?php endforeach; unset($usStrong, $usText); ?>
      </ol>
      <ul class="contact-trust">
        <?php foreach ($us['contact_trust'] as $usItem): ?>
        <li><?= us_icon('check') ?><?= $e($usItem) ?></li>
        <?php endforeach; unset($usItem); ?>
      </ul>
    </div>
    <!-- #book-a-call: every "book a call" button lands here, on the form
         itself (on a phone it sits below the dark panel, so #contact landed
         above it) -->
    <div class="card" id="book-a-call">
      <div id="form-area">
        <h3><?= $e($us['form_title']) ?></h3>
        <p class="form-lead"><?= $e($us['form_lead']) ?></p>
        <form id="lead-form" class="fields" action="<?= $e(asset_url('send-contact.php')) ?>" method="post" novalidate
              data-error-name="<?= $e($us['form_error_name']) ?>"
              data-error-name-short="<?= $e($us['form_error_name_short']) ?>"
              data-error-name-chars="<?= $e($us['form_error_name_chars']) ?>"
              data-error-email-empty="<?= $e($us['form_error_email_empty']) ?>"
              data-error-email="<?= $e($us['form_error_email']) ?>"
              data-error-phone-empty="<?= $e($us['form_error_phone_empty']) ?>"
              data-error-phone-chars="<?= $e($us['form_error_phone_chars']) ?>"
              data-error-phone="<?= $e($us['form_error_phone']) ?>"
              data-error-send="<?= $e($us['form_error_send']) ?>"
              data-sending="<?= $e($us['form_sending']) ?>"
              data-redirecting="<?= $e($us['form_redirecting']) ?>"
              data-preview="<?= $e($us['form_preview']) ?>"
              data-thank-you="<?= $e(page_url('thank-you')) ?>">
          <input type="hidden" name="form_type" value="landing">
          <input type="hidden" name="source" value="<?= $e($us['lead_source']) ?>">
          <input type="hidden" name="service" value="<?= $e($us['lead_service']) ?>">
          <input type="hidden" name="interest" id="interest">
          <input type="hidden" name="page_url">
          <!-- spam trap: people never see it, bots fill it in -->
          <div hidden><label>Leave this empty <input name="website_check" tabindex="-1" autocomplete="off"></label></div>
          <!-- the words sit inside each box (placeholder), as on the v2 form;
               each still has a label for screen readers, without the "*" -->
          <div class="field"><label class="sr" for="name"><?= $e(rtrim($us['form_name'], '*')) ?></label><input id="name" name="name" autocomplete="name" placeholder="<?= $e($us['form_name']) ?>" required aria-describedby="name-error"><p class="error" id="name-error"></p></div>
          <div class="pair">
            <div class="field"><label class="sr" for="phone"><?= $e(rtrim($us['form_phone'], '*')) ?></label><input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="<?= $e($us['form_phone']) ?>" required aria-describedby="phone-error"><p class="error" id="phone-error"></p></div>
            <div class="field"><label class="sr" for="email"><?= $e(rtrim($us['form_email'], '*')) ?></label><input id="email" name="email" type="email" autocomplete="email" placeholder="<?= $e($us['form_email']) ?>" required aria-describedby="email-error"><p class="error" id="email-error"></p></div>
          </div>
          <p class="picked" id="picked" hidden><strong><?= $e($us['form_picked']) ?></strong> <span id="picked-list"></span></p>
          <div class="field"><label class="sr" for="message"><?= $e($us['form_message']) ?></label><textarea id="message" name="message" maxlength="1500" placeholder="<?= $e($us['form_message']) ?>"></textarea></div>
          <button class="btn btn--pill btn--block" id="send" type="submit"><?= $e($us['form_send']) ?> <?= us_icon('arrow') ?></button>
          <p class="error" id="form-status" role="alert"></p>
          <p class="fine"><?= $e($us['form_note']) ?> <a href="<?= $e(page_url('privacy-policy')) ?>" target="_blank" rel="noopener"><?= $e($us['form_privacy']) ?></a></p>
        </form>
      </div>
      <div class="done" id="form-done" tabindex="-1" hidden>
        <span class="done-icon"><?= us_icon('check') ?></span>
        <h3><?= $e($us['form_done_title']) ?></h3>
        <p><?= $e($us['form_done_text']) ?></p>
      </div>
    </div>
   </div>
  </div>
</section>
