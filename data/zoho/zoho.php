<?php
/* ============================================================
   * Zoho implementation page — content (zoho-implementation.php)
   Copy from the "zoho" design (dhairya0170.github.io/media-clock/zoho.html).
   Headings and buttons are in Title Case and the hero title has no full
   stop, as on the CRM page and home-new. Images live in
   assets/images/pages/zoho/ (from the design's pictures, cropped to 16:9).

   The page has no sections of its own: each one is a section the site
   already has, and only the copy is here.
     hero      -> the CRM page's hero        (includes/sections/crm/hero.php)
     overview  -> home-new overview          (includes/sections/home-new/overview.php,
                  made for this page from the new design's existing styles)
     ecosystem -> home-new ecosystem         (includes/sections/home-new/ecosystem.php,
                  made for this page from the new design's existing styles)
     tools     -> the CRM page's tools strip (includes/sections/crm/tools.php)
     services  -> home-new "What we do"      (includes/sections/home-new/services.php)
     process   -> home-new "Our process"     (includes/sections/home-new/process.php)
     about     -> home-new about band        (includes/sections/home-new/about.php)
     faq       -> the site's FAQ             (includes/components/faq.php)
     contact   -> home-new enquiry band      (includes/sections/home-new/contact.php)

     outcomes  -> platform outcome cards     (includes/sections/platform/outcomes.php):
                  the design's "Business outcomes"
     fit       -> platform "right fit"       (includes/sections/platform/fit.php):
                  the design's "Honest comparison"
   The last two were left out at first (the site had no section like
   them); they are now the platform sections, shared with the Salesforce
   page, so every section of the design is here.
   ( Left out, as the site has no section like them: the design's
   "Business outcomes" and "Honest comparison". )
   ============================================================ */
return [
    // * false until the page is approved: it is then shown only at the test
    //   address /zoho-test/ (noindex), and /zoho-implementation/ answers 404.
    //   Set true at launch, and turn the Zoho links back on (see zoho-test.php)
    // 'live' => false,
    // live since 15 Dec 2026 (the test address /zoho-test/ is gone)
    'live' => true,

    // * Hero (the CRM hero: home-new's hero with a photo)
    'hero' => [
        'eyebrow'      => 'Zoho implementation & customisation',
        // the second line ends in orange; no full stop in a banner title
        'title_a'      => 'Zoho Built to Connect',
        'title_b'      => 'Your Entire ',
        'title_accent' => 'Operation',
        'lead'         => 'We configure Zoho CRM, Zoho One, Books, and Creator around your real workflows—so sales, finance, and ops run as one.',
        'cta'          => 'Book a Zoho Scoping Call',
        'cta_2'        => 'Explore Zoho Services',
        'cta_2_href'   => '#services',
        // 17 Dec: new banner picture (the laptop with Zoho on screen)
        // 'image'        => 'pages/zoho/hero.webp',      // 1920 × 1080
        // 'image_sm'     => 'pages/zoho/hero-960.webp',  // 960 × 540, phones
        'image'        => 'pages/zoho/hero-desk.webp',      // 1672 × 941
        'image_sm'     => 'pages/zoho/hero-desk-960.webp',  // 960 × 540, phones
    ],

    // * Tools strip at the foot of the hero: the design's "Zoho apps we work with"
    'tools' => [
        'label' => 'Zoho apps we work with',
        'items' => ['Zoho CRM', 'Zoho Books', 'Zoho Creator', 'Zoho Desk', 'Zoho Campaigns', 'Zoho One'],
    ],

    // * What we do -> home-new "What we do" ($hn_services)
    'services' => [
        'eyebrow' => 'What we do',
        'title'   => 'Practical Zoho Services,',
        'accent'  => 'Delivered End to End.',
        'intro'   => 'From initial setup to support, we shape Zoho around your workflows and connect the systems your team relies on.',
        'items'   => [
            [
                'title' => 'Implementation and Setup',
                'text'  => 'Configure the right Zoho apps, users, permissions and core settings for a clean launch.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/setup.webp',
                'image' => 'pages/zoho/services/square/setup.webp',
                'alt'   => 'Consultant configuring Zoho apps and user permissions with a client',
            ],
            [
                'title' => 'Customisation and Workflows',
                'text'  => 'Adapt fields, modules, approvals and automations around the way your team works.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/workflows.webp',
                'image' => 'pages/zoho/services/square/workflows.webp',
                'alt'   => 'Team mapping a request, approval and invoice workflow on a whiteboard',
            ],
            [
                'title' => 'Data Migration',
                'text'  => 'Clean, map and move customer, finance and operational data into Zoho securely.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/migration.webp',
                'image' => 'pages/zoho/services/square/migration.webp',
                'alt'   => 'Specialist checking data mapping between a spreadsheet and a new CRM',
            ],
            [
                'title' => 'Integrations and API',
                'text'  => 'Connect Zoho with websites, accounting platforms and the tools already in your stack.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/integrations.webp',
                'image' => 'pages/zoho/services/square/integrations.webp',
                'alt'   => 'Developer connecting a website, accounting and an online store to Zoho',
            ],
            [
                'title' => 'Custom Apps with Zoho Creator',
                'text'  => 'Build tailored portals and internal tools when standard modules are not enough.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/creator.webp',
                'image' => 'pages/zoho/services/square/creator.webp',
                'alt'   => 'Two colleagues using a custom job tracker app on a tablet',
            ],
            [
                'title' => 'Training and Support',
                'text'  => 'Give your team practical training, documentation and ongoing help after launch.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/zoho/services/training.webp',
                'image' => 'pages/zoho/services/square/training.webp',
                'alt'   => 'Trainer guiding a small team through CRM and sales operations on a screen',
            ],
        ],
        // dark: the bands alternate (why Zoho light, this dark, our process light)
        // 'theme'   => 'dark',
        // light: the bands alternate (why Zoho dark, this light, our process dark)
        'theme'   => 'light',
    ],

    // * Zoho ecosystem -> home-new ecosystem (includes/sections/home-new/ecosystem.php):
    //   the design's "Zoho ecosystem". Its Zoho One picture (zoho-one.png) is
    //   missing from the design too, so the card shows the apps as tiles instead
    'ecosystem' => [
        'eyebrow' => 'Zoho ecosystem',
        'title'   => 'Zoho Apps',
        'accent'  => 'We Work With.',
        'intro'   => 'Deep implementation expertise across the core Zoho suite.',
        'suite'   => [
            'pill'       => 'Unified suite',
            'title'      => 'Zoho One',
            'text'       => 'The all-in-one operating system connecting 45+ apps under a single login.',
            'more'       => '40+',
            // 'more_label' => 'more apps',
            'more_label' => 'More Apps',   // Title Case, as the rest of the card
        ],
        'apps'    => [
            ['CRM', 'Zoho CRM', 'Pipeline management, lead scoring, and automated sales workflows.'],
            ['BKS', 'Zoho Books', 'Automated invoicing, tax compliance, and real-time cashflow tracking.'],
            ['CRT', 'Zoho Creator', 'Custom low-code portals, field apps, and internal business tools.'],
            ['DSK', 'Zoho Desk', 'Omnichannel customer support ticketing with SLA automation.'],
            ['CMP', 'Zoho Campaigns', 'Targeted email journeys, audience segmentation, and ROI tracking.'],
        ],
        // dark, as in the design: what we do (light), this (dark), our process (light)
        'theme'   => 'dark',
    ],

    // * Our process -> home-new "Our process" ($hn_process)
    'process' => [
        'eyebrow' => 'Our process',
        'title'   => 'The Road from',
        'accent'  => 'Setup to Scale.',
        // (design: "…moves from left to right"; the route here runs down the page)
        'intro'   => 'Follow the orange route. Each Zoho milestone comes into focus as your rollout moves forward.',
        'steps'   => [
            ['Discovery', 'Audit workflows, teams, and Zoho scope.'],
            ['Configure', 'Set up CRM modules, rules, and Deluge flows.'],
            ['Migrate', 'Clean, deduplicate, and import legacy data.'],
            ['Integrate', 'Connect Books, Desk, and third-party APIs.'],
            ['Train & Launch', 'Hands-on onboarding and a smooth go-live.'],
            ['Support', 'Ongoing tuning, reporting, and growth.'],
        ],
        // light: the bands alternate (what we do dark, this light, FAQ dark)
        // 'theme'   => 'light',
        // dark: the bands alternate (what we do light, this dark, FAQ light)
        // 'theme'   => 'dark',
        // light: the bands alternate (ecosystem dark, this light, FAQ dark)
        // (now: ecosystem dark, this light, business outcomes dark)
        'theme'   => 'light',
    ],

    // * Business outcomes -> platform outcome cards (the design's wording;
    //   its "Support tickets…" title is in Title Case as the other two).
    //   Pictures: the design's outcome-1/2/3.png, once added to
    //   assets/images/pages/zoho/outcomes/ (1200 × 900 + -800 copies); until
    //   then the cards show without one
    'outcomes' => [
        'id'      => 'outcomes',
        'eyebrow' => 'Business outcomes',
        'title'   => 'What Changes',
        'accent'  => 'with Zoho.',
        'items'   => [
            ['title' => 'Leads in One Place', 'from' => 'Spreadsheets', 'to' => 'Unified CRM',
             'image' => 'pages/zoho/outcomes/leads.webp',
             'alt'   => 'Team reviewing leads and sales reporting in one system'],
            ['title' => 'Automated Invoicing', 'from' => 'Manual billing', 'to' => 'Auto-triggered',
             'image' => 'pages/zoho/outcomes/invoicing.webp',
             'alt'   => 'Professional working with automated invoicing software'],
            ['title' => 'Support Tickets Routed to the Right Person', 'from' => 'Shared inbox', 'to' => 'Smart routing',
             'image' => 'pages/zoho/outcomes/support.webp',
             'alt'   => 'Support workspace routing customer tickets across connected screens'],
        ],
        // dark: our process (light), this (dark), right fit (light)
        'theme'   => 'dark',
    ],

    // * Honest comparison -> platform "right fit"
    'fit' => [
        'id'        => 'comparison',
        'eyebrow'   => 'Honest comparison',
        'title'     => 'Is Zoho',
        'accent'    => 'the Right Fit?',
        'intro'     => 'We build on all of them—so we will tell you plainly.',
        'best'      => [
            'label'  => 'Best fit',
            'title'  => 'Choose Zoho',
            'points' => [
                'All-in-one connected suite',
                'Fast setup, lower licence cost',
                'Flexible workflows without bloat',
            ],
        ],
        'alt_label' => 'Or consider an alternative',
        // no 'page': the link opens the enquiry form, as in the design.
        // Salesforce links to its own page (live since 15 Dec 2026); the others go to the enquiry form
        'alternatives' => [
            // ['name' => 'Salesforce', 'text' => 'Complex enterprise sales and governance.', 'link' => 'Explore Salesforce'],
            ['name' => 'Salesforce', 'text' => 'Complex enterprise sales and governance.', 'link' => 'Explore Salesforce', 'page' => 'salesforce-implementation'],
            ['name' => 'Odoo', 'text' => 'Heavy inventory, manufacturing and full ERP.', 'link' => 'Explore Odoo'],
            ['name' => 'AppSheet', 'text' => 'Quick internal apps built around Google Sheets.', 'link' => 'Explore AppSheet', 'page' => 'google-appsheet-development'],
            ['name' => 'Custom Software', 'text' => 'Proprietary products and unique workflows.', 'link' => 'Explore Custom'],
        ],
        // light: business outcomes (dark), this (light), FAQ (dark)
        'theme'     => 'light',
    ],

    // * Overview -> home-new overview (includes/sections/home-new/overview.php):
    //   the design's "Overview", first band after the hero. Its picture is the
    //   design's overview.png, shown whole (the hero shows a darkened slice of it)
    'overview' => [
        'eyebrow'  => 'Overview',
        'title'    => 'Zoho Configured Around',
        'accent'   => 'How Your Business Runs.',
        'text'     => 'We configure and connect Zoho into one practical system, replacing scattered tools and repetitive admin with clearer workflows.',
        'points'   => [
            'Move from spreadsheets or legacy CRMs into a structured sales process.',
            'Connect CRM, Books and Desk so information flows between teams.',
            'Automate follow-ups, invoicing and reporting without extra admin.',
        ],
        'image'    => 'pages/zoho/overview.webp',      // 1200 × 900
        'image_sm' => 'pages/zoho/overview-800.webp',  // 800 × 600
        'alt'      => 'Team reviewing a connected Zoho business system in a modern office',
        'theme'    => 'light',
    ],

    // * Why Zoho -> home-new about band ($hn_about): the big number is from
    //   the design's Zoho One card ("45+ apps under a single login")
    'about' => [
        'id'      => 'why-zoho',
        'number'  => '45+',
        'label'   => 'Zoho apps under one login',
        'eyebrow' => 'Why Zoho',                  // the design's label above the heading
        'title'   => 'One Ecosystem Built',
        'accent'  => 'to Grow with You.',
        'text'    => 'Zoho gives growing businesses the breadth of an enterprise suite without the complexity, lock-in, or bloated licence fees.',
        'pillars' => [
            ['Connected Apps', 'Run sales, finance, support, and operations on one unified data model—so every team works from the same source of truth.', 'CRM · Books · Desk · Inventory'],
            ['Flexible to Customise', 'Adapt modules, approvals, portals, and Deluge automations around your exact workflows instead of forcing rigid templates.', 'Custom Modules · Workflows · Deluge'],
            ['Scales with the Business', 'Start with the core apps you need today and activate new tools, regions, and permissions seamlessly as headcount grows.', 'Modular · Multi-Team · Enterprise Ready'],
        ],
        // light, so the bands alternate: … our process (dark), this (light), FAQ (dark)
        // 'theme'   => 'light',
        // dark, as in the design: it now sits above "What we do" (light)
        // 'theme'   => 'dark',
        // light: the first band after the dark hero; then dark, light, … down the page
        // 'theme'   => 'light',
        // dark: the overview (light) is now the first band after the hero
        'theme'   => 'dark',
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'FAQ',
        'title'   => 'Common Questions About Zoho',
        'lead'    => 'Straight answers on timelines, data migration, licensing, and ongoing support.',
        'items'   => [
            ['question' => 'How Long Does a Zoho Implementation Take?', 'answer' => 'Most core Zoho CRM or Zoho One rollouts go live in 4 to 8 weeks, depending on data cleanup, custom workflows, and third-party integrations.'],
            ['question' => 'Can You Migrate Our Data from Spreadsheets or Another CRM?', 'answer' => 'Yes. We clean, map, deduplicate, test, and migrate records from spreadsheets and existing CRM platforms while preserving the relationships your team relies on.'],
            ['question' => 'Do We Need Zoho One, or Can We Start with Zoho CRM?', 'answer' => 'You can start with Zoho CRM and add other apps as the business grows. Zoho One is useful when multiple teams need a broader connected suite from the beginning.'],
            ['question' => 'Can Zoho Integrate with Xero, Shopify, or Our Existing Tools?', 'answer' => 'Yes. We use native connectors, Zoho Flow, APIs, and custom middleware to connect Zoho with platforms such as Xero, Shopify, websites, and internal systems.'],
            ['question' => 'What Happens After Launch—Do You Offer Ongoing Support?', 'answer' => 'Yes. We provide team training, documentation, issue resolution, workflow improvements, reporting support, and ongoing optimisation after launch.'],
        ],
    ],

    // * Get started -> home-new enquiry band ($hn_contact)
    'contact' => [
        'eyebrow'      => 'Get started',
        'title'        => 'Ready to Get More',
        'accent'       => 'Out of Zoho?',
        'text'         => 'Tell us what you are looking to build, fix, or connect. Our team will respond within one business day.',
        'notes'        => ['30-minute discovery call, no obligation', 'Honest platform and scope recommendation', 'Clear timeline and practical roadmap'],
        'interest'     => 'Zoho implementation',
        'page_context' => 'Zoho implementation page',
        // light, so the bands alternate: … FAQ (dark), this (light), footer (dark)
        // 'theme'        => 'light',
        // dark: the bands alternate (FAQ light, this dark), as on the homepage
        // 'theme'        => 'dark',
        // light: the bands alternate (FAQ dark, this light, footer dark)
        'theme'        => 'light',
    ],
];
