<?php
/* ============================================================
   * CRM Implementation & Integration — /crm-implementation/
   Built from the "crm-updated" design, in the same design language as
   the new homepage. Any section the site already has is reused, not
   copied: the hero, "Our process" and the enquiry band are home-new's
   (home-new.css / home-new.js), the FAQ is the site's shared component.
   crm.css / crm.js only cover the two sections no other page has (the
   platform cards and "what you get") plus the hero title and tint.

   The site header and footer are the shared ones.
   Content lives in data/crm/crm.php.
   ============================================================ */
$crm = require __DIR__ . '/data/crm/crm.php';

$page_title       = 'CRM Implementation & Integration | Zoho CRM & Salesforce | Media Clock';
$page_description = 'Zoho CRM and Salesforce implementation built around your real sales process: discovery, configuration, data migration, integrations, training and ongoing support.';
$page_canonical   = 'https://mediaclock.com.au/crm-implementation/';
$page_og_title    = 'CRM Implementation & Integration | Media Clock';
$page_og_desc     = $page_description;
$page_og_image    = 'https://mediaclock.com.au/assets/images/pages/crm/hero.webp';
$page_og_type     = 'website';
// $page_css         = ['home-new', 'crm', 'quote-modal'];
$page_css         = ['home-new', 'crm'];
$page_css_late    = ['quote-modal']; // speed: the popup's styles load after first paint
$page_css_inline  = true;            // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $crm['hero']['image'],
    'srcset' => [[$crm['hero']['image_sm'], 960], [$crm['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
$page_js          = ['home-new', 'crm'];
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* * Structured data: the service, its FAQ and the breadcrumb trail */
$crmFaqSchema = [];
foreach ($crm['faq']['items'] as $crmFaq) {
    $crmFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $crmFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $crmFaq['answer']],
    ];
}
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'CRM Implementation & Integration',
            'serviceType' => 'CRM implementation',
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
                'name'            => 'CRM platforms',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Salesforce implementation']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Zoho CRM implementation']],
                ],
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $crmFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'CRM Implementation & Integration', 'item' => $page_canonical],
            ],
        ],
    ],
];
unset($crmFaq, $crmFaqSchema);

include 'includes/layout/header.php';
?>
<div class="hn-page crm-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
include 'includes/sections/crm/hero.php';          // home-new hero, with a photo
include 'includes/sections/crm/tools.php';         // tools strip at the foot of the hero (as home-new's client logos)
// include 'includes/sections/crm/included.php';      // CRM only: what you get
include 'includes/sections/crm/transformation.php'; // CRM only: before → after (took the place of "what you get")

// * How we deliver — home-new "Our process"
$hn_process = $crm['process'];
include 'includes/sections/home-new/process.php';

/* (FAQ used to come before the platforms; it now follows them)
// * FAQ — the site's shared FAQ component
$faq_id      = 'faq';
$faq_eyebrow = $crm['faq']['eyebrow'];
$faq_title   = $crm['faq']['title'];
$faq_lead    = $crm['faq']['lead'];
$faq_items   = $crm['faq']['items'];
include 'includes/components/faq.php';
*/

// Bands alternate dark / light: hero + tools strip (dark), what you get
// (light), our process (dark), platforms (light), FAQ (dark), enquiry
// (light), footer (dark)
// (now: CRM transformation, light, in place of what you get)
include 'includes/sections/crm/platforms.php';     // CRM only: Salesforce / Zoho CRM

// * FAQ — the site's shared FAQ component, dark here
$faq_id      = 'faq';
$faq_eyebrow = $crm['faq']['eyebrow'];
$faq_title   = $crm['faq']['title'];
$faq_lead    = $crm['faq']['lead'];
$faq_items   = $crm['faq']['items'];
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Start a conversation — home-new enquiry band
$hn_contact = $crm['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'CRM implementation page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
