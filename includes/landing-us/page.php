<?php
/* ============================================================
   * Overseas mobile app development ad pages — template
   Serves the US page (/mobile-app-development-usa/) and the UK page
   (/mobile-app-development-uk/): the same design, sections, stylesheet and
   script, with each country's own words and settings in its data file:
     data/landing-us/common.php   US
     data/landing-uk/common.php   UK
   Built like the v2 ad pages (one template, one file per section, all the
   words in a data file) but kept fully separate from them:
     - no AU header or footer, so no AU phone number and no AU tracking
     - its own stylesheet and script (landing-us.css / landing-us.js)
   The only shared pieces are the asset helpers in includes/img.php, the
   form handler (send-contact.php) and the Google reviews text.

     $usData = 'landing-uk';   // the data folder; leave unset for the US page
     require __DIR__ . '/includes/landing-us/page.php';
   ============================================================ */
require_once dirname(__DIR__) . '/img.php';
require_once __DIR__ . '/helpers.php';

$usRoot = dirname(__DIR__, 2);
$us = require $usRoot . '/data/' . ($usData ?? 'landing-us') . '/common.php';
unset($usData);

/* Reviews: the Melbourne page's Google reviews — reviewer names from
   data/landing/reviews.php, the shortened text from v2_reviews_excerpt
   (same order). A review is skipped if either half is missing. */
$usNames = require $usRoot . '/data/landing/reviews.php';
$usTexts = (require $usRoot . '/data/landing-v2/common.php')['v2_reviews_excerpt'] ?? [];
$us['reviews'] = [];
foreach ($us['reviews_order'] as $usI) {
    if (isset($usNames[$usI]['name'], $usTexts[$usI])) {
        $us['reviews'][] = [
            'name'   => ucwords($usNames[$usI]['name']),
            'text'   => $usTexts[$usI],
            /* the reviewer's own Google profile picture, and how long ago */
            'avatar' => $usNames[$usI]['avatar'] ?? '',
            'when'   => $usNames[$usI]['when'] ?? '',
        ];
    }
}
unset($usRoot, $usNames, $usTexts, $usI);

$e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

/* * SEO: full live URLs for the canonical, the social card and the schema */
$usSite      = rtrim($us['site_url'], '/');
$usCanonical = $usSite . '/' . $us['slug'] . '/';
$usOgImage   = $usSite . '/assets/images/' . $us['og_image'];

/* Structured data: who we are, what this page offers (to the country in
   'area_served'), and the
   FAQ — every answer is the same text the visitor sees on the page. */
$usFaq = [];
foreach ($us['faq'] as [$usQ, $usA]) {
    $usFaq[] = ['@type' => 'Question', 'name' => $usQ, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $usA]];
}
$usSchema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'     => 'Organization',
            '@id'       => $usSite . '/#organization',
            'name'      => 'Media Clock',
            'legalName' => $us['footer_company'],
            'url'       => $usSite . '/',
            'logo'      => $usSite . '/assets/images/logo-dark.png',
            'email'     => mc_contact()['email'],
            'address'   => ['@type' => 'PostalAddress', 'addressCountry' => 'AU'],
        ],
        [
            '@type'       => 'Service',
            '@id'         => $usCanonical . '#service',
            'name'        => 'Mobile app development',
            'serviceType' => 'Mobile app development',
            'description' => $us['description'],
            'provider'    => ['@id' => $usSite . '/#organization'],
            'areaServed'  => ['@type' => 'Country', 'name' => $us['area_served']],
            'url'         => $usCanonical,
        ],
        [
            '@type'       => 'WebPage',
            '@id'         => $usCanonical,
            'url'         => $usCanonical,
            'name'        => $us['title'],
            'description' => $us['description'],
            'inLanguage'  => $us['lang'],
            'isPartOf'    => ['@type' => 'WebSite', 'name' => 'Media Clock', 'url' => $usSite . '/'],
            'about'       => ['@id' => $usCanonical . '#service'],
            'primaryImageOfPage' => $usOgImage,
        ],
        ['@type' => 'FAQPage', '@id' => $usCanonical . '#faq', 'mainEntity' => $usFaq],
    ],
];
unset($usFaq, $usQ, $usA);
?>
<!doctype html>
<html lang="<?= $e($us['lang']) ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($us['title']) ?></title>
    <meta name="description" content="<?= $e($us['description']) ?>">
    <!-- search: see 'robots' in data/landing-us/common.php -->
    <meta name="robots" content="<?= $e($us['robots']) ?>">
    <link rel="canonical" href="<?= $e($usCanonical) ?>">
    <!-- favicon: the same icon set as the rest of the site -->
    <link rel="icon" type="image/webp" sizes="32x32" href="<?= $e(img_src('favicon-32.webp')) ?>">
    <link rel="icon" type="image/webp" sizes="192x192" href="<?= $e(img_src('favicon-192.webp')) ?>">
    <link rel="apple-touch-icon" href="<?= $e(img_src('apple-touch-icon.webp')) ?>">
    <meta name="theme-color" content="#192b33">
    <!-- social card -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Media Clock">
    <meta property="og:locale" content="<?= $e($us['og_locale']) ?>">
    <meta property="og:title" content="<?= $e($us['og_title']) ?>">
    <meta property="og:description" content="<?= $e($us['og_desc']) ?>">
    <meta property="og:url" content="<?= $e($usCanonical) ?>">
    <meta property="og:image" content="<?= $e($usOgImage) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= $e($us['og_image_alt']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $e($us['og_title']) ?>">
    <meta name="twitter:description" content="<?= $e($us['og_desc']) ?>">
    <meta name="twitter:image" content="<?= $e($usOgImage) ?>">
    <meta name="twitter:image:alt" content="<?= $e($us['og_image_alt']) ?>">
    <script type="application/ld+json">
    <?= json_encode($usSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
    <!-- assets/css/scroll-stack.css + assets/js/scroll-stack.js (the reusable
         stacking cards) are no longer used here: the process is now the road.
         Load both again, before this page's own files, to bring them back. -->
    <link rel="stylesheet" href="<?= $e(asset_url('assets/css/landing-us.css')) ?>">
    <!-- the hero picture is the page's largest paint: fetch it early -->
    <link rel="preload" as="image" href="<?= $e(img_src($us['hero_bg'])) ?>" fetchpriority="high">
    <!-- AD TRACKING: paste this country's Google or Meta tag here.
     A successful form sends the dataLayer event in 'lead_event'
     ("us_app_lead" on the US page, "uk_app_lead" on the UK page).
     The AU ad pages' tags (includes/landing/header.php) are not loaded here. -->
    <?php /* Google tags: the same ones, in the same place, as the Melbourne
       and Perth ad pages (includes/landing/header.php): Tag Manager, the
       Google tag G-ZS0TL9XVCJ and the site verification. Their Meta Pixel
       is not copied here. */ ?>
        <?php /* removed 17 Dec (old GTM snippet):
<!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-WTQJKQL7');</script>
        <!-- End Google Tag Manager -->
*/ ?>
        <!-- Google Tag Manager -->
        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WTQJKQL7"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date()); </script>
         
         
        <?php /* removed 17 Dec (gtag.js G-ZS0TL9XVCJ, now loaded through GTM):
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZS0TL9XVCJ"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-ZS0TL9XVCJ'); </script>
*/ ?>
         
         
        <meta name="google-site-verification" content="H0HJjZ_uq-KFAKhilx8xKqBZ61Si_mV-RvAJPfy0QaY" />
</head>

<body>
     <?php /* removed 17 Dec (GTM noscript):
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WTQJKQL7"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
*/ ?>
    <a class="skip" href="#main">Skip to main content</a>

    <!-- header: /home-new/'s site header, with this page's own content
         (logo and "Book a call"). Desktop: see-through over the hero, the
         light logo, then a solid dark bar once the page scrolls (landing-us.js
         adds .is-scrolled). Phones and tablets: a white bar, the dark logo. -->
    <header class="top">
        <div class="top-bar">
            <a class="brand" href="#hero"><picture>
                    <source media="(min-width: 992px)" srcset="<?= $e(img_src('logo-light.webp')) ?>" width="239" height="48">
                    <img src="<?= $e(img_src('logo-dark.png')) ?>" alt="<?= $e($us['brand']) ?>" width="261" height="36">
                </picture></a>
            <?php /* no section links in the header: an ad page keeps visitors on
                     one path, down the page to the form (the links were Reviews,
                     Our work, Services, Process, FAQ) */ ?>
            <a class="btn btn--head" href="#book-a-call"><?= $e($us['header_cta']) ?></a>
        </div>
    </header>

    <main id="main">
        <?php
foreach ([
    'hero',      /* /home-new/'s hero, "App development": picture, typed headline, figures */
    /* bands alternate dark and light, as on /home-new/ */
    'clients',   /* client logos sliding past (dark, the foot of the hero) */
    'reviews',   /* the Melbourne page's Google reviews, one large quote at a time (light) */
    'work',      /* sliding row of project images (dark) */
    'services',  /* tick-box cards; what is ticked is added to the form (light) */
    'problems',  /* "What’s holding your app back?" — three problems and the fix (dark) */
    'stages',    /* "Get support at every stage" — four stage cards (light) */
    'process',   /* the road from first call to launch, a rocket riding it (dark) */
    'whatif',    /* three chat cards (light) */
    'faq',       /* seven questions, then a link to the form (dark) */
    'contact',   /* next steps and the lead form (light) */
] as $usSection) {
    include __DIR__ . '/sections/' . $usSection . '.php';
}
unset($usSection);
?>
    </main>

    <!-- footer: laid out like the header — desktop: logo left, © in the
         middle, email and privacy right; phones: one centred stack -->
    <footer class="foot">
        <div class="wrap">
            <!-- the light logo: white "Clock" for the dark footer -->
            <a class="foot-brand" href="#hero"><img src="<?= $e(img_src('logo-light.webp')) ?>"
                    alt="<?= $e($us['brand']) ?>" width="239" height="48" loading="lazy" decoding="async"></a>
            <p class="foot-copy">© <?= date('Y') ?> <?= $e($us['footer_company']) ?></p>
            <div class="foot-links"><a href="mailto:<?= $e(mc_contact()['email']) ?>"><?= $e(mc_contact()['email']) ?></a><a
                    href="<?= $e(page_url('privacy-policy')) ?>" target="_blank"
                    rel="noopener"><?= $e($us['footer_privacy']) ?></a></div>
        </div>
    </footer>

    <!-- phone-size button: shows after the hero, hides at the form -->
    <div class="stick" id="stick"><a class="btn" href="#book-a-call"><?= $e($us['sticky_cta']) ?>
            <?= us_icon('arrow') ?></a></div>

    <script src="<?= $e(asset_url('assets/js/landing-us.js')) ?>" defer></script>
</body>

</html>