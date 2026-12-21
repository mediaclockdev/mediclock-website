<?php
/* ============================================================
   * Custom Software Development — /custom-software-development/
   Built from the "custom software development" design, using only
   sections the site already has (no new design), as the Zoho and
   Salesforce pages are: the CRM page's hero, home-new's overview, "What we
   do", "Our process", ecosystem, projects, about band and enquiry band,
   the platform value columns and picture panels, and the site's shared
   FAQ. Which design section is which: data/custom-software/custom-software.php.

   Until approved ('live' => false there) the page works at this address
   but is kept out of Google (noindex, no canonical), out of the sitemap,
   and is not linked from the menu or footer.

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
// The bands strictly alternate dark / light, no two neighbours alike (18 Dec):
// hero (dark), overview (light), why custom (dark), case studies (light),
// what we build (dark), our process (light), tech stack (dark), engagement
// models (light), why Media Clock (dark), FAQ (light), enquiry (dark, then
// the dark footer, as on the homepage).
// The case studies sit where the design has its "Selected work" (the two are
// one section here, with real projects); engagement models comes before why
// Media Clock (the design: after) so the colours alternate.

// * Hero — the CRM page's, with this page's copy (no tools strip: the design has none)
$crm = ['hero' => $cs['hero']];
include 'includes/sections/crm/hero.php';
unset($crm);

// * Overview — home-new overview
$hn_overview = $cs['overview'];
include 'includes/sections/home-new/overview.php';

// * Why custom — platform value columns (four)
$pf_value = $cs['why'];
include 'includes/sections/platform/value.php';

// * Featured case studies — home-new projects, with the homepage's real projects
$hn_work = $cs['work'] + ['items' => (require __DIR__ . '/data/home-new/home.php')['work']];
include 'includes/sections/home-new/work.php';
unset($hn_work);

// * What we build — the service pages' roadmap design (17 Dec; was home-new "What we do")
// $hn_services = $cs['services'];
// include 'includes/sections/home-new/services.php';
// unset($hn_services);
$pf_services = $cs['services'];
include 'includes/sections/platform/services.php';

// * Our process — home-new "Our process"
$hn_process = $cs['process'];
include 'includes/sections/home-new/process.php';

// * Tech stack — home-new ecosystem, each layer's tools as tags
$hn_ecosystem = $cs['stack'];
include 'includes/sections/home-new/ecosystem.php';

// * Engagement models — rows, picture left and text right, as in the design
//   (18 Dec; was the platform picture panels)
// $pf_clouds = $cs['engagement'];
// include 'includes/sections/platform/clouds.php';
$pf_engagement = $cs['engagement'];
include 'includes/sections/platform/engagement.php';

// * Why Media Clock — home-new about band
$hn_about = $cs['about'];
include 'includes/sections/home-new/about.php';

// * FAQ — the site's shared FAQ component, light here (the bands alternate)
$faq_id      = 'faq';
$faq_eyebrow = $cs['faq']['eyebrow'];
$faq_title   = $cs['faq']['title'];
$faq_lead    = $cs['faq']['lead'];
$faq_items   = $cs['faq']['items'];
// $faq_theme   = 'dark';
$faq_theme   = 'light';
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
