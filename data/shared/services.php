<?php
/* ============================================================
   * Services — single source of truth
   The header mega menu, the footer column (seven of them, picked
   in includes/layout/footer.php) and the hero's
   "Select your Service" dropdown all read this one array, so a
   service is added or renamed in exactly one place.

   Shape:  'Category name' => [ ['Service label', 'page slug'], ... ]
   The slug is the page file without .php; page_url() turns it into /slug/.

   Add the remaining services under the right category below.
   Three categories fill the mega panel's three columns neatly;
   add a fourth and the panel will wrap to a second row.
   ============================================================ */
return [
    'Development' => [
        ['Mobile App Development',    'mobile-app-development'],
        ['iOS App Development',       'ios-development'],
        ['Custom Software Development', 'custom-software-development'], // live since 23 Dec 2026
        ['Web Application',           'web-application'],
        ['Website Development',       'website-development'],
        ['eCommerce Website Design',  'ecommerce-website-design'],
        // ['CRM Implementation',        'crm-implementation'], (now under 'CRM & Integration')
    ],
    'Design & Experience' => [
        ['UI/UX Design',              'ui-ux-design'],
    ],
    'Marketing & Growth' => [
        ['Digital Marketing',         'digital-marketing'],
        // ['SEO Packages',              'package'],
        ['SEO Packages',              'seo-package'], // moved from /package/ (16 Dec 2026)
        ['Business Digitisation',     'business-digitisation'],
    ],
    // CRM work has its own group, with the Zoho and Salesforce pages
    'CRM & Integration' => [
        ['CRM Implementation',        'crm-implementation'],
        // off until the Zoho page is approved (it is on test at /zoho-test/)
        // ['Zoho Implementation',       'zoho-implementation'],
        // live since 15 Dec 2026
        ['Zoho Implementation',       'zoho-implementation'],
        ['Salesforce Implementation', 'salesforce-implementation'],
    ],
    // live since 23 Dec 2026
    'Business Automation' => [
        ['Google AppSheet',           'google-appsheet-development'],
        ['AI Automation',             'ai-automation-services'], // live since 24 Dec 2026
    ],
];
