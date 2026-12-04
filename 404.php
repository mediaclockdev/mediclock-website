<?php
/* ============================================================
   * 404 — page not found
   Served for any URL with no page behind it: Apache reaches it through
   "ErrorDocument 404" in .htaccess, the local dev server through the last
   lines of router.php. Both keep the URL the visitor typed, so
   REQUEST_URI below is the missing address, not /404.php.

   The status stays 404 (never 200), so search engines drop dead links
   instead of indexing this page under every one of them.
   ============================================================ */
http_response_code(404);

$nf_path = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
/* a stray /404/ or /404.php is not worth echoing back */
$nf_show_path = !preg_match('#^/?404(\.php)?/?$#i', basename($nf_path));

$page_title       = 'Page not found – Media Clock';
$page_description = 'The page you were looking for could not be found.';
$page_robots      = 'noindex, follow';
$page_css         = ['service', '404'];
include 'includes/layout/header.php';
?>

<!-- * 404 : what happened, and the two ways out -->
<section class="section nf-hero band-dark" aria-labelledby="nf-title">
    <div class="container">
        <!-- the "0" is a clock face: a nod to the name, drawn in the brand orange -->
        <p class="nf-code" aria-hidden="true">
            <span>4</span>
            <svg class="nf-clock" viewBox="0 0 100 100" fill="none">
                <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="7" />
                <g stroke="currentColor" stroke-width="4" stroke-linecap="round">
                    <path d="M50 14v6M86 50h-6M50 86v-6M14 50h6" />
                </g>
                <path class="nf-clock-hour" d="M50 50V31" stroke="#fff" stroke-width="7" stroke-linecap="round" />
                <path class="nf-clock-min" d="M50 50h24" stroke="#fff" stroke-width="5" stroke-linecap="round" />
                <circle cx="50" cy="50" r="5" fill="currentColor" />
            </svg>
            <span>4</span>
        </p>

        <p class="eyebrow">Error 404</p>
        <h1 id="nf-title">We can’t find that page</h1>
        <?php if ($nf_show_path): ?>
        <!-- the address on a line of its own: inside the sentence, its trailing
             full stop wrapped onto a new line on phones -->
        <p class="nf-missing"><span class="visually-hidden">Address not found: </span><code class="nf-path"><?= $e($nf_path) ?></code></p>
        <?php endif; ?>
        <p class="nf-lead">The link may be out of date, or the page may have moved. Head back home, or tell us what you were after and we will point you the right way.</p>

        <div class="nf-actions">
            <a class="projects-cta-btn" href="<?= $e(page_url('')) ?>">Back to home <span aria-hidden="true">&rarr;</span></a>
            <a class="nf-btn-ghost" href="<?= $e(page_url('contact-us')) ?>">Get in touch</a>
        </div>
    </div>
</section>

<!-- * 404 : somewhere to go next, rather than a dead end -->
<section class="section nf-more band-light" aria-labelledby="nf-more-title">
    <div class="container">
        <div class="head">
            <h2 id="nf-more-title">Popular pages</h2>
            <p>Most visitors are looking for one of these.</p>
        </div>
        <ul class="nf-links list-unstyled mb-0">
            <?php foreach ([
                ['mobile-app-development', 'Mobile App Development', 'iOS and Android apps, designed and built in Australia.'],
                ['website-development',    'Website Development',    'Fast, search-friendly websites that bring in enquiries.'],
                ['web-application',        'Web Applications',       'Portals, dashboards and custom business software.'],
                ['portfolio',              'Our work',               'Apps and platforms we have shipped for our clients.'],
                ['our-process',            'How we work',            'Scoping, proof of concept and development, step by step.'],
                ['blog',                   'Our writing',            'Notes on app costs, agencies and getting a build right.'],
            ] as [$nfSlug, $nfLabel, $nfText]): ?>
            <li>
                <a class="nf-link" href="<?= $e(page_url($nfSlug)) ?>">
                    <!-- &nbsp; keeps the arrow on the last word's line, never alone on its own -->
                    <h3><?= $e($nfLabel) ?>&nbsp;<span aria-hidden="true">&rarr;</span></h3>
                    <p><?= $e($nfText) ?></p>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php
unset($nf_path, $nf_show_path, $nfSlug, $nfLabel, $nfText);
include 'includes/layout/footer.php';
