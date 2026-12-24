<?php
/* ============================================================
   * Custom software development page — content (custom-software-development.php)
   Copy from the "custom software development" design
   (dhairya0170.github.io/media-clock/custom software development.html).
   Headings and buttons are in Title Case and the hero title has no full
   stop, as on the CRM, Zoho and Salesforce pages.

   Every section is one the site already has (only the copy is here):
     hero        -> the CRM page's hero            (includes/sections/crm/hero.php)
     overview    -> home-new overview              (includes/sections/home-new/overview.php)
     why         -> platform value columns         (includes/sections/platform/value.php):
                    the design's "Why custom", four columns
     services    -> home-new "What we do"          (includes/sections/home-new/services.php):
                    the design's "What we build"
     process     -> home-new "Our process"         (includes/sections/home-new/process.php)
     stack       -> home-new ecosystem             (includes/sections/home-new/ecosystem.php):
                    the design's "Tech stack", each layer's tools as tags
     work        -> home-new projects              (includes/sections/home-new/work.php):
                    the design's "Selected work" and "Featured case studies"
                    in one, with the homepage's real projects. The design's
                    projects (logistics portal, finance platform, field app,
                    "Operations Platform", "Customer Portal") are examples,
                    not Media Clock work, so they are not shown
     about       -> home-new about band            (includes/sections/home-new/about.php):
                    the design's "Why Media Clock", its labels as tags
     engagement  -> platform picture panels        (includes/sections/platform/clouds.php):
                    the design's "Engagement models"
     faq         -> the site's FAQ                 (includes/components/faq.php)
     contact     -> home-new enquiry band          (includes/sections/home-new/contact.php)

   Not used from the design: its form's "What do you need help with?" menu
   (the site's enquiry form is the same on every page).

   PICTURES: the page's own since 24 Dec 2026, in
   assets/images/pages/custom-software/ (they were stand-ins from other
   pages; the old paths are kept commented out below).
   ============================================================ */
return [
    // * false until the page is approved: the page works at
    //   /custom-software-development/ but is kept out of Google (noindex, no
    //   canonical), out of the sitemap and unlinked from the menu and footer.
    //   Set true at launch (and add it to the sitemap and the menu).
    // 'live' => false,
    'live' => true, // public since 23 Dec 2026 (sitemap.xml, data/shared/services.php)

    // * Hero (the CRM hero: home-new's hero with a photo)
    'hero' => [
        'eyebrow'      => 'Custom software development',
        // the design's "Software built around how you work." on two lines,
        // the second in orange; no full stop in a banner title
        'title_a'      => 'Software Built Around',
        'title_b'      => '',
        'title_accent' => 'How You Work',
        'lead'         => 'Web applications, internal tools, APIs and platforms, designed and built around how your business really works.',
        'cta'          => 'Book a Free Scoping Call',
        'cta_2'        => 'See What We Build',
        'cta_2_href'   => '#services',
        // the page's own picture (24 Dec), 1920 × 1080 + 960 × 540; was a
        // stand-in, the web application page's hero:
        // 'image'        => 'pages/web-application/hero.webp',
        // 'image_sm'     => 'pages/web-application/hero.webp',
        'image'        => 'pages/custom-software/hero.webp',
        'image_sm'     => 'pages/custom-software/hero-960.webp',
    ],

    // * Overview -> home-new overview, first band after the hero
    'overview' => [
        'eyebrow'  => 'Overview',
        'title'    => 'Software That Fits',
        'accent'   => 'Your Business.',
        'text'     => 'We design and build custom web and mobile software around your processes, so your team works faster with tools made for them.',
        'points'   => [
            'Businesses held back by disconnected tools and manual work.',
            'Teams with a clear idea who need a reliable partner to build it.',
            'Companies that need a mobile app or portal their customers can use.',
        ],
        // the page's own picture (24 Dec), 1200 × 900 + 800 × 600; was a
        // stand-in, the Zoho page's:
        // 'image'    => 'pages/zoho/overview.webp',
        // 'image_sm' => 'pages/zoho/overview-800.webp',
        // 'alt'      => 'Team discussing a software project around a laptop',
        'image'    => 'pages/custom-software/overview.webp',
        'image_sm' => 'pages/custom-software/overview-800.webp',
        'alt'      => 'Three colleagues planning software screens on paper around a table',
        'theme'    => 'light',
    ],

    // * Why custom -> platform value columns (four)
    'why' => [
        'id'      => 'why-custom',
        'eyebrow' => 'Why custom',
        // 'title'   => 'When Standard Software Starts',
        // 'accent'  => 'Holding You Back.',
        // the orange part starts at "Starts", as in the design (23 Dec)
        'title'   => 'When Standard Software',
        'accent'  => 'Starts Holding You Back.',
        'split'   => true,   // the design's look, see platform/reasons.php
        'intro'   => 'Ready-made tools can help you get started. As your business grows, disconnected systems and manual work begin costing more than software built properly around you.',
        'items'   => [
            ['Rigid Workflows', 'Stop changing the way your team works to fit someone else’s product.'],
            ['Disconnected Tools', 'Bring scattered apps, spreadsheets and data into one reliable system.'],
            ['Scaling Limits', 'Remove the bottlenecks that appear as customer demand, data and teams grow.'],
            ['Rising Software Costs', 'Reduce compounding licence fees and invest in technology your business controls.'],
        ],
        // dark: overview (light), this (dark), selected work (light)
        'theme'   => 'dark',
    ],

    // * Selected work -> platform/selected.php (23 Dec): the design's own
    //   content, with pictures from the homepage's recent projects. To change
    //   one, put another path in 'image' (its phone copy is …-900.webp)
    'selected' => [
        'eyebrow' => 'Selected work',
        'title'   => 'Custom Software',
        'accent'  => 'Delivered at Scale.',
        'intro'   => 'A look at bespoke platforms, internal tools and integrations engineered around real business needs.',
        'items'   => [
            [
                'title'  => 'Logistics Operations Portal',
                'type'   => 'Logistics · Web app',
                'text'   => 'One place for live route tracking, dispatch, driver workflows and operational reporting.',
                'result' => 'Faster, clearer dispatch',
                'image'  => 'pages/home-new/work/richards-aluminium-platform.webp',
                'alt'    => 'Richards Aluminium sliding window designer with dimensions and panels, shown on a desktop screen and a phone',
            ],
            [
                'title'  => 'Financial Management Platform',
                'type'   => 'Finance · SaaS platform',
                'text'   => 'Forecasting, reconciliation and reporting tools built around complex finance workflows.',
                'result' => 'Reliable data at scale',
                'image'  => 'pages/home-new/work/tas-precision.webp',
                'alt'    => 'Tas Precision job management dashboard with jobs, claims and upcoming appointments, shown on a desktop screen and a phone',
            ],
            [
                'title'  => 'Field Operations Application',
                'type'   => 'Operations · Mobile & API',
                'text'   => 'A practical mobile experience connected directly to scheduling, inventory and core systems.',
                'result' => 'Less manual administration',
                'image'  => 'pages/home-new/work/hazcom.webp',
                'alt'    => 'HazCom safety dashboard with hazard reports and an employee directory, shown on a desktop screen and a phone',
            ],
        ],
        'more'    => 'Visit Portfolio',
        // light: why custom (dark), this (light), what we build (dark)
        'theme'   => 'light',
    ],

    // * What we build -> platform/solutions.php (23 Dec, as in the design:
    //   titles and texts only). 'ratio', 'intro', 'image' and 'alt' are only
    //   for the old design with a picture (platform/services.php)
    'services' => [
        'ratio'   => '4 / 3',   // What we do frame: these pictures are 16:9 (Zoho and Salesforce use square ones)
        'eyebrow' => 'What we build',
        // 'title'   => 'Custom Software for Every',
        // 'accent'  => 'Part of Your Business.',
        // the orange part starts at "Every", as in the design (23 Dec)
        'title'   => 'Custom Software for',
        'accent'  => 'Every Part of Your Business.',
        'intro'   => 'Web and mobile software, portals, internal tools, platforms and integrations, built around how your teams and customers work.',
        'items'   => [
            [
                'title' => 'Web Applications',
                'text'  => 'Secure browser-based software built around complex workflows, teams and customer needs.',
                'image' => 'pages/home-new/services/website-showcase.webp',
                'alt'   => 'Web application shown on a desktop screen',
            ],
            [
                'title' => 'Mobile Applications',
                'text'  => 'Reliable iOS and Android experiences for customers, field teams and daily operations.',
                'image' => 'pages/home-new/services/mobile-app.webp',
                'alt'   => 'Mobile app screens on a phone',
            ],
            [
                'title' => 'Customer Portals',
                'text'  => 'Simple self-service spaces for bookings, accounts, documents, payments and support.',
                'image' => 'pages/home-new/services/crm-hub.webp',
                'alt'   => 'Customer account dashboard with bookings and documents',
            ],
            [
                'title' => 'Internal Tools and Automation',
                'text'  => 'Purpose-built tools that replace spreadsheets, repeated data entry and manual handovers.',
                'image' => 'pages/home-new/services/business-workflow.webp',
                'alt'   => 'Automated business workflow connecting tasks and approvals',
            ],
            [
                'title' => 'Business Platforms',
                'text'  => 'Scalable software foundations designed to support growing teams, services and customers.',
                'image' => 'pages/home-new/services/inspection-platform.webp',
                'alt'   => 'Business platform dashboard used by a growing team',
            ],
            [
                'title' => 'APIs and Integrations',
                'text'  => 'Dependable connections between your CRM, accounting, payments and existing systems.',
                'image' => 'pages/home-new/services/systems-synced.webp',
                'alt'   => 'Business systems connected and kept in sync',
            ],
        ],
        // dark, as in the design (18 Dec; was light): selected work (light),
        // this (dark), our process (light)
        // 'theme'   => 'light',
        'theme'   => 'dark',
    ],

    // * Our process -> home-new "Our process" (six steps)
    'process' => [
        'eyebrow' => 'Our process',
        'title'   => 'A Clear Path from',
        'accent'  => 'Idea to Impact.',
        'intro'   => 'A practical software workflow that keeps decisions clear, delivery visible and your team involved from discovery through long-term improvement.',
        'steps'   => [
            ['Discovery', 'Mapping workflows, user needs and business goals before defining the right solution.'],
            ['Planning & Design', 'Shaping the architecture, prototypes and clear UI/UX specifications for your software.'],
            ['Development', 'Building scalable, maintainable software in reviewable sprints with regular progress updates.'],
            ['Testing', 'Validating functionality, security and performance before the software reaches your team.'],
            ['Launch', 'Managing deployment, data migration and onboarding so the transition stays controlled.'],
            ['Support & Improvement', 'Monitoring performance, optimising workflows and adding useful features as your business grows.'],
        ],
        // light, as in the design (18 Dec; was dark): this (light), tech stack (dark)
        // 'theme'   => 'dark',
        'theme'   => 'light',
    ],

    // * Tech stack -> platform/techstack.php (23 Dec, as in the design): the
    //   'cards'. 'suite', 'apps' and 'sticky' are only for the old look
    //   (home-new ecosystem: a card on the left, a row for each layer)
    'stack' => [
        'id'      => 'tech-stack',
        'eyebrow' => 'Tech stack',
        'title'   => 'Modern Foundations',
        'accent'  => 'Built to Last.',
        'intro'   => 'Reliable frameworks, cloud infrastructure and mobile technologies selected around your product, team and long-term growth.',
        'suite'   => [
            'pill'       => 'Five layers',
            'title'      => 'One Connected Stack',
            'text'       => 'Interface, core logic, data, infrastructure and mobile, selected around your product, team and long-term growth.',
            'more'       => '23',
            'more_label' => 'technologies',
        ],
        // [short code, layer, text, tools]
        'apps'    => [
            ['UI', 'Frontend', 'Fast, accessible interfaces built for complex customer and operational workflows.', ['React', 'Next.js', 'TypeScript', 'Vue.js', 'Tailwind CSS']],
            ['API', 'Backend', 'Secure APIs and services engineered for reliability, clear maintenance and growth.', ['Node.js', 'Python', '.NET', 'Go', 'GraphQL']],
            ['DB', 'Databases', 'Structured, dependable data systems designed for reporting, search and real-time use.', ['PostgreSQL', 'MongoDB', 'Redis', 'MySQL']],
            ['OPS', 'Cloud and DevOps', 'Automated deployments, secure environments and infrastructure that scales with demand.', ['AWS', 'Google Cloud', 'Azure', 'Docker', 'Kubernetes']],
            ['APP', 'Mobile', 'Reliable iOS and Android applications for customers, teams and field operations.', ['React Native', 'Flutter', 'Swift', 'Kotlin']],
        ],
        'cards'   => [
            ['label' => 'Interface layer', 'title' => 'Frontend', 'text' => 'Fast, accessible interfaces built for complex customer and operational workflows.', 'tools' => ['React', 'Next.js', 'TypeScript', 'Vue.js', 'Tailwind CSS']],
            ['label' => 'Core logic', 'title' => 'Backend', 'text' => 'Secure APIs and services engineered for reliability, clear maintenance and growth.', 'tools' => ['Node.js', 'Python', '.NET', 'Go', 'GraphQL']],
            ['label' => 'Data layer', 'title' => 'Databases', 'text' => 'Structured, dependable data systems designed for reporting, search and real-time use.', 'tools' => ['PostgreSQL', 'MongoDB', 'Redis', 'MySQL']],
            ['label' => 'Infrastructure', 'title' => 'Cloud and DevOps', 'text' => 'Automated deployments, secure environments and infrastructure that scales with demand.', 'tools' => ['AWS', 'Google Cloud', 'Azure', 'Docker', 'Kubernetes']],
            ['label' => 'Mobile delivery', 'title' => 'Mobile', 'text' => 'Reliable iOS and Android applications for customers, teams and field operations.', 'tools' => ['React Native', 'Flutter', 'Swift', 'Kotlin']],
        ],
        // dark, as in the design and like the Zoho page's apps (18 Dec; was
        // light): our process (light), this (dark), case studies (light)
        // 'theme'   => 'light',
        'theme'   => 'dark',
        // the card is only as tall as its content (it was stretched to the
        // rows, leaving a gap) and stays in view as the rows scroll (16 Dec)
        'sticky'  => true,
    ],

    // * Featured case studies -> platform/cases.php (23 Dec): the design's own
    //   content, with pictures of three of our projects. Every card opens the
    //   portfolio for now; add 'url' => '…' to a card once it has its own page.
    //   'title_end' is only for the old look (home-new projects)
    'work' => [
        'eyebrow' => 'Featured case studies',
        'title'   => 'Software Built Around',
        'accent'  => 'Real Business Challenges.',
        'intro'   => 'Explore custom platforms and applications designed to simplify operations, support teams and improve the customer experience.',
        'cards'   => [
            [
                'title' => 'Total Inspection',
                'type'  => 'Inspections · Mobile & Web',
                'text'  => 'A custom inspection management platform helping field teams capture findings, produce reports and manage operational workflows across mobile and desktop.',
                'image' => 'pages/custom-software/work/total-inspections.webp',
                'alt'   => 'Total Inspection mobile application and management dashboard',
            ],
            [
                'title' => 'Operations Platform',
                'type'  => 'Operations · Web Platform',
                'text'  => 'A centralised business platform designed to replace disconnected tools, automate repetitive work and give teams clearer operational visibility.',
                'image' => 'pages/custom-software/work/instrowest.webp',
                'alt'   => 'Calibration management dashboard and checklist, shown on a desktop screen and a phone',
            ],
            [
                'title' => 'Customer Portal',
                'type'  => 'Customer Experience · Portal',
                'text'  => 'A secure self-service experience built to simplify customer communication, documents, bookings and account management in one place.',
                'image' => 'pages/custom-software/work/trevor.webp',
                'alt'   => 'Safety audit platform, shown on a desktop screen and a phone',
            ],
        ],
        'title_end' => '',   // nothing after the orange part (the homepage's: "Projects")
        'more'    => 'View All Case Studies',
        // white, as on the homepage: tech stack (dark), this, why Media Clock (dark)
        // (18 Dec; the soft grey band was only on this page)
        // 'mist'    => true,
    ],

    // * Why Media Clock -> home-new about band: the years since 2017, the
    //   design's four columns, each with its label as a tag
    'about' => [
        'id'      => 'why-media-clock',
        'number'  => str_pad((string) max(1, (int) date('Y') - 2017), 2, '0', STR_PAD_LEFT),
        'label'   => 'Years of thoughtful delivery',
        'eyebrow' => 'Why Media Clock',
        'title'   => 'One Team. Clear Ownership.',
        'accent'  => 'From First Brief to Future Releases.',
        'text'    => 'Strategy, design, development and support stay connected, so decisions are faster and responsibility is always clear.',
        'pillars' => [
            ['Built for Australian Businesses.', 'Clear communication, practical working hours and a team that understands the local business environment.', 'Local collaboration'],
            ['No Hand-Offs Between Agencies.', 'Strategy, UI/UX, engineering, testing and launch remain under one delivery team.', 'One connected team'],
            ['You Always Know What Is Happening.', 'Reviewable milestones, regular demonstrations and direct access to the people building the product.', 'Visible delivery'],
            ['Support Does Not End at Launch.', 'Maintenance, monitoring and future releases keep the software useful as the business changes.', 'Long-term ownership'],
        ],
        // dark: case studies (light), this (dark), engagement models (light)
        'theme'   => 'dark',
    ],

    // * Engagement models -> platform engagement rows (18 Dec; was the picture
    //   panels, whose 'title' and 'text' lines are kept commented out)
    'engagement' => [
        'id'      => 'engagement',
        'eyebrow' => 'Engagement models',
        'title'   => 'Choose the Way',
        'accent'  => 'We Build Together.',
        'intro'   => 'Whether the scope is defined or still evolving, we structure the engagement around your product, priorities and internal capacity.',
        'items'   => [
            [
                // 'title'  => 'Defined Project',
                // 'text'   => 'A clear scope with a clear path to launch. Best for MVPs, portals and focused software projects with agreed requirements, deliverables and timelines.',
                'label'   => 'Defined project',
                'heading' => 'A Clear Scope with a Clear Path to Launch.',
                'text'    => 'Best for MVPs, portals and focused software projects with agreed requirements, deliverables and timelines.',
                'points' => ['Agreed scope and milestones', 'Defined timeline and investment', 'Structured reviews and handover'],
                // the design's own photo (18 Dec), 1200 × 800 + 800 wide; was a stand-in:
                // 'image'  => 'pages/salesforce/clouds/sales.webp',
                // 'alt'    => 'Project lead presenting a plan to two colleagues',
                'image'   => 'pages/custom-software/engagement/defined-project.webp',
                'alt'     => 'Project lead presenting a scope and timeline to two colleagues',
            ],
            [
                // 'title'  => 'Flexible Delivery',
                // 'text'   => 'A consistent team for an evolving product. Best for larger platforms and products that need continuous design, engineering and changing priorities.',
                'label'   => 'Flexible delivery',
                'heading' => 'A Consistent Team for an Evolving Product.',
                'text'    => 'Best for larger platforms and products that need continuous design, engineering and changing priorities.',
                'points' => ['Dedicated design and development capacity', 'Flexible sprint priorities', 'Direct collaboration with your team'],
                // the design's own photo (18 Dec), 1200 × 800 + 800 wide; was a stand-in:
                // 'image'  => 'pages/salesforce/clouds/integrations.webp',
                // 'alt'    => 'Engineer working on connected systems',
                'image'   => 'pages/custom-software/engagement/flexible-delivery.webp',
                'alt'     => 'Software team reviewing a sprint board together',
            ],
            [
                // 'title'  => 'Continuous Improvement',
                // 'text'   => 'Keep your software reliable after launch. Best for businesses that need dependable maintenance, monitoring and continued feature development.',
                'label'   => 'Continuous improvement',
                'heading' => 'Keep Your Software Reliable After Launch.',
                'text'    => 'Best for businesses that need dependable maintenance, monitoring and continued feature development.',
                'points' => ['Maintenance and security updates', 'Monitoring and performance optimisation', 'New features and integrations'],
                // the design's own photo (18 Dec), 1200 × 800 + 800 wide; was a stand-in:
                // 'image'  => 'pages/salesforce/clouds/agentforce.webp',
                // 'alt'    => 'Manager reviewing a software performance summary on a tablet',
                'image'   => 'pages/custom-software/engagement/continuous-improvement.webp',
                'alt'     => 'Team monitoring and improving a live software platform',
            ],
        ],
        'cta'     => 'Discuss Your Project',
        'cta_href'=> '#contact',
        // light: why Media Clock (dark), this (light), FAQ (dark)
        'theme'   => 'light',
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'Frequently asked questions',
        'title'   => 'Questions Before We Start?',
        'lead'    => 'Clear answers about scope, timing, ownership, integrations and what happens after launch.',
        'items'   => [
            ['question' => 'How Much Does Custom Software Development Cost?', 'answer' => 'The investment depends on the scope, number of platforms, integrations, data requirements and complexity. We define priorities during discovery, then provide a clear proposal with deliverables, stages and costs before development begins.'],
            ['question' => 'How Long Does a Custom Software Project Take?', 'answer' => 'A focused MVP may take a few months, while a larger platform is usually delivered across planned stages. The timeline is confirmed after discovery and includes design, development, testing, launch and onboarding.'],
            ['question' => 'Will We Own the Software and Source Code?', 'answer' => 'Ownership terms are documented in the project agreement. After final payment, clients generally own the custom source code and project deliverables, excluding licensed third-party tools, frameworks and components.'],
            ['question' => 'Can You Integrate with Our Existing Systems?', 'answer' => 'Yes. We can connect custom software with CRMs, accounting platforms, payment providers, internal databases and third-party APIs, subject to the access and capabilities those systems provide.'],
            ['question' => 'What Happens After Launch?', 'answer' => 'We can continue with monitoring, maintenance, security updates, performance optimisation, issue resolution and planned feature development through an ongoing support engagement.'],
            ['question' => 'Can You Improve or Rebuild Existing Software?', 'answer' => 'Yes. We can review an existing product, identify technical and usability issues, improve selected areas or plan a staged rebuild that reduces disruption to current users and operations.'],
        ],
    ],

    // * Start a conversation -> home-new enquiry band
    'contact' => [
        'eyebrow'      => 'Start a conversation',
        'title'        => 'Ready for Software That',
        'accent'       => 'Works Properly?',
        'text'         => 'Tell us about your processes, team and current tools. We’ll recommend a practical custom software approach, clear next steps and realistic timing.',
        'notes'        => ['Free scoping call', 'Practical software advice', 'Clear next steps'],
        'interest'     => 'Custom software development',
        'page_context' => 'Custom software development page',
        // the form keeps the site's own "Send Project Enquiry", as on the
        // CRM, Zoho and Salesforce pages (the design's: "Book a free scoping call")
        // light, as in the design (23 Dec; was dark): FAQ (dark), this (light), footer (dark)
        // 'theme'        => 'dark',
        'theme'        => 'light',
    ],
];
