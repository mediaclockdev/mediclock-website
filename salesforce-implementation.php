<?php
/* ============================================================
   * Salesforce Implementation & Consulting — /salesforce-implementation/
   Built from the "salesforce" design, using only sections the site already
   has where one fits: the CRM page's hero and tools strip, home-new's
   overview, about band, "What we do", "Our process" and enquiry band, and
   the site's shared FAQ. The design's clouds, "Built for responsible
   growth" and "Honest platform guidance" are the platform sections
   (includes/sections/platform/, shared with the Zoho page), so every
   section of the design is here and no two sections move the same way.

   The site header and footer are the shared ones.
   Content lives in data/salesforce/salesforce.php.
   ============================================================ */
$sf = require __DIR__ . '/data/salesforce/salesforce.php';

/* Until the page is approved ('live' => false in data/salesforce/salesforce.php)
   it is shown only at the test address /salesforce-test/ (salesforce-test.php
   sets $sf_test); /salesforce-implementation/ itself answers 404 */
$sf_test = !empty($sf_test);
if (!$sf_test && empty($sf['live'])) {
    include __DIR__ . '/404.php';
    exit;
}

$page_title       = 'Salesforce Implementation & Consulting Australia | Media Clock';
$page_description = 'Salesforce implementation, customisation, integration, data migration and Agentforce for Australian businesses, architected to scale.';
$page_canonical   = 'https://mediaclock.com.au/salesforce-implementation/';
$page_og_title    = 'Salesforce Implementation & Consulting | Media Clock';
$page_og_desc     = $page_description;
// $page_og_image    = 'https://mediaclock.com.au/assets/images/pages/salesforce/hero.webp';
$page_og_image    = 'https://mediaclock.com.au/assets/images/pages/salesforce/hero-desk.webp';
$page_og_type     = 'website';
// $page_css         = ['home-new', 'crm'];   // crm.css: the hero's tint and the tools strip
// platform.css: the clouds, value and right-fit sections
$page_css         = ['home-new', 'crm', 'platform'];
$page_css_late    = ['quote-modal'];       // speed: the popup's styles load after first paint
$page_css_inline  = true;                  // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $sf['hero']['image'],
    'srcset' => [[$sf['hero']['image_sm'], 960], [$sf['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
// $page_js          = 'home-new';
$page_js          = ['home-new', 'platform'];   // platform.js: the clouds panels
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* test address (/salesforce-test/): keep it out of Google, and point no
   canonical at /salesforce-implementation/ while that still answers 404 */
if ($sf_test) {
    $page_robots    = 'noindex, nofollow';
    $page_canonical = '';
}

/* * Structured data: the service, its FAQ and the breadcrumb trail
   (Home > CRM Implementation & Integration > Salesforce Implementation) */
$sfFaqSchema = [];
foreach ($sf['faq']['items'] as $sfFaq) {
    $sfFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $sfFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $sfFaq['answer']],
    ];
}
$sfUrl = 'https://mediaclock.com.au/salesforce-implementation/';
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'Salesforce Implementation & Consulting',
            'serviceType' => 'Salesforce implementation',
            'description' => $page_description,
            'url'         => $sfUrl,
            'areaServed'  => 'AU',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Media Clock',
                'url'   => 'https://mediaclock.com.au/',
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'Salesforce services',
                'itemListElement' => array_map(
                    fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $sf['services']['items']
                ),
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $sfFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'CRM Implementation & Integration', 'item' => 'https://mediaclock.com.au/crm-implementation/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Salesforce Implementation', 'item' => $sfUrl],
            ],
        ],
    ],
];
unset($sfFaq, $sfFaqSchema, $sfUrl);

include 'includes/layout/header.php';
?>
<div class="hn-page crm-page salesforce-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
// Order as in the design; the bands alternate dark / light: hero + capabilities
// strip (dark), overview (light), our approach (dark), what we do (light),
// Salesforce clouds (dark), our process (light), responsible growth (dark),
// right fit (light), FAQ (dark), enquiry (light), footer (dark)

// * Hero and the "Salesforce capabilities" strip — the CRM page's, with this page's copy
$crm = ['hero' => $sf['hero'], 'tools' => $sf['tools']];
include 'includes/sections/crm/hero.php';
include 'includes/sections/crm/tools.php';
unset($crm);

// * Overview — home-new overview (the design's "Overview")
$hn_overview = $sf['overview'];
include 'includes/sections/home-new/overview.php';

// * Our approach — home-new about band (the design's three principles)
$hn_about = $sf['approach'];
include 'includes/sections/home-new/about.php';

// * What we do — the service pages' roadmap design (17 Dec; was home-new "What we do")
// $hn_services = $sf['services'];
// include 'includes/sections/home-new/services.php';
$pf_services = $sf['services'];
include 'includes/sections/platform/services.php';

// * Salesforce clouds — platform picture panels
// (was home-new "What we do" a second time; a page uses each section once)
// $hn_services = $sf['clouds'];
// include 'includes/sections/home-new/services.php';
unset($hn_services);
$pf_clouds = $sf['clouds'];
include 'includes/sections/platform/clouds.php';

// * Our process — home-new "Our process"
$hn_process = $sf['process'];
include 'includes/sections/home-new/process.php';

// * Built for responsible growth — platform value columns
$pf_value = $sf['value'];
include 'includes/sections/platform/value.php';

// * Honest platform guidance — platform "right fit"
$pf_fit = $sf['fit'];
include 'includes/sections/platform/fit.php';

// * FAQ — the site's shared FAQ component, dark here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $sf['faq']['eyebrow'];
$faq_title   = $sf['faq']['title'];
$faq_lead    = $sf['faq']['lead'];
$faq_items   = $sf['faq']['items'];
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Get started — home-new enquiry band
$hn_contact = $sf['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'Salesforce implementation page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
