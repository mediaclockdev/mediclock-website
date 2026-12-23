<?php
/* ============================================================
   * Custom Software Development — /custom-software-development/
   Built from the "custom software development" design, using only
   sections the site already has (no new design), as the Zoho and
   Salesforce pages are: the CRM page's hero, home-new's overview, "What we
   do", "Our process", ecosystem, projects, about band and enquiry band,
   the platform value columns and picture panels, and the site's shared
   FAQ. Which design section is which: data/custom-software/custom-software.php.

   Public since 23 Dec 2026: in Google, the sitemap and the Services menu.
   'live' => false there hides it from Google again (noindex, no canonical);
   then take it out of sitemap.xml and data/shared/services.php as well.

   Not the Melbourne / Perth advertisement pages
   (custom-software-development-melbourne.php / -perth.php), which stay as
   they are. The site header and footer are the shared ones.
   ============================================================ */
$cs = require __DIR__ . '/data/custom-software/custom-software.php';

$page_title       = 'Custom Software Development Australia | Media Clock';
$page_description = 'Custom software development for Australian businesses: web applications, mobile apps, portals, internal tools, platforms and integrations built around how you work.';
$page_canonical   = 'https://mediaclock.com.au/custom-software-development/';
$page_og_title    = 'Custom Software Development | Media Clock';
$page_og_desc     = $page_description;
$page_og_image    = 'https://mediaclock.com.au/assets/images/' . $cs['hero']['image'];
$page_og_type     = 'website';
// crm.css: the hero's tint; platform.css: the value columns and picture panels
$page_css         = ['home-new', 'crm', 'platform'];
$page_css_late    = ['quote-modal'];       // speed: the popup's styles load after first paint
$page_css_inline  = true;                  // speed: main + page CSS written into the page (layout/header.php)
$page_preload_image = [ // speed: hero picture starts loading first (same sizes as the <img>)
    'src'    => $cs['hero']['image'],
    'srcset' => [[$cs['hero']['image_sm'], 960], [$cs['hero']['image'], 1920]],
    'sizes'  => '100vw',
];
$page_js          = ['home-new', 'platform'];   // platform.js: the engagement panels
$page_fonts       = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap';
/* speed: tracking tags wait for the first scroll/tap (see layout/header.php), as on the homepage */
$page_delay_tags  = true;

/* not approved yet: keep it out of Google, and point no canonical at it */
if (empty($cs['live'])) {
    $page_robots    = 'noindex, nofollow';
    $page_canonical = '';
}

/* * Structured data: the service, its FAQ and the breadcrumb trail
   (Home > Custom Software Development) */
$csFaqSchema = [];
foreach ($cs['faq']['items'] as $csFaq) {
    $csFaqSchema[] = [
        '@type'          => 'Question',
        'name'           => $csFaq['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $csFaq['answer']],
    ];
}
$csUrl = 'https://mediaclock.com.au/custom-software-development/';
$page_schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'Service',
            'name'        => 'Custom Software Development',
            'serviceType' => 'Custom software development',
            'description' => $page_description,
            'url'         => $csUrl,
            'areaServed'  => 'AU',
            'provider'    => [
                '@type' => 'Organization',
                'name'  => 'Media Clock',
                'url'   => 'https://mediaclock.com.au/',
            ],
            'hasOfferCatalog' => [
                '@type'           => 'OfferCatalog',
                'name'            => 'Custom software services',
                'itemListElement' => array_map(
                    fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['title']]],
                    $cs['services']['items']
                ),
            ],
        ],
        [
            '@type'      => 'FAQPage',
            'mainEntity' => $csFaqSchema,
        ],
        [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mediaclock.com.au/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Custom Software Development', 'item' => $csUrl],
            ],
        ],
    ],
];
unset($csFaq, $csFaqSchema, $csUrl);

include 'includes/layout/header.php';
?>
<div class="hn-page crm-page cs-page">
    <!-- reveal-on-scroll only hides content once JS is known to be running -->
    <script>
    document.documentElement.classList.add('hn-js');
    </script>
    <!-- scroll progress bar along the top of the window -->
    <div class="hn-progress" aria-hidden="true"></div>
    <?php
// The design's own order (23 Dec), and the bands strictly alternate dark /
// light, no two neighbours alike: hero (dark), overview (light), why custom
// (dark), selected work (light), what we build (dark), our process (light),
// tech stack (dark), case studies (light), why Media Clock (dark), engagement
// models (light), FAQ (dark), enquiry (light), footer (dark).

// * Hero — the CRM page's, with this page's copy (no tools strip: the design has none)
$crm = ['hero' => $cs['hero']];
include 'includes/sections/crm/hero.php';
unset($crm);

// * Overview — home-new overview
$hn_overview = $cs['overview'];
include 'includes/sections/home-new/overview.php';

// * Why custom — platform reasons
// 23 Dec: heading left and the four reasons listed on the right, as in the
// design (was four columns)
// $pf_value = $cs['why'];
// include 'includes/sections/platform/value.php';
$pf_reasons = $cs['why'];
include 'includes/sections/platform/reasons.php';

// * Selected work — three project cards, as in the design (23 Dec)
$pf_selected = $cs['selected'];
include 'includes/sections/platform/selected.php';

// * What we build — heading and six ticked boxes, as in the design
//   (23 Dec; was the service pages' roadmap design, before that home-new "What we do")
// $hn_services = $cs['services'];
// include 'includes/sections/home-new/services.php';
// unset($hn_services);
// $pf_services = $cs['services'];
// include 'includes/sections/platform/services.php';
$pf_solutions = $cs['services'];
include 'includes/sections/platform/solutions.php';

// * Our process — home-new "Our process"
$hn_process = $cs['process'];
include 'includes/sections/home-new/process.php';

// * Tech stack — five cards, each layer's tools as tags, as in the design
//   (23 Dec; was home-new ecosystem)
// $hn_ecosystem = $cs['stack'];
// include 'includes/sections/home-new/ecosystem.php';
$pf_stack = $cs['stack'];
include 'includes/sections/platform/techstack.php';

// * Featured case studies — three cards, as in the design (23 Dec; was
//   home-new projects, with the homepage's real projects)
// $hn_work = $cs['work'] + ['items' => (require __DIR__ . '/data/home-new/home.php')['work']];
// include 'includes/sections/home-new/work.php';
// unset($hn_work);
$pf_cases = $cs['work'];
include 'includes/sections/platform/cases.php';

// * Why Media Clock — home-new about band
$hn_about = $cs['about'];
include 'includes/sections/home-new/about.php';

// * Engagement models — rows, picture left and text right, as in the design
//   (18 Dec; was the platform picture panels)
// $pf_clouds = $cs['engagement'];
// include 'includes/sections/platform/clouds.php';
$pf_engagement = $cs['engagement'];
include 'includes/sections/platform/engagement.php';

// * FAQ — the site's shared FAQ component, dark here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $cs['faq']['eyebrow'];
$faq_title   = $cs['faq']['title'];
$faq_lead    = $cs['faq']['lead'];
$faq_items   = $cs['faq']['items'];
$faq_theme   = 'dark';
include 'includes/components/faq.php';

// * Start a conversation — home-new enquiry band
$hn_contact = $cs['contact'];
include 'includes/sections/home-new/contact.php';

// * Quote popup — the header's "Get a Quote" (and any .contactBtn) opens it in place
$quote_context = 'Custom software development page';
$quote_title   = 'Tell Us About Your Project';
include 'includes/components/quote-modal.php';
?>
</div>
<?php
include 'includes/layout/footer.php';
