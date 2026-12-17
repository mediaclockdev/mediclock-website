<?php
/* ============================================================
   * Zoho Implementation & Customisation — /zoho-implementation/
   Built from the "zoho" design, using only sections the site already
   has (no new design): the CRM page's hero and tools strip, home-new's
   overview, "What we do", Zoho ecosystem, "Our process", about band and
   enquiry band, and the site's shared FAQ. The design's "Business outcomes"
   and "Honest comparison" are the platform sections
   (includes/sections/platform/, shared with the Salesforce page). Linked from the Services menu (CRM & Integration)
   and from the Zoho card on /crm-implementation/.

   The site header and footer are the shared ones.
   Content lives in data/zoho/zoho.php.
   ============================================================ */
$zoho = require __DIR__ . '/data/zoho/zoho.php';

/* Until the page is approved ('live' => false in data/zoho/zoho.php) it is
   shown only at the test address /zoho-test/ (zoho-test.php sets
   $zoho_test); /zoho-implementation/ itself answers 404 */
$zoho_test = !empty($zoho_test);
if (!$zoho_test && empty($zoho['live'])) {
    include __DIR__ . '/404.php';
    exit;
}

$page_title       = 'Zoho Implementation & Customisation Australia | Media Clock';
$page_description = 'Zoho implementation, customisation, data migration and integration for Australian businesses. One connected system for sales, finance and service.';
$page_canonical   = 'https://mediaclock.com.au/zoho-implementation/';
$page_og_title    = 'Zoho Implementation & Customisation | Media Clock';
$page_og_desc     = $page_description;
// $page_og_image    = 'https://mediaclock.com.au/assets/images/pages/zoho/hero.webp';
$page_og_image    = 'https://mediaclock.com.au/assets/images/pages/zoho/hero-desk.webp';
$page_og_type     = 'website';
// $page_css         = ['home-new', 'crm'];   // crm.css: the hero's tint and the tools strip
// platform.css: the business outcomes and right-fit sections
$page_css         = ['home-new', 'crm', 'platform'];
$page_css_late    = ['quote-modal'];       // speed: the popup's styles load after first paint
$page_css_inline  = true;                  // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $zoho['hero']['image'],
    'srcset' => [[$zoho['hero']['image_sm'], 960], [$zoho['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
// $page_js          = 'home-new';
$page_js          = ['home-new', 'platform'];   // platform.js: the What we do list
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* test address (/zoho-test/): keep it out of Google, and point no canonical
   at /zoho-implementation/ while that still answers 404 */
if ($zoho_test) {
    $page_robots    = 'noindex, nofollow';
    $page_canonical = '';
}

/* * Structured data: the service, its FAQ and the breadcrumb trail
   (Home > CRM Implementation & Integration > Zoho Implementation) */
$zohoFaqSchema = [];
foreach ($zoho['faq']['items'] as $zohoFaq) {
    $zohoFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $zohoFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $zohoFaq['answer']],
    ];
}
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'Zoho Implementation & Customisation',
            'serviceType' => 'Zoho implementation',
            'description' => $page_description,
            'url'         => $page_canonical,
            'areaServed'  => 'AU',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Media Clock',
                'url'   => 'https://mediaclock.com.au/',
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'Zoho services',
                'itemListElement' => array_map(
                    fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $zoho['services']['items']
                ),
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $zohoFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'CRM Implementation & Integration', 'item' => 'https://mediaclock.com.au/crm-implementation/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Zoho Implementation', 'item' => $page_canonical],
            ],
        ],
    ],
];
unset($zohoFaq, $zohoFaqSchema);

include 'includes/layout/header.php';
?>
<div class="hn-page crm-page zoho-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
// Order as in the design; the bands alternate dark / light: hero + apps
// strip (dark), overview (light), why Zoho (dark), what we do (light),
// Zoho ecosystem (dark), our process (light), business outcomes (dark),
// right fit (light), FAQ (dark), enquiry (light), footer (dark)

// * Hero and the "Zoho apps we work with" strip — the CRM page's, with this page's copy
$crm = ['hero' => $zoho['hero'], 'tools' => $zoho['tools']];
include 'includes/sections/crm/hero.php';
include 'includes/sections/crm/tools.php';
unset($crm);

// * Overview — home-new overview (the design's "Overview")
$hn_overview = $zoho['overview'];
include 'includes/sections/home-new/overview.php';

// * Why Zoho — home-new about band (above "What we do", as in the design)
$hn_about = $zoho['about'];
include 'includes/sections/home-new/about.php';

// * What we do — the service pages' roadmap design (17 Dec; was home-new "What we do")
// $hn_services = $zoho['services'];
// include 'includes/sections/home-new/services.php';
$pf_services = $zoho['services'];
include 'includes/sections/platform/services.php';

// * Zoho ecosystem — home-new ecosystem (the design's "Zoho ecosystem")
$hn_ecosystem = $zoho['ecosystem'];
include 'includes/sections/home-new/ecosystem.php';

// * Our process — home-new "Our process"
$hn_process = $zoho['process'];
include 'includes/sections/home-new/process.php';

// * Business outcomes — platform outcome cards
$pf_outcomes = $zoho['outcomes'];
include 'includes/sections/platform/outcomes.php';

// * Honest comparison — platform "right fit"
$pf_fit = $zoho['fit'];
include 'includes/sections/platform/fit.php';

// Why Zoho was here, after the process; it is now above "What we do"
// // * Why Zoho — home-new about band
// $hn_about = $zoho['about'];
// include 'includes/sections/home-new/about.php';

// * FAQ — the site's shared FAQ component, dark here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $zoho['faq']['eyebrow'];
$faq_title   = $zoho['faq']['title'];
$faq_lead    = $zoho['faq']['lead'];
$faq_items   = $zoho['faq']['items'];
// $faq_theme   = 'dark';
// $faq_theme   = 'light';
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Get started — home-new enquiry band
$hn_contact = $zoho['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'Zoho implementation page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
