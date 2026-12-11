<?php
/* ============================================================
   * Homepage (new design) — test URL /home-new/
   LIVE since 11 Dec 2026: index.php now shows this design at /.
   This page stays as the place to try changes first (noindex, so it never
   competes with / in search); once approved, copy them into index.php.
   Both pages load the same sections (includes/sections/home-new/), data
   (data/home-new/home.php), CSS and JS: an edit there shows on / at once.
   To try a section change here only, copy the file (e.g. hero-test.php),
   include the copy below, and swap it in on index.php when approved.
   (was: "Will replace index.php once approved … delete this file")

   The site header and footer are the shared ones; only the body is new.
   Everything on the page is namespaced .hn- (assets/css/home-new.css)
   so it cannot collide with main.css or Bootstrap.
   Content lives in data/home-new/home.php.
   ============================================================ */
$page_title       = 'Media Clock | Bespoke Apps, Web & Digital Growth';
$page_description = 'Media Clock designs and develops purposeful mobile apps, web platforms and digital experiences for Australian businesses.';
$page_robots      = 'noindex, nofollow';
// $page_css         = ['home-new', 'quote-modal'];
$page_css         = ['home-new'];
$page_css_late    = ['quote-modal']; // speed: the popup's styles load after first paint
$page_css_inline  = true;            // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = 'pages/home-new/hero/globe-poster-1280.webp'; // speed: hero picture starts loading first
$page_js          = 'home-new';
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php) */
$page_delay_tags  = true;
include 'includes/layout/header.php';

$hn =require __DIR__ . '/data/home-new/home.php';
?>
<div class="hn-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
?>
<main id="main"><?php // the page's main landmark (accessibility: screen readers jump here)
include 'includes/sections/home-new/hero.php';
include 'includes/sections/home-new/clients.php';   // client logos sliding past (as on the US ad page)
include 'includes/sections/home-new/work.php';
include 'includes/sections/home-new/about.php';
include 'includes/sections/home-new/services.php';
include 'includes/sections/home-new/process.php';
include 'includes/sections/home-new/testimonial.php';
include 'includes/sections/home-new/contact.php';
?></main><?php

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'our homepage';
$quote_title   = 'Tell Us About Your Project'; /* Title Case like the rest of this page (tester feedback); the shared default is 'Tell us about your project' */
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';