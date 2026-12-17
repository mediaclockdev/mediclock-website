<?php
/* reCAPTCHA v2 site key — leave empty and no widget renders */
$recaptcha_site_key = $recaptcha_site_key ?? '';

/* Per-page values — explicitly set in the page's root file before including this header.
     $page_title = '...';
     $page_description = '...';
     $page_canonical = 'https://mediaclock.com.au/slug/';   // optional <link rel="canonical">
     $page_robots    = 'noindex, follow';                   // optional <meta name="robots">
     $page_schema    = ['@context' => 'https://schema.org', …]; // optional JSON-LD structured data
     $page_css = 'service';             // -> assets/css/service.css
     $page_css = ['service', 'about'];  // several files, in order
     $page_js  = 'about';               // -> assets/js/about.js (used by footer.php)
     $page_js  = ['case-study', 'case-studies/total-inspections'];  // several files, in order
     $page_fonts = 'https://fonts.googleapis.com/css2?family=…';  // optional extra Google Fonts stylesheet
*/
$page_title = $page_title ?? 'Media Clock';
$page_description = $page_description ?? '';
$page_canonical = $page_canonical ?? '';
$page_robots    = $page_robots    ?? '';
$page_css = array_filter((array) ($page_css ?? []));
$e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
require_once dirname(__DIR__) . '/img.php';
$services = require dirname(__DIR__, 2) . '/data/shared/services.php';
/* * Nav : highlight whichever page we are on (about-us.php -> 'about-us') */
$nav_current = current_slug();
/* "Services" lights up only on a service page, never on the homepage */
$nav_service_slugs = [];
foreach ($services as $navItems) foreach ($navItems as [, $navSlug]) $nav_service_slugs[] = $navSlug;
$nav_on_service = in_array($nav_current, $nav_service_slugs, true);
/* "Blogs" covers the index and every article (blog-post.php) */
$nav_on_blog = in_array($nav_current, ['blog', 'blog-post'], true);
/* "Portfolio" covers the grid (and its test copy) and every case study */
$nav_on_portfolio = in_array($nav_current, ['portfolio', 'portfolio-new', 'case-study'], true);
unset($navItems, $navSlug);
?>
<!doctype html>
<html lang="en-AU">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <!-- * Favicon : same icon set the live site serves -->
    <link rel="icon" type="image/webp" sizes="32x32" href="<?= $e(img_src('favicon-32.webp')) ?>" />
    <link rel="icon" type="image/webp" sizes="192x192" href="<?= $e(img_src('favicon-192.webp')) ?>" />
    <link rel="apple-touch-icon" href="<?= $e(img_src('apple-touch-icon.webp')) ?>" />
    <title><?= $e($page_title) ?></title>
    <?php if ($page_description): ?>
    <meta name="description" content="<?= $e($page_description) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_keywords)): ?>
    <meta name="keywords" content="<?= $e($page_keywords) ?>" />
    <?php endif; ?>
    <?php if ($page_canonical): ?>
    <link rel="canonical" href="<?= $e($page_canonical) ?>" />
    <?php endif; ?>
    <?php if ($page_robots): ?>
    <meta name="robots" content="<?= $e($page_robots) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_schema)): ?>
    <!-- * Structured data (schema.org JSON-LD), set by the page as $page_schema -->
    <script type="application/ld+json"><?= json_encode($page_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <?php endif; ?>
    <?php if (!empty($page_og_title)): ?>
    <meta property="og:title" content="<?= $e($page_og_title) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_og_desc)): ?>
    <meta property="og:description" content="<?= $e($page_og_desc) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_canonical)): ?>
    <meta property="og:url" content="<?= $e($page_canonical) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_og_image)): ?>
    <meta property="og:image" content="<?= $e($page_og_image) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_og_type)): ?>
    <meta property="og:type" content="<?= $e($page_og_type) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_og_title)): ?>
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= $e($page_og_title) ?>" />
    <?php if (!empty($page_og_desc)): ?>
    <meta name="twitter:description" content="<?= $e($page_og_desc) ?>" />
    <?php endif; ?>
    <?php if (!empty($page_og_image)): ?>
    <meta name="twitter:image" content="<?= $e($page_og_image) ?>" />
    <?php endif; ?>
    <?php endif; ?>
    <!-- * Header : brand fonts (Poppins nav, Open Sans dropdown) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <?php /* <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet" /> */ ?>
    <?php /* Speed: the font stylesheets load without holding up the first
             paint (text shows in the fallback font for a moment, as
             display=swap already allowed); <noscript> keeps them without JS */ ?>
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" />
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" /></noscript>
    <?php if (!empty($page_fonts)): ?>
    <!-- <link href="<?= $e($page_fonts) ?>" rel="stylesheet" /> -->
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="<?= $e($page_fonts) ?>" />
    <noscript><link rel="stylesheet" href="<?= $e($page_fonts) ?>" /></noscript>
    <?php endif; ?>
    <!-- * Styles : Bootstrap first, then our own so brand rules win the cascade -->
    <?php if (!empty($page_css_inline)): ?>
    <?php /* Speed ($page_css_inline = true; homepage, home-new and CRM for now):
             nothing outside the page holds up the first paint.
             1. bootstrap-critical.css: the Bootstrap rules these pages use,
                written into the page; the full Bootstrap file then loads
                without blocking, from the same place in the cascade.
             2. main.css and the page's own CSS, written into the page, so they
                arrive with the HTML instead of costing another trip to the
                server (it is far away: ~0.6 s a trip). Same files, same order;
                they only hold data: URLs, so nothing breaks. Comments and
                spare spaces are stripped on the way (Lighthouse: minify CSS).
             3. $page_preload_image: the hero picture starts loading from here,
                before the browser has read the CSS above it. */
    $mcCssDir = dirname(__DIR__, 2) . '/assets/css/';
    $mcMinCss = static function (string $file): string {
        $css = (string) @file_get_contents($file);
        $css = preg_replace('~/\*.*?\*/~s', '', $css);          // comments
        $css = preg_replace('~\s+~', ' ', $css);                 // runs of space
        $css = preg_replace('~\s*([{};,])\s*~', '$1', $css);     // around { } ; ,
        return trim(str_replace(';}', '}', $css));
    };
    ?>
    <?php if (!empty($page_preload_image)): ?>
    <?php /* 'file.webp', or ['src' => …, 'srcset' => [[file, width], …], 'sizes' => …]
             matching the <img>, so the browser fetches the same size it will use */
    $mcPre = (array) $page_preload_image;
    $mcPreSrc = $mcPre['src'] ?? $mcPre[0];
    $mcPreSet = implode(', ', array_map(fn($s) => img_src($s[0]) . ' ' . (int) $s[1] . 'w', $mcPre['srcset'] ?? []));
    ?>
    <link rel="preload" as="image" fetchpriority="high" href="<?= $e(img_src($mcPreSrc)) ?>"<?php if ($mcPreSet): ?> imagesrcset="<?= $e($mcPreSet) ?>" imagesizes="<?= $e($mcPre['sizes'] ?? '100vw') ?>"<?php endif; ?> />
    <?php unset($mcPre, $mcPreSrc, $mcPreSet); ?>
    <?php endif; ?>
    <style><?= $mcMinCss($mcCssDir . 'bootstrap-critical.css') ?></style>
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" /></noscript>
    <style><?= $mcMinCss($mcCssDir . 'main.css') ?></style>
    <?php foreach ($page_css as $cssFile): ?>
    <style><?= $mcMinCss($mcCssDir . basename($cssFile) . '.css') ?></style>
    <?php endforeach; ?>
    <?php /* the late files ($page_css_late, below) are written in too: loaded
             late, the quote popup showed unstyled for a moment and then faded
             out on every refresh (feedback 11 Dec). It is small (~1.5 KB). */ ?>
    <?php foreach (array_filter((array) ($page_css_late ?? [])) as $cssFile): ?>
    <style><?= $mcMinCss($mcCssDir . basename($cssFile) . '.css') ?></style>
    <?php endforeach; ?>
    <?php unset($mcCssDir, $mcMinCss); ?>
    <?php else: ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= $e(asset_url('assets/css/main.css')) ?>" />
    <?php foreach ($page_css as $cssFile): ?>
    <link rel="stylesheet" href="<?= $e(asset_url('assets/css/' . $cssFile . '.css')) ?>" />
    <?php endforeach; ?>
    <?php endif; ?>
    <?php /* Speed: $page_css_late = ['quote-modal'] — styles for things that are
             not on screen at first (the quote popup), loaded without holding
             up the first paint; <noscript> keeps them without JS */ ?>
    <?php if (empty($page_css_inline)): /* (inline pages have them written in above) */ ?>
    <?php foreach (array_filter((array) ($page_css_late ?? [])) as $cssFile): ?>
    <link rel="preload" as="style" onload="this.onload=null;this.rel='stylesheet'" href="<?= $e(asset_url('assets/css/' . $cssFile . '.css')) ?>" />
    <noscript><link rel="stylesheet" href="<?= $e(asset_url('assets/css/' . $cssFile . '.css')) ?>" /></noscript>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($page_delay_tags)): ?>
    <?php /* Speed (pages that set $page_delay_tags = true; home-new for now):
             the same tags as below (Meta Pixel and the new Google Tag Manager
             tag; Google tag G-ZS0TL9XVCJ removed 17 Dec), loaded on the visitor's first scroll, tap,
             key press or mouse move, or 10 s after the page has loaded,
             whichever comes first. Until then they block nothing, and
             Lighthouse (which never scrolls or taps) no longer counts them.
             To undo: remove $page_delay_tags from the page. */ ?>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    <?php /* gtag('config', 'G-ZS0TL9XVCJ'); — removed 17 Dec: GA4 now runs through GTM (new tag) */ ?>
    (function () {
        var done = false, evs = ['scroll', 'pointerdown', 'touchstart', 'keydown', 'mousemove'];
        function load() {
            if (done) return;
            done = true;
            evs.forEach(function (ev) { removeEventListener(ev, load, { passive: true }); });
            /* Meta Pixel Code (unchanged) */
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '1699717874013272');
            fbq('track', 'PageView');
            <?php /* Google Tag Manager (unchanged)
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-WTQJKQL7');
            Google tag (gtag.js)
            var g = document.createElement('script');
            g.async = true;
            g.src = 'https://www.googletagmanager.com/gtag/js?id=G-ZS0TL9XVCJ';
            document.head.appendChild(g);
               — replaced 17 Dec by the new tag: gtm.js loaded directly */ ?>
            /* Google Tag Manager (new tag) */
            var g = document.createElement('script');
            g.async = true;
            g.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-WTQJKQL7';
            document.head.appendChild(g);
        }
        evs.forEach(function (ev) { addEventListener(ev, load, { passive: true }); });
        addEventListener('load', function () { setTimeout(load, 10000); });
    })();
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1699717874013272&ev=PageView&noscript=1"
    /></noscript>
    <?php else: ?>
    <!-- Meta Pixel Code -->
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1699717874013272');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=1699717874013272&ev=PageView&noscript=1"
        /></noscript>
        <!-- End Meta Pixel Code -->
         
         
         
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
    <?php endif; ?>
         
         
        <meta name="google-site-verification" content="H0HJjZ_uq-KFAKhilx8xKqBZ61Si_mV-RvAJPfy0QaY" />
</head>

<!-- data-site-base: the site root, so JS can build a URL without assuming the
     site lives at the domain root (it may be served from a subfolder) -->
<body data-site-base="<?= $e(page_url('')) ?>">

    <?php /* removed 17 Dec (GTM noscript):
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WTQJKQL7"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
*/ ?>
    <!-- * Header : scroll sentinel (drives the sticky state, see JS) -->
    <div class="header-sentinel" aria-hidden="true"></div>

    <!-- * Header -->
    <header class="site-header" id="top">
        <!-- * Header : desktop bar -->
        <div class="header-inner d-none d-lg-flex align-items-center justify-content-between">
            <a class="header-logo" href="<?= $e(page_url('')) ?>" aria-label="Media Clock home"><img src="<?= $e(img_src('logo-light.webp')) ?>" alt="Media Clock" width="239"
                    height="48" /></a>
            <nav aria-label="Primary">
                <ul class="header-menu nav align-items-center">
                    <li>
                        <a href="<?= $e(page_url('about-us')) ?>"<?= $nav_current === 'about-us' ? ' class="current"' : '' ?>>About us</a>
                    </li>
                    <li class="has-sub">
                        <a href="#top"<?= $nav_on_service ? ' class="current"' : '' ?> aria-haspopup="true">Services</a>
                        <!-- * Header : services mega panel (3 columns, from data/shared/services.php) -->
                        <div class="sub-menu mega-menu">
                            <div class="mega-grid">
                                <?php foreach ($services as $group => $items): ?>
                                <div class="mega-col">
                                    <h3 class="mega-title"><?= $e($group) ?></h3>
                                    <ul>
                                        <?php foreach ($items as [$label, $slug]): ?>
                                        <li><a href="<?= $e(page_url($slug)) ?>"<?= $slug === $nav_current ? ' class="current"' : '' ?>><?= $e($label) ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </li>
                    <li><a href="<?= $e(page_url('our-process')) ?>"<?= $nav_current === 'our-process' ? ' class="current"' : '' ?>>Our Process</a></li>
                    <li><a href="<?= $e(page_url('blog')) ?>"<?= $nav_on_blog ? ' class="current"' : '' ?>>Blogs</a></li>
                    <li><a href="<?= $e(page_url('portfolio')) ?>"<?= $nav_on_portfolio ? ' class="current"' : '' ?>>Portfolio</a></li>
                    <li>
                        <a href="<?= $e(page_url('contact-us')) ?>"<?= $nav_current === 'contact-us' ? ' class="current"' : '' ?>>Get In Touch</a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- * Header : mobile bar -->
        <div class="header-mobile d-flex d-lg-none align-items-center justify-content-between">
            <a class="header-mobile-logo" href="<?= $e(page_url('')) ?>" aria-label="Media Clock home"><img src="<?= $e(img_src('logo-dark.png')) ?>" alt="Media Clock" width="261"
                    height="36" /></a>
            <div class="header-mobile-actions d-flex align-items-center">
                <a class="header-icon-btn" href="<?= $e(mc_tel()) ?>" aria-label="Call <?= $e(mc_tel_text()) ?>"><svg viewBox="0 0 24 24"
                        fill="currentColor" aria-hidden="true">
                        <path
                            d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z" />
                    </svg></a>
                <button type="button" class="header-icon-btn" id="navToggle" aria-label="Open menu"
                    aria-expanded="false" aria-controls="fsMenu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                        aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- * Header : full-screen mobile menu -->
    <div class="fs-menu" id="fsMenu" aria-hidden="true">
        <button type="button" class="fs-menu-close" id="navClose" aria-label="Close menu">
            &times;
        </button>
        <div class="fs-menu-inner d-flex flex-column">
            <a class="fs-link<?= $nav_current === 'about-us' ? ' current' : '' ?>" href="<?= $e(page_url('about-us')) ?>">About us</a>
        <?php foreach ($services as $group => $items): ?>
        <details class="fs-group">
            <summary class="fs-group-title"><?= $e($group) ?></summary>
            <?php foreach ($items as [$label, $slug]): ?>
            <a class="fs-link<?= $slug === $nav_current ? ' current' : '' ?>" href="<?= $e(page_url($slug)) ?>"><?= $e($label) ?></a>
            <?php endforeach; ?>
        </details>
        <?php endforeach; ?>
            <a class="fs-link<?= $nav_current === 'our-process' ? ' current' : '' ?>" href="<?= $e(page_url('our-process')) ?>">Our Process</a>
            <a class="fs-link<?= $nav_on_blog ? ' current' : '' ?>" href="<?= $e(page_url('blog')) ?>">Blogs</a>
            <a class="fs-link<?= $nav_on_portfolio ? ' current' : '' ?>" href="<?= $e(page_url('portfolio')) ?>">Portfolio</a>
            <a class="fs-link<?= $nav_current === 'contact-us' ? ' current' : '' ?>" href="<?= $e(page_url('contact-us')) ?>">Get In Touch</a>
            <div class="fs-menu-cta d-flex flex-column align-items-center">
                <a class="fs-btn call" href="<?= $e(mc_tel()) ?>">Call Us</a>
                <button type="button" class="fs-btn quote contactBtn" data-interest="Free consultation">
                    Get a Quote
                </button>
            </div>
            <div class="fs-social d-flex">
                <a href="https://www.facebook.com/mediaclock.com.au/" target="_blank" rel="noopener"
                    aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5H16.7V3.6c-.3 0-1.3-.13-2.45-.13-2.43 0-4.1 1.48-4.1 4.2v2.23H7.44V13h2.71v8h3.35z" />
                    </svg></a>
                <a href="https://www.linkedin.com/company/mediaclock/" target="_blank" rel="noopener"
                    aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M6.94 8.5H3.9V21h3.04V8.5zM5.42 3A1.78 1.78 0 1 0 5.4 6.56 1.78 1.78 0 0 0 5.42 3zM21 14.2c0-3.36-1.8-4.93-4.2-4.93-1.94 0-2.8 1.07-3.28 1.82V8.5h-3.04c.04.86 0 12.5 0 12.5h3.04v-6.98c0-.28.02-.56.1-.75.22-.55.73-1.12 1.58-1.12 1.11 0 1.56.85 1.56 2.09V21H21v-6.8z" />
                    </svg></a>
                <a href="https://www.instagram.com/media_clock_/" target="_blank" rel="noopener"
                    aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.2" cy="6.8" r="1.2" fill="currentColor" stroke="none" />
                    </svg></a>
            </div>
        </div>
    </div>

