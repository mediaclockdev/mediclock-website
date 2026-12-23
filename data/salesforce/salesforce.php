<?php
/* ============================================================
   * Salesforce implementation page — content (salesforce-implementation.php)
   Copy from the "salesforce" design (dhairya0170.github.io/media-clock/salesforce.html).
   Headings and buttons are in Title Case and the hero title has no full
   stop, as on the CRM, Zoho and home pages. Images live in
   assets/images/pages/salesforce/ (from the design's pictures, cropped to
   16:9 for the services, square for the clouds, 4:3 for the overview).

   Every section of the design is on the page. Most are sections the site
   already has; the design's clouds, "Built for responsible growth" and
   "Honest platform guidance" have none, so they are the platform sections
   (includes/sections/platform/, shared with the Zoho page). Only the copy
   is here.
     hero      -> the CRM page's hero        (includes/sections/crm/hero.php)
     tools     -> the CRM page's tools strip (includes/sections/crm/tools.php):
                  the design's "Salesforce capabilities" pills
     overview  -> home-new overview          (includes/sections/home-new/overview.php)
     approach  -> home-new about band        (includes/sections/home-new/about.php):
                  the design's "Our approach", three principles
     services  -> home-new "What we do"      (includes/sections/home-new/services.php)
     clouds    -> platform picture panels    (includes/sections/platform/clouds.php)
     process   -> home-new "Our process"     (includes/sections/home-new/process.php)
     value     -> platform value columns     (includes/sections/platform/value.php):
                  the design's "Built for responsible growth"
     fit       -> platform "right fit"       (includes/sections/platform/fit.php):
                  the design's "Honest platform guidance"
     faq       -> the site's FAQ             (includes/components/faq.php)
     contact   -> home-new enquiry band      (includes/sections/home-new/contact.php)

   Not used from the design: its form's "What do you need help with?"
   menu (the site's enquiry form is the same on every page).
   ============================================================ */
return [
    // * false until the page is approved: it is then shown only at the test
    //   address /salesforce-test/ (noindex), and /salesforce-implementation/
    //   answers 404. Set true at launch (see salesforce-test.php)
    // 'live' => false,
    // live since 15 Dec 2026 (the test address /salesforce-test/ is gone)
    'live' => true,

    // * Hero (the CRM hero: home-new's hero with a photo)
    'hero' => [
        'eyebrow'      => 'Salesforce implementation & consulting',
        // the second line ends in orange; no full stop in a banner title
        'title_a'      => 'Salesforce, Architected',
        'title_b'      => 'to ',
        'title_accent' => 'Scale',
        'lead'         => 'We design and implement Salesforce around your sales, service and operational model, creating a governed platform that can grow with your organisation.',
        'cta'          => 'Book a Salesforce Scoping Call',
        'cta_2'        => 'Explore Salesforce Services',
        'cta_2_href'   => '#services',
        // 17 Dec: new banner picture (the laptop with Salesforce on screen),
        // so the hero no longer repeats the overview's team photo (tester item 18)
        // 'image'        => 'pages/salesforce/hero.webp',      // 1920 × 1080
        // 'image_sm'     => 'pages/salesforce/hero-960.webp',  // 960 × 540, phones
        'image'        => 'pages/salesforce/hero-desk.webp',      // 1920 × 806
        'image_sm'     => 'pages/salesforce/hero-desk-960.webp',  // 960 × 403, phones
    ],

    // * Tools strip at the foot of the hero: the design's "Salesforce capabilities"
    'tools' => [
        'label' => 'Salesforce capabilities',
        'items' => ['Sales Cloud', 'Service Cloud', 'Agentforce', 'Integrations'],
    ],

    // * Overview -> home-new overview, first band after the hero. Each point
    //   has a title, as in the design
    'overview' => [
        'eyebrow'  => 'Overview',
        'title'    => 'Salesforce Configured Around',
        'accent'   => 'How You Sell and Serve.',
        'text'     => 'We take an architecture-led approach, structuring your org around real commercial and service operations.',
        'points'   => [
            ['Built Around Your Sales Process', 'Pipelines, stages, and forecasting structured around how your team actually sells.'],
            ['Connected Service Workflows', 'Case routing, SLAs, and unified customer history for faster, cleaner resolution.'],
            ['Architected for Long-Term Scale', 'Clean data models and governance designed to evolve without technical debt.'],
        ],
        // 17 Dec: the design's portrait team photo, so all three people show
        // 'image'    => 'pages/salesforce/overview.webp',      // 1200 × 900
        // 'image_sm' => 'pages/salesforce/overview-800.webp',  // 800 × 600
        'image'    => 'pages/salesforce/overview-team.webp',      // 1000 × 1250
        'image_sm' => 'pages/salesforce/overview-team-700.webp',  // 700 × 875
        'size'     => [1000, 1250],
        'size_sm'  => 700,
        'alt'      => 'Business group reviewing a CRM workflow on a laptop',   // the design's alt text
        'theme'    => 'light',
    ],

    // * Our approach -> home-new about band: the design's three principles
    'approach' => [
        'id'      => 'approach',
        'number'  => '03',
        'label'   => 'Principles in every build',
        'eyebrow' => 'Our approach',
        'title'   => 'How We Build',
        'accent'  => 'on Salesforce.',
        'text'    => 'Three principles driving every implementation.',
        'pillars' => [
            ['Architecture Before Configuration', 'Define the operating model, data structure, permissions, governance, and platform roadmap before configuring Salesforce.'],
            ['Integrations Done Properly', 'Connect Salesforce with existing systems through maintainable, secure integrations rather than fragile short-term fixes.'],
            ['Support That Continues After Launch', 'Provide optimisation, health checks, managed services, and ongoing platform improvements as business requirements evolve.'],
        ],
        // dark: the overview (light) is the first band after the hero
        'theme'   => 'dark',
    ],

    // * What we do -> home-new "What we do" ($hn_services)
    'services' => [
        'eyebrow' => 'What we do',
        'title'   => 'Salesforce Capabilities',
        'accent'  => 'Built for Performance.',
        'intro'   => 'Comprehensive consulting, deployment, and ongoing support tailored to your operations.',
        'items'   => [
            [
                'title' => 'Implementation',
                'text'  => 'End-to-end deployment of Sales, Service, and Experience Cloud structured around your real processes.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/implementation.webp',
                'image' => 'pages/salesforce/services/square/implementation.webp',
                'alt'   => 'Team mapping a sales process with sticky notes on a meeting table',
            ],
            [
                'title' => 'Customisation',
                'text'  => 'Purpose-built objects, flows, permissions, and interfaces aligned with how your teams work.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/customisation.webp',
                'image' => 'pages/salesforce/services/square/customisation.webp',
                'alt'   => 'Consultant talking a client through workflow requirements at a desk',
            ],
            [
                'title' => 'Integrations',
                'text'  => 'Secure, maintainable connections between Salesforce and the systems your organisation depends on.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/integrations.webp',
                'image' => 'pages/salesforce/services/square/integrations.webp',
                'alt'   => 'Two colleagues sketching a system integration diagram on a glass wall',
            ],
            [
                'title' => 'Data Migration',
                'text'  => 'Structured cleansing, mapping, migration, and validation that protects data quality through launch.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/migration.webp',
                'image' => 'pages/salesforce/services/square/migration.webp',
                'alt'   => 'Specialist reviewing a Salesforce dashboard on a laptop with a colleague',
            ],
            [
                'title' => 'Agentforce and AI',
                'text'  => 'Practical AI and Agentforce use cases designed around governed data, clear controls, and measurable value.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/agentforce.webp',
                'image' => 'pages/salesforce/services/square/agentforce.webp',
                'alt'   => 'Consultant showing a client sales insights on a tablet',
            ],
            [
                'title' => 'Managed Services & Health Checks',
                'text'  => 'Ongoing optimisation, platform health reviews, administration, and support after implementation.',
                // was (17 Dec, square pictures from the zoho.html design): 'image' => 'pages/salesforce/services/managed.webp',
                'image' => 'pages/salesforce/services/square/managed.webp',
                'alt'   => 'Administrator and colleague reviewing a Salesforce system health check on screen',
            ],
        ],
        'theme'   => 'light',
    ],

    // * Salesforce clouds -> platform picture panels (square pictures)
    'clouds' => [
        'id'      => 'clouds',
        'eyebrow' => 'Salesforce clouds',
        'title'   => 'Clouds Designed Around',
        'accent'  => 'How You Operate.',
        'intro'   => 'We configure the right Salesforce capabilities around your sales, service, AI, and integration requirements.',
        'items'   => [
            [
                'title' => 'Sales Cloud',
                'text'  => 'Connect leads, opportunities, pipeline activity, and forecasting in one governed sales environment.',
                'image' => 'pages/salesforce/clouds/sales.webp',
                'alt'   => 'Sales leader presenting to two colleagues in a boardroom',
            ],
            [
                'title' => 'Service Cloud',
                'text'  => 'Bring case management, routing, SLAs, and customer history together for more consistent service delivery.',
                'image' => 'pages/salesforce/clouds/service.webp',
                'alt'   => 'Smiling customer service agent with a headset in a contact centre',
            ],
            [
                'title' => 'Agentforce',
                'text'  => 'Introduce controlled AI agents into suitable sales, service, and operational workflows with clear governance.',
                'image' => 'pages/salesforce/clouds/agentforce.webp',
                'alt'   => 'Executive reading a Salesforce analytics summary on a tablet at dusk',
            ],
            [
                'title' => 'Integrations',
                'text'  => 'Connect Salesforce with finance, ERP, marketing, support, and other operational platforms securely.',
                'image' => 'pages/salesforce/clouds/integrations.webp',
                'alt'   => 'Engineer connecting network cables in a server rack',
            ],
        ],
        // dark: what we do (light), this (dark), our process (light)
        'theme'   => 'dark',
    ],

    // * Our process -> home-new "Our process" ($hn_process)
    'process' => [
        'eyebrow' => 'Our process',
        'title'   => 'A Clear Path from Discovery',
        'accent'  => 'to Continuous Improvement.',
        'intro'   => 'A structured Salesforce delivery roadmap that keeps architecture, data quality, adoption, and long-term performance in view.',
        'steps'   => [
            ['Discover', 'Understand users, workflows, requirements, existing systems, risks, and the measures that will define success.'],
            ['Architect', 'Define the Salesforce data model, permissions, governance, cloud structure, and integration architecture before configuration begins.'],
            ['Build', 'Configure Salesforce, develop workflows, customise interfaces, and implement secure, maintainable integrations.'],
            ['Migrate and Test', 'Clean and migrate data, validate functionality, complete user acceptance testing, and prepare teams for launch.'],
            ['Launch and Optimise', 'Deploy the platform, monitor adoption, resolve early issues, and continuously improve Salesforce as requirements evolve.'],
        ],
        // light: clouds (dark), this (light), value (dark)
        'theme'   => 'light',
    ],

    // * Built for responsible growth -> platform value columns
    'value' => [
        'id'      => 'value',
        'eyebrow' => 'Built for responsible growth',
        'title'   => 'More Than a CRM.',
        'accent'  => 'A Governed Operating Platform.',
        'intro'   => 'The value of Salesforce comes from connecting customer activity, operational workflows, and decision-making without losing control as complexity increases.',
        'items'   => [
            ['One Reliable Customer View', 'Bring sales, service, and customer activity into a structured source of truth for teams and leadership.'],
            ['Automation with Governance', 'Reduce repetitive work while keeping permissions, approvals, data quality, and accountability clearly defined.'],
            ['A Platform That Can Evolve', 'Build a maintainable foundation for new teams, integrations, workflows, and AI capabilities over time.'],
        ],
        // dark: our process (light), this (dark), right fit (light)
        'theme'   => 'dark',
    ],

    // * Honest platform guidance -> platform "right fit"
    'fit' => [
        'id'        => 'comparison',
        'eyebrow'   => 'Honest platform guidance',
        'title'     => 'Is Salesforce',
        'accent'    => 'the Right Fit?',
        'intro'     => 'We build across CRM and custom platforms, so we will tell you plainly when Salesforce is the right choice and when it is not.',
        'best'      => [
            'label'  => 'Best fit',
            'title'  => 'Choose Salesforce',
            'points' => [
                'Complex sales or service operations',
                'Strong governance and permissions',
                'Deep integrations and automation',
                'Long-term enterprise scale',
            ],
        ],
        'alt_label' => 'Or consider an alternative',
        // no 'page': the link opens the enquiry form (no Odoo page
        // yet). Zoho and AppSheet link to their own pages
        'alternatives' => [
            // ['name' => 'Zoho', 'text' => 'Connected suite, faster rollout and lower ownership cost.', 'link' => 'Explore Zoho'],
            ['name' => 'Zoho', 'text' => 'Connected suite, faster rollout and lower ownership cost.', 'link' => 'Explore Zoho', 'page' => 'zoho-implementation'],
            ['name' => 'Odoo', 'text' => 'Inventory, manufacturing and broader ERP requirements.', 'link' => 'Explore Odoo'],
            ['name' => 'AppSheet', 'text' => 'Quick internal apps built around existing data and workflows.', 'link' => 'Explore AppSheet', 'page' => 'google-appsheet-development'],
            ['name' => 'Custom Software', 'text' => 'Proprietary products and workflows that need a tailored system.', 'link' => 'Explore Custom'],
        ],
        // light: value (dark), this (light), FAQ (dark)
        'theme'     => 'light',
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'Frequently asked questions',
        'title'   => 'Questions About Building on Salesforce',
        'lead'    => 'Clear answers about implementation, licensing, data, integrations, AI, and support after launch.',
        'items'   => [
            ['question' => 'How Long Does a Salesforce Implementation Take?', 'answer' => 'Timing depends on the number of clouds, integrations, data sources, workflows, and user groups involved. We establish the scope, architecture, delivery stages, and realistic timeline during discovery before configuration begins.'],
            ['question' => 'How Much Does Implementation Cost, and Are Salesforce Licences Included?', 'answer' => 'Implementation is scoped separately from Salesforce subscription licences. Cost is shaped by architecture, configuration, custom development, integrations, migration, testing, and training. We provide a clear implementation scope before work starts.'],
            ['question' => 'Can You Implement Agentforce and AI Capabilities?', 'answer' => 'Yes. We identify practical use cases, assess data readiness, define permissions and controls, and implement Agentforce or AI workflows where they create measurable operational value.'],
            ['question' => 'Can You Migrate Data from Our Current CRM or Spreadsheets?', 'answer' => 'Yes. Migration can include data profiling, cleansing, field mapping, transformation, test migrations, validation, and final cutover from existing CRMs, databases, or spreadsheets.'],
            ['question' => 'Can Salesforce Integrate with Our Existing Business Systems?', 'answer' => 'Yes. We design maintainable integrations with suitable APIs and middleware so Salesforce can exchange data with finance, ERP, marketing, support, identity, and other operational platforms.'],
            ['question' => 'What Support Do You Provide After Launch?', 'answer' => 'Post-launch support can include issue resolution, administration, optimisation, platform health checks, release planning, user support, and managed services as your Salesforce environment evolves.'],
        ],
    ],

    // * Get started -> home-new enquiry band ($hn_contact)
    'contact' => [
        'eyebrow'      => 'Get started',
        'title'        => 'Ready to Architect Salesforce',
        'accent'       => 'Around Your Organisation?',
        'text'         => 'Share your goals and current systems. We will help define the right Salesforce scope and next step.',
        // the design has no notes here; the same three as the Zoho page
        'notes'        => ['30-minute discovery call, no obligation', 'Honest platform and scope recommendation', 'Clear timeline and practical roadmap'],
        'interest'     => 'Salesforce implementation',
        'page_context' => 'Salesforce implementation page',
        // the design's button text wraps onto two lines on phones; the form keeps
        // the site's own "Send Project Enquiry", as on the CRM and Zoho pages
        // 'button'       => 'Book a Salesforce Consultation',
        // light: FAQ (dark), this (light), footer (dark)
        'theme'        => 'light',
    ],
];
