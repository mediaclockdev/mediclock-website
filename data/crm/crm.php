<?php
/* ============================================================
   * CRM implementation page — content (crm-implementation.php)
   Copy from the "crm-updated" design. Headings and buttons are in
   Title Case and the hero title has no full stop, as on home-new
   (tester feedback). Images live in assets/images/pages/crm/.

   Sections the site already has come from there; only the copy is here:
     process  -> home-new "Our process"  (includes/sections/home-new/process.php)
     faq      -> the site's FAQ          (includes/components/faq.php)
     contact  -> home-new enquiry band   (includes/sections/home-new/contact.php)
   ============================================================ */
return [
    // * Hero (the home-new hero with a photo, includes/sections/crm/hero.php)
    'hero' => [
        'eyebrow' => 'CRM implementation & integration',
        // the second line ends in orange; no full stop in a banner title
        'title_a' => 'CRM Built Around',
        'title_b' => 'How You ',
        'title_accent' => 'Actually Sell',
        'lead'    => 'We implement Zoho CRM and Salesforce around your real sales process, then connect the data, tools and people that make it work.',
        'cta'     => 'Book a Free Scoping Call',
        // 'cta_2'   => 'See What Is Included',
        // the "What you get" section it jumped to is gone: it now jumps to
        // the before → after section that took its place
        'cta_2'      => 'See the Difference',
        'cta_2_href' => '#transformation',
        'image'   => 'pages/crm/hero.webp',       // 1920 × 1080
        'image_sm'=> 'pages/crm/hero-960.webp',   // 960 × 540, phones
    ],

    // * How we deliver -> home-new "Our process" ($hn_process)
    'process' => [
        'eyebrow' => 'How we deliver',
        'title'   => 'From CRM Strategy to',
        'accent'  => 'Ongoing Support.',
        'intro'   => 'A clear roadmap covering discovery, configuration, migration, launch and continuous improvement.',
        'steps'   => [
            ['Discovery & Planning', 'We define users, requirements, priorities, scope and success measures before the CRM build begins.'],
            ['CRM Strategy & Architecture', 'We shape pipelines, modules, permissions and integration architecture around the way your organisation works.'],
            ['Configuration & Integration', 'We customise Zoho CRM or Salesforce, automate key tasks and connect agreed business tools.'],
            ['Migration & Quality Assurance', 'We clean, map and validate your data, then test workflows and permissions before launch.'],
            ['Launch, Support & Optimisation', 'We train users, support go-live and continue refining the CRM as real usage develops.'],
        ],
    ],

    // * Platforms — Salesforce and Zoho CRM (CRM only, includes/sections/crm/platforms.php).
    //   A platform with a 'page' links to it (Zoho); the others go to the
    //   enquiry form and note the platform in the lead's "interest".
    'platforms' => [
        'eyebrow' => 'CRM implementation',
        'title'   => 'Explore the CRM Path That Suits',
        'accent'  => 'Your Organisation.',
        'intro'   => 'Choose the platform that fits your goals, team and growth plans.',
        'items'   => [
            [
                'id'      => 'salesforce',
                'name'    => 'Salesforce',
                'logo'    => 'pages/crm/logos/salesforce.webp', // 400 × 280
                'logo_w'  => 400,
                'logo_h'  => 280,
                'tagline' => 'Powerful. Connected. Scalable.',
                // 'points'  => [['↗', 'Complex sales workflows'], ['⚙', 'Advanced integrations'], ['◇', 'Reporting and scalability']],
                // icons are names now, drawn as line icons in platforms.php (tester: the symbols did not match the points)
                'points'  => [['workflow', 'Complex sales workflows'], ['plug', 'Advanced integrations'], ['chart', 'Reporting and scalability']],
                'cta'     => 'Explore Salesforce',
                'value'   => 'CRM implementation - Salesforce',
                'page'    => 'salesforce-implementation', // its own page now (/salesforce-implementation/)
            ],
            [
                'id'      => 'zoho',
                'name'    => 'Zoho CRM',
                'logo'    => 'pages/crm/logos/zoho.webp', // 360 × 125
                'logo_w'  => 360,
                'logo_h'  => 125,
                'tagline' => 'Flexible. Practical. Cost-conscious.',
                // 'points'  => [['ϟ', 'Straightforward automation'], ['▣', 'Practical running costs'], ['✣', 'Connected business tools']],
                'points'  => [['zap', 'Straightforward automation'], ['dollar', 'Practical running costs'], ['network', 'Connected business tools']],
                'cta'     => 'Explore Zoho CRM',
                'value'   => 'CRM implementation - Zoho CRM',
                // off until the Zoho page is approved (it is on test at /zoho-test/)
                // 'page'    => 'zoho-implementation', // its own page now (/zoho-implementation/)
                'page'    => 'zoho-implementation', // its own page now (/zoho-implementation/)
            ],
        ],
    ],

    // * CRM transformation — Before → After rows (CRM only,
    //   includes/sections/crm/transformation.php). Took the place of
    //   "What you get" below, which is kept but no longer shown.
    //   Copy from the crm-transformation-section design; the heading in
    //   Title Case, as the site's other headings.
    'transformation' => [
        'eyebrow'      => 'CRM Transformation',
        'title'        => 'From CRM Frustration',
        'accent'       => 'to Clarity.',          // on its own line, as in the design
        'before_label' => 'Before',
        'after_label'  => 'After',
        'list_label'   => 'CRM improvements before and after implementation',
        'rows'         => [                       // [before, after]
            ['Scattered customer information', 'One connected customer view'],
            ['Follow-ups managed manually',     'Automated reminders and tasks'],
            ['Reports built in spreadsheets',   'Live pipeline visibility'],
            ['Disconnected business tools',     'Connected workflows'],
        ],
    ],

    // * What you get (CRM only, includes/sections/crm/included.php)
    //   — not shown since the transformation section above replaced it
    'included' => [
        'eyebrow' => 'What you get',
        'title'   => 'Everything You Need to',
        'accent'  => 'Run on Your CRM.',
        'items'   => [
            'Your CRM Configured Around Your Pipeline',
            'Clean, Validated, Migrated Data',
            'Your Everyday Tools Connected',
            'Automations and Live Dashboards',
            'Roles, Permissions and Security Set Up',
            'Hands-On Training for Your Team',
            'Hypercare Through Go-Live',
            'Ongoing Support and Optimisation',
        ],
        // (the tools are their own strip now, under 'tools' below)
        // 'tools_label' => 'Connects with the tools you already use',
        // 'tools'  => ['Xero', 'MYOB', 'Google Workspace', 'Microsoft 365', 'Shopify', 'Mailchimp'],
    ],

    // * Tools strip — slim dark band at the foot of the hero, the names
    //   sliding past (as home-new's client logos), includes/sections/crm/tools.php
    'tools' => [
        'label' => 'Connects with the tools you already use',
        'items' => ['Xero', 'MYOB', 'Google Workspace', 'Microsoft 365', 'Shopify', 'Mailchimp'],
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'Questions',
        'title'   => 'Answers Before You Ask',
        'lead'    => 'The practical things most teams want to know before starting a CRM project.',
        'items'   => [
            ['question' => 'How Long Does a CRM Implementation Take?', 'answer' => 'Most projects take around 4 to 8 weeks, depending on scope, data quality and the number of integrations. We give you a clear timeline after the discovery phase.'],
            ['question' => 'How Much Does It Cost?', 'answer' => 'It depends on the platform, number of users, data migration and integrations. After a free scoping call we provide a clear, fixed-scope quote, so there are no surprises.'],
            ['question' => 'Can You Migrate Our Existing Data?', 'answer' => 'Yes. We clean, map and validate data from spreadsheets, Xero, MYOB or your current CRM, then test it before launch.'],
            ['question' => 'Do You Support Us After Go-Live?', 'answer' => 'Yes. We provide hypercare through launch, then ongoing support and optimisation as your team uses the CRM day to day.'],
        ],
    ],

    // * Start a conversation -> home-new enquiry band ($hn_contact)
    'contact' => [
        'title'        => 'Ready for a CRM That',
        'accent'       => 'Works Properly?',
        'text'         => 'Tell us about your sales process, team and tools. We will recommend the right platform, a clear approach and realistic timing, including when neither Zoho nor Salesforce is the right fit.',
        'notes'        => ['Free scoping call', 'Honest platform advice', 'Clear next steps'],
        'interest'     => 'CRM implementation',
        'page_context' => 'CRM implementation page',
        // light, so the bands alternate: … platforms (dark), this (light), footer (dark)
        'theme'        => 'light',
    ],
];
