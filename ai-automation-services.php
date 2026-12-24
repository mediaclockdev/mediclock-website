<?php
/* ============================================================
   * AI Automation Services — /ai-automation-services/
   Built from the "ai" design with the sections the AppSheet, Zoho,
   Salesforce and CRM pages use, so it matches them; five sections are its
   own, in includes/sections/ai/ (styles: ai.css, script: ai.js). Which
   design section is which: data/ai-automation/ai-automation.php.

   Public since 24 Dec 2026: in the menu under Business Automation and in
   sitemap.xml. 'live' => false in the data file hides it from Google again.

   The site header and footer are the shared ones.
   ============================================================ */
$ai = require __DIR__ . '/data/ai-automation/ai-automation.php';

$page_title       = 'AI Automation Services Australia | Media Clock';
$page_description = 'AI automation services by Media Clock. Practical AI assistants, document processing and workflow automation, built around your business and existing systems.';
$page_canonical   = 'https://mediaclock.com.au/ai-automation-services/';
$page_og_title    = $page_title;
$page_og_desc     = $page_description;
$page_og_image    = 'https://mediaclock.com.au/assets/images/' . $ai['hero']['image'];
$page_og_type     = 'website';
// crm.css: the hero and the comparison rows; platform.css: the picture panels; ai.css: this page's own sections
$page_css         = ['home-new', 'crm', 'platform', 'ai'];
$page_css_late    = ['quote-modal'];       // speed: the popup's styles load after first paint
$page_css_inline  = true;                  // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $ai['hero']['image'],
    'srcset' => [[$ai['hero']['image_sm'], 960], [$ai['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
$page_js          = ['home-new', 'platform', 'ai'];   // platform.js: the picture panels; ai.js: this page's own sections
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* hidden ('live' => false): keep it out of Google, and point no canonical at it */
if (empty($ai['live'])) {
    $page_robots    = 'noindex, nofollow';
    $page_canonical = '';
}

/* * Structured data: the service, its FAQ and the breadcrumb trail
   (Home > AI Automation Services) */
$aiFaqSchema = [];
foreach ($ai['faq']['items'] as $aiFaq) {
    $aiFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $aiFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $aiFaq['answer']],
    ];
}
$aiUrl = 'https://mediaclock.com.au/ai-automation-services/';
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'AI Automation Services',
            'serviceType' => 'AI automation',
            'description' => $page_description,
            'url'         => $aiUrl,
            'areaServed'  => 'AU',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Media Clock',
                'url'   => 'https://mediaclock.com.au/',
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'AI automation services',
                'itemListElement' => array_map(
                    fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $ai['build']['items']
                ),
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $aiFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'AI Automation Services', 'item' => $aiUrl],
            ],
        ],
    ],
];
unset($aiFaq, $aiFaqSchema, $aiUrl);

include 'includes/layout/header.php';
?>
<?php /* appsheet-page: shares that page's hero, comparison rows and enquiry notes (crm.css) */ ?>
<div class="hn-page crm-page appsheet-page ai-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
// Order as in the design; the bands alternate dark / light: hero (dark),
// overview (light), the difference (dark), what we build (light), in action
// (dark), how it works (light), technologies (dark), responsible AI (light),
// FAQ (dark), enquiry (light), footer (dark)

// * Hero — the CRM page's, with this page's copy
$crm = ['hero' => $ai['hero'], 'transformation' => $ai['transformation']];
include 'includes/sections/crm/hero.php';

// * AI automation overview
$ai_overview = $ai['overview'];
include 'includes/sections/ai/overview.php';

// * The difference — the CRM page's rows, on a dark band
include 'includes/sections/crm/transformation.php';
unset($crm);

// * What we build
$ai_build = $ai['build'];
include 'includes/sections/ai/build.php';

// * AI automation in action — platform picture panels
$pf_clouds = $ai['action'];
include 'includes/sections/platform/clouds.php';

// * How an AI workflow works — home-new "Our process", as on the homepage
//   and the other service pages (was: this page's own four-column line)
// $ai_flow = $ai['flow'];
// include 'includes/sections/ai/flow.php';
$hn_process = $ai['flow'];
include 'includes/sections/home-new/process.php';

// * AI technologies & integrations
$ai_tech = $ai['tech'];
include 'includes/sections/ai/tech.php';

// * Responsible AI
$ai_responsible = $ai['responsible'];
include 'includes/sections/ai/responsible.php';

// * FAQ — the site's shared FAQ component, dark here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $ai['faq']['eyebrow'];
$faq_title   = $ai['faq']['title'];
$faq_lead    = $ai['faq']['lead'];
$faq_items   = $ai['faq']['items'];
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Let's talk — home-new enquiry band
$hn_contact = $ai['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'AI automation services page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
