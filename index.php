<?php
// was (SEO update, 17 Dec): $page_title       = 'Best Mobile App & Website Development service in Australia';
$page_title       = 'Custom Software, Mobile App, CRM & AI Solutions | Media Clock';
// was (SEO update, 17 Dec): $page_description = 'Media Clock scopes, designs and develops mobile apps, web apps, websites and bespoke software for Australian businesses. Book a free consultation.';
$page_description = 'Media Clock delivers custom software development, mobile app development, CRM implementation and integration, and AI solutions to help Australian businesses work smarter and grow.';
// $page_css         = 'home';
// $page_js          = 'home';
/* the new design (was /home-new/, live from 11 Dec 2026). The old homepage
   is in backup/home-original/ (and git tag home-v1-backup).
   /home-new/ stays as the place to try changes first (noindex there).
   Title, description, canonical and schema are the old homepage's, kept
   as they were so Google sees the same page details. */
// $page_css         = ['home-new', 'quote-modal'];
$page_css         = ['home-new'];
$page_css_late    = ['quote-modal']; // speed: the popup's styles load after first paint
$page_css_inline  = true;            // speed: main + page CSS written into the page (layout/header.php)
// $page_preload_image = 'pages/home-new/hero/globe-poster-1280.webp'; // speed: hero picture starts loading first
// (off while the hero is the 3D background, which has no picture: put it back with 'hero_3d' => false)
$page_js          = 'home-new';
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php) */
$page_delay_tags  = true;
// The one official URL for the homepage, so /index.php, ?utm=… and spam
// query-string links (e.g. /?shop/items/…) all count as this page in Google
$page_canonical   = 'https://mediaclock.com.au/';

// * Structured data (schema.org) — who Media Clock is, for Google and the
// Schema validator. Contact details come from data/shared/contact.php, the
// same place the footer reads them, so they never drift apart.
require_once __DIR__ . '/includes/img.php';
$siteUrl  = 'https://mediaclock.com.au';
$intlTel  = fn(string $which) => '+61' . ltrim(mc_contact()[$which]['tel'], '0');
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'        => 'ProfessionalService',
            '@id'          => $siteUrl . '/#organization',
            'name'         => 'Media Clock',
            'legalName'    => 'Media Clock Pty Ltd',
            'url'          => $siteUrl . '/',
            // Google needs a logo of at least 112x112, so the square clock
            // icon (192x192) is the logo; the wide wordmark goes in image
            'logo'         => $siteUrl . '/assets/images/favicon-192.webp',
            'image'        => $siteUrl . '/assets/images/logo-dark.png',
            'description'  => $page_description,
            'foundingDate' => '2017',
            'taxID'        => '65 617 380 006', // ABN
            'email'        => mc_contact()['email'],
            'telephone'    => $intlTel('dialer'),
            'address'      => [
                '@type'           => 'PostalAddress',
                // written as on contact-us.php, so the address reads the same everywhere
                'streetAddress'   => '392 A St Kilda Road',
                'addressLocality' => 'St Kilda',
                'addressRegion'   => 'VIC',
                'postalCode'      => '3182',
                'addressCountry'  => 'AU',
            ],
            'contactPoint' => [
                '@type'             => 'ContactPoint',
                'contactType'       => 'sales',
                'telephone'         => $intlTel('dialer'),
                'email'             => mc_contact()['email'],
                'areaServed'        => 'AU',
                'availableLanguage' => 'English',
            ],
            'areaServed'   => ['@type' => 'Country', 'name' => 'Australia'],
            'knowsAbout'   => [
                'Mobile app development',
                'Web application development',
                'Website development',
                'UI/UX design',
                'Ecommerce website design',
                'Custom software development',
                'Digital marketing',
            ],
            'sameAs'       => [
                'https://www.facebook.com/mediaclock.com.au/',
                'https://www.linkedin.com/company/mediaclock/',
                'https://www.instagram.com/media_clock_/',
            ],
        ],
        [
            '@type'      => 'WebSite',
            '@id'        => $siteUrl . '/#website',
            'url'        => $siteUrl . '/',
            'name'       => 'Media Clock',
            'inLanguage' => 'en-AU',
            'publisher'  => ['@id' => $siteUrl . '/#organization'],
        ],
        [
            '@type'       => 'WebPage',
            '@id'         => $page_canonical . '#webpage',
            'url'         => $page_canonical,
            'name'        => $page_title,
            'description' => $page_description,
            'inLanguage'  => 'en-AU',
            'isPartOf'    => ['@id' => $siteUrl . '/#website'],
            'about'       => ['@id' => $siteUrl . '/#organization'],
        ],
    ],
];
unset($siteUrl, $intlTel);

include 'includes/layout/header.php';

$hn = require __DIR__ . '/data/home-new/home.php';
?>
<div class="hn-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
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
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';

/* ---- the old homepage body, kept for reference (the full backup is in
   backup/home-original/) ----

// * Hero : three rotating slides (one-off, homepage only)
include 'includes/sections/home/hero.php';

// * Happy Clients
$logos_id    = 'clients';
$logos_title = 'Happy Clients';
$logos_theme = 'dark';
$logos_items = require __DIR__ . '/data/shared/clients.php';
include 'includes/components/logo-slider.php';

// * Intro band
$intro_text = 'Established in 2017, we have designed 100s of mobile apps and websites.';
$intro_bold = true;
include 'includes/components/intro.php';

// * One-off sections (includes/sections/home/)
include 'includes/sections/home/services.php';
include 'includes/sections/home/journey.php';

// * Why choose us
$why_us_items = [
    [
        'title' => 'Expertise & innovation',
        'text'  => 'Our team combines technical proficiency with creative thinking to deliver exceptional solutions.',
        'icon'  => 'home/why/1.svg',
        'image' => 'home/why/expertise.webp',
        'back'  => 'home/why/expertise-back.webp',
    ],
    [
        'title' => 'Cost effective solution',
        'text'  => 'Get top-notch software development services with us without breaking the bank.',
        'icon'  => 'home/why/2.svg',
        'image' => 'home/why/cost-effective.webp',
        'back'  => 'home/why/cost-effective-back.webp',
    ],
    [
        'title' => 'Customised approaches',
        'text'  => 'We tailor our services to meet your unique business needs and project goals.',
        'icon'  => 'home/why/3.svg',
        'image' => 'home/why/customised.webp',
        'back'  => 'home/why/customised-back.webp',
    ],
];
$why_us_autoplay = 0;
include 'includes/components/why-us.php';

// * Testimonials
$testimonials_title         = 'What our clients say';
$testimonials_title_visible = false;
include 'includes/components/testimonials.php';

// * Book A Free Consultation (contact section, shown open)
$contact_visible = true;
$contact_eyebrow = '';
$contact_title   = 'Book A Free Consultation';
$contact_points  = [
    'Check if the project is technically feasible.',
    'To understand needs, desire and problems to solve.',
    'Plan technology, timeline, & costs.',
];
include 'includes/components/contact.php';

// * Our Partners
$logos_id    = 'partners';
$logos_title = 'Our Partners';
$logos_theme = 'light';
$logos_items = [
    ['src' => 'partners/01.webp', 'alt' => 'Partner logo'],
    ['src' => 'partners/02.webp', 'alt' => 'Partner logo'],
    ['src' => 'partners/03.webp', 'alt' => 'Partner logo'],
    ['src' => 'partners/04.webp', 'alt' => 'Partner logo'],
    ['src' => 'partners/05.webp', 'alt' => 'Partner logo'],
    ['src' => 'partners/06.webp', 'alt' => 'Partner logo'],
];
include 'includes/components/logo-slider.php';

// include 'includes/layout/footer.php';
*/
