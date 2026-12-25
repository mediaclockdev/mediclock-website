<?php
/* ============================================================
   * Google AppSheet development page — content (google-appsheet-development.php)
   Copy from the "appsheet" design (dhairya0170.github.io/media-clock/appsheet.html).
   Headings and buttons are in Title Case, the hero title has no full stop
   and the labels have no "02 /" numbers, as on the Zoho and Salesforce pages.
   Pictures: assets/images/pages/appsheet/ (from the supplied JPGs).

   Which section shows what (only the copy is here):
     hero          -> the CRM page's hero          (includes/sections/crm/hero.php)
     tools         -> the CRM page's strip         (includes/sections/crm/tools.php): "Built for"
     why           -> numbered reasons, own section (includes/sections/platform/reasons.php)
     transformation-> the CRM page's before/after  (includes/sections/crm/transformation.php)
     uses          -> rows with a picture, own section (includes/sections/platform/usecases.php):
                      "What you can build"
     services      -> services two across, own section (includes/sections/platform/service-grid.php)
     process       -> home-new "Our process"       (includes/sections/home-new/process.php)
     integrations  -> platform integration cards   (includes/sections/platform/integrations.php):
                      new, made for this page
     overview      -> home-new overview            (includes/sections/home-new/overview.php):
                      "Why Media Clock", framed as on the Salesforce page
     faq           -> the site's FAQ               (includes/components/faq.php)
     contact       -> home-new enquiry band        (includes/sections/home-new/contact.php)

   Not used from the design: its form's "AppSheet Focus" menu (the site's
   enquiry form is the same on every page).
   ============================================================ */
return [
    // * false hides the page again: it works at
    //   /google-appsheet-development/ but is kept out of Google (noindex, no
    //   canonical), out of the sitemap and unlinked from the menu and footer.
    //   Hiding it also means taking it out of sitemap.xml and
    //   data/shared/services.php, and off the Zoho and Salesforce pages'
    //   "Explore AppSheet" links.
    // 'live' => false,
    'live' => true, // public since 23 Dec 2026 (sitemap.xml, data/shared/services.php)

    // * Hero (the CRM hero: home-new's hero with a photo)
    'hero' => [
        'eyebrow'      => 'Google AppSheet development',
        'title_a'      => 'Turn Spreadsheets into',
        'title_b'      => '',
        'title_accent' => 'Custom Business Apps',
        'lead'         => 'For operations and field teams relying on shared spreadsheets: turn site reports, stock records and approvals into apps that are easier to use and manage.',
        'cta'          => 'Book a Scoping Call',
        'cta_2'        => 'Explore AppSheet',
        'cta_2_href'   => '#why-appsheet',
        // 24 Dec: the wall's edge drew a line down the banner (tester); the new files
        // are the same photo with only that edge faded out
        // 'image'        => 'pages/appsheet/hero.webp',      // 1920 × 1080
        'image'        => 'pages/appsheet/hero-soft.webp',      // 1920 × 1080
        // 'image_sm'     => 'pages/appsheet/hero-960.webp',  // 960 × 540, phones
        'image_sm'     => 'pages/appsheet/hero-soft-960.webp',  // 960 × 540, phones
    ],

    // * Strip at the foot of the hero
    'tools' => [
        'label' => 'Built for',
        'items' => ['Field Operations', 'Inventory', 'Approvals', 'Google Workspace'],
    ],

    // * Why AppSheet -> numbered reasons
    'why' => [
        'id'      => 'why-appsheet',
        'eyebrow' => 'Why AppSheet',
        'title'   => 'Your Business Needs',
        'accent'  => 'More Than Spreadsheets.',
        'intro'   => 'When a spreadsheet becomes the way your whole team works, small mistakes turn into delays. AppSheet gives those records a more usable home.',
        'items'   => [
            ['Updates Get Lost', 'Different file versions make it hard to know which information is current.'],
            ['Work Waits on Someone', 'Requests sit in inboxes while people chase the next approval.'],
            ['Spreadsheets Break in the Field', 'Typing into shared sheets on a job site is awkward, especially with patchy reception.'],
        ],
        // light: the first band after the dark hero; then dark, light, … down the page
        'theme'   => 'light',
    ],

    // * Before vs. after -> the CRM page's rows
    'transformation' => [
        'eyebrow'      => 'Before vs. after',
        'title'        => 'From Scattered Work to',
        'accent'       => 'Connected Operations.',
        'intro'        => 'The shift is simple: fewer places to check, clearer ownership and updates captured where the work happens.',
        'before_label' => 'Before',
        'after_label'  => 'After AppSheet',
        'list_label'   => 'How work changes with AppSheet',
        'rows'         => [                       // [before, after]
            ['Messy shared spreadsheets',     'One structured app'],
            ['Approvals buried in email',     'Requests routed to the right person'],
            ['Field notes entered days later', 'Updates captured on site'],
            ['Status scattered across chats', 'One place to check progress'],
        ],
        'theme'        => 'dark',
    ],

    // * What you can build -> rows with the chosen row's picture
    'uses' => [
        'id'      => 'use-cases',
        'eyebrow' => 'What you can build',
        'title'   => 'Practical Apps for',
        'accent'  => 'Real Business Work.',
        'intro'   => 'See where a simple app makes an immediate difference in daily operations.',
        'items'   => [
            [
                'title' => 'Field Inspection & Reporting',
                'text'  => 'Log issues, photos and sign-offs on site, not days later.',
                'image' => 'pages/appsheet/uses/field.webp',
                'alt'   => 'Site inspector completing a safety checklist app on a tablet',
            ],
            [
                'title' => 'Inventory & Asset Tracking',
                'text'  => 'See what is in stock and who last moved an asset.',
                'image' => 'pages/appsheet/uses/inventory.webp',
                'alt'   => 'Warehouse worker checking stock in a phone app beside the shelves',
            ],
            [
                'title' => 'Approval Workflows',
                'text'  => 'Give requests a clear owner, decision and status.',
                // the design's approval-workflows.jpg
                'image' => 'pages/appsheet/uses/approval-workflows.webp',
                'alt'   => 'Manager approving purchase, leave and expense requests in an app on a laptop',
            ],
            [
                'title' => 'Project & Job Tracking',
                'text'  => 'Keep jobs, assignments and progress visible to the team.',
                'image' => 'pages/appsheet/uses/projects.webp',
                'alt'   => 'Team reviewing assignments and progress on a job tracking board',
            ],
        ],
    ],

    // * Core services -> two across with thin lines
    'services' => [
        'id'      => 'services',
        'eyebrow' => 'Core AppSheet services',
        'title'   => 'The Right App for',
        'accent'  => 'the Work You Do.',
        'intro'   => 'Four ways we turn a spreadsheet-heavy process into a tool your team can rely on.',
        'items'   => [
            [
                'title' => 'Custom App Development',
                'text'  => 'Build around your data and users, including spreadsheet migration and access rules.',
            ],
            [
                'title' => 'Workflow & Process Automation',
                'text'  => 'Route approvals, send alerts and update records without manual chasing.',
            ],
            [
                'title' => 'Offline Field Applications',
                'text'  => 'Capture forms, photos and signatures when reception is unreliable.',
            ],
            [
                'title' => 'Support & Optimisation',
                'text'  => 'Train users, fix friction and refine the app as your needs change.',
            ],
        ],
        'theme'   => 'dark',
    ],

    // * Delivery process -> home-new "Our process"
    'process' => [
        'eyebrow' => 'Our delivery process',
        'title'   => 'From Your First Spreadsheet to a',
        'accent'  => 'Working App.',
        'intro'   => 'A practical four-step process to design, build and roll out applications around your team’s actual workflows.',
        'steps'   => [
            ['Data & Workflow Audit', 'We map the files, handoffs and bottlenecks with the people doing the work.'],
            ['App Architecture & UX', 'You review a clear plan for screens, data and who can see what.'],
            ['Build, Automation & Testing', 'We build the workflows and test them with real examples from your team.'],
            ['Deployment & Team Training', 'We launch with your users, show them how it works and address early feedback.'],
        ],
        'theme'   => 'light',
    ],

    // * Data sources & integrations -> platform integration cards.
    //   [icon (drawn in integrations.php), name, text]
    'integrations' => [
        'id'      => 'integrations',
        'eyebrow' => 'Data sources & integrations',
        'title'   => 'Work with the Tools',
        'accent'  => 'You Already Use.',
        'intro'   => 'Keep the data your team knows. Give it a clearer way to move between people, apps and decisions.',
        'items'   => [
            ['sheets', 'Google Sheets', 'Turn familiar sheets into forms and searchable records.'],
            ['excel', 'Excel / OneDrive', 'Make existing workbooks usable from a structured app.'],
            ['bigquery', 'BigQuery', 'Use supported cloud data for operational views.'],
            ['sql', 'SQL Databases', 'Work from structured records instead of copied files.'],
            ['salesforce', 'Salesforce', 'Connect CRM information through suitable integration methods.'],
            ['workspace', 'Google Workspace', 'Support notifications, files and schedules across Google tools.'],
        ],
        'theme'   => 'dark',
    ],

    // * Why Media Clock -> home-new overview (the design's photo and four points;
    //   the line under the heading is the design's picture caption)
    'overview' => [
        'id'       => 'why-media-clock',
        'eyebrow'  => 'Why Media Clock',
        'title'    => 'Built for',
        'accent'   => 'Your Business.',
        'text'     => 'Thoughtful workflow design, from planning through rollout.',
        'points'   => [
            ['We Start with the Real Workflow', 'We talk to the people using the sheets before deciding what to build.'],
            ['We Fix the Data Structure', 'We organise records and permissions before adding automation.'],
            ['We Test with Real Scenarios', 'We check edge cases, field use and handoffs before rollout.'],
            ['We Help People Actually Use It', 'We make adoption, training and ongoing improvements part of delivery.'],
        ],
        'image'    => 'pages/appsheet/overview.webp',      // 1000 × 1251
        'image_sm' => 'pages/appsheet/overview-700.webp',  // 700 × 876
        'size'     => [1000, 1251],
        'size_sm'  => 700,
        'alt'      => 'Workspace collaboration and planning session',   // the design's alt text
        'theme'    => 'light',
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'Frequently asked questions',
        'title'   => 'A Few Things Worth Knowing',
        'lead'    => 'Clear answers to the questions businesses ask before building with Google AppSheet.',
        'items'   => [
            ['question' => 'How Is Google AppSheet Licensed?', 'answer' => 'Licensing depends on the number of users, features and data sources. We help you identify the plan your app needs.'],
            ['question' => 'Is Our Business Data Secure?', 'answer' => 'AppSheet provides access controls. We configure permissions and review data-source security for your workflow.'],
            ['question' => 'Can an AppSheet App Work Offline?', 'answer' => 'Yes, many apps can capture data offline and sync when connected again. We confirm which functions your app needs.'],
            ['question' => 'Can AppSheet Scale as Our Business Grows?', 'answer' => 'Often, yes. Fit depends on data size, complexity and integrations. We flag limitations during scoping.'],
            ['question' => 'How Long Does an AppSheet Project Take?', 'answer' => 'It depends on the workflows and data quality. After reviewing your requirements, we provide a delivery estimate.'],
        ],
    ],

    // * Let's talk AppSheet -> home-new enquiry band
    'contact' => [
        'eyebrow'      => 'Let’s talk AppSheet',
        'title'        => 'Ready to Replace',
        'accent'       => 'Messy Spreadsheets?',
        'text'         => 'Show us the spreadsheet or process slowing your team down.',
        // the design's next sentence ("In a scoping call, we will map the
        // workflow, check whether AppSheet fits and outline a sensible next
        // step.") as the band's three numbered notes
        'notes'        => ['Map the workflow in a scoping call', 'Check whether AppSheet fits', 'Outline a sensible next step'],
        'interest'     => 'Google AppSheet development',
        'page_context' => 'Google AppSheet development page',
        'theme'        => 'light',
    ],
];
