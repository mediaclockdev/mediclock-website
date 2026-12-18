<?php
/* ============================================================
   * Google AppSheet Development — /google-appsheet-development/
   Built from the "appsheet" design with the sections the Zoho, Salesforce
   and CRM pages use, so it matches them; four sections are its own, in
   includes/sections/platform/: reasons.php (Why AppSheet), usecases.php
   (What you can build), service-grid.php (Core AppSheet services) and
   integrations.php (the cards). Which design
   section is which: data/appsheet/appsheet.php.

   Until approved ('live' => false there) the page works at this address
   but is kept out of Google (noindex, no canonical), out of the sitemap,
   and is not linked from the menu or footer.

   The site header and footer are the shared ones.
   ============================================================ */
$as = require __DIR__ . '/data/appsheet/appsheet.php';

$page_title       = 'Google AppSheet Development | Media Clock';
$page_description = 'Google AppSheet development and consulting by Media Clock. Turn spreadsheets into practical business applications and automate everyday workflows.';
$page_canonical   = 'https://mediaclock.com.au/google-appsheet-development/';
$page_og_title    = $page_title;
$page_og_desc     = $page_description;
$page_og_image    = 'https://mediaclock.com.au/assets/images/' . $as['hero']['image'];
$page_og_type     = 'website';
// crm.css: the hero's tint, strip and before/after rows; platform.css: the platform sections
$page_css         = ['home-new', 'crm', 'platform'];
$page_css_late    = ['quote-modal'];       // speed: the popup's styles load after first paint
$page_css_inline  = true;                  // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $as['hero']['image'],
    'srcset' => [[$as['hero']['image_sm'], 960], [$as['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
$page_js          = ['home-new', 'platform'];   // platform.js: the "What you can build" rows
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* not approved yet: keep it out of Google, and point no canonical at it */
if (empty($as['live'])) {
    $page_robots    = 'noindex, nofollow';
    $page_canonical = '';
}

/* * Structured data: the service, its FAQ and the breadcrumb trail
   (Home > Google AppSheet Development) */
$asFaqSchema = [];
foreach ($as['faq']['items'] as $asFaq) {
    $asFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $asFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $asFaq['answer']],
    ];
}
$asUrl = 'https://mediaclock.com.au/google-appsheet-development/';
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'Google AppSheet Development',
            'serviceType' => 'Google AppSheet development',
            'description' => $page_description,
            'url'         => $asUrl,
            'areaServed'  => 'AU',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Media Clock',
                'url'   => 'https://mediaclock.com.au/',
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'AppSheet services',
                'itemListElement' => array_map(
                    fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $as['services']['items']
                ),
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $asFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Google AppSheet Development', 'item' => $asUrl],
            ],
        ],
    ],
];
unset($asFaq, $asFaqSchema, $asUrl);

include 'includes/layout/header.php';
?>
<div class="hn-page crm-page appsheet-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
// Order as in the design; the bands alternate dark / light: hero + strip
// (dark), why AppSheet (light), before vs. after (dark), what you can build
// (light), core services (dark), delivery process (light), integrations
// (dark), why Media Clock (light), FAQ (dark), enquiry (light), footer (dark)

// * Hero and the "Built for" strip — the CRM page's, with this page's copy
$crm = ['hero' => $as['hero'], 'tools' => $as['tools'], 'transformation' => $as['transformation']];
include 'includes/sections/crm/hero.php';
include 'includes/sections/crm/tools.php';

// * Why AppSheet — heading beside numbered reasons, as in the design
// was: the platform value columns
// $pf_value = $as['why'];
// include 'includes/sections/platform/value.php';
$pf_reasons = $as['why'];
include 'includes/sections/platform/reasons.php';

// * Before vs. after — the CRM page's rows, on a dark band
include 'includes/sections/crm/transformation.php';
unset($crm);

// * What you can build — ruled rows with the chosen row's picture, as in the design
// was: the service pages' numbered list
// $pf_services = $as['uses'];
// include 'includes/sections/platform/services.php';
$pf_usecases = $as['uses'];
include 'includes/sections/platform/usecases.php';

// * Core AppSheet services — two across with thin lines, as in the design
// was: the platform picture panels (they also need 'image' and 'alt' per item)
// $pf_clouds = $as['services'];
// include 'includes/sections/platform/clouds.php';
$pf_service_grid = $as['services'];
include 'includes/sections/platform/service-grid.php';

// * Delivery process — home-new "Our process"
$hn_process = $as['process'];
include 'includes/sections/home-new/process.php';

// * Data sources & integrations — platform integration cards
$pf_integrations = $as['integrations'];
include 'includes/sections/platform/integrations.php';

// * Why Media Clock — home-new overview
$hn_overview = $as['overview'];
include 'includes/sections/home-new/overview.php';

// * FAQ — the site's shared FAQ component, dark here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $as['faq']['eyebrow'];
$faq_title   = $as['faq']['title'];
$faq_lead    = $as['faq']['lead'];
$faq_items   = $as['faq']['items'];
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Let's talk AppSheet — home-new enquiry band
$hn_contact = $as['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'Google AppSheet development page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
