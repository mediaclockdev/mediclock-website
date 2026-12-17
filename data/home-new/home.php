<?php
/* ============================================================
   * Homepage (new design) — content for home-new.php
   Read by the sections in includes/sections/home-new/.
   Order here = order on screen. Images are under assets/images/.
   ============================================================ */
return [
    /* * Hero : three rotating slides. The headline is typed out line by line
       ('a' white, 'b' orange) by assets/js/home-new.js; 'bg' is the full-bleed
       picture behind it. The first slide is also rendered in the HTML, so the
       page reads correctly before (or without) JavaScript. */
    /* * Hero : one background for every slide — the rotating globe video.
       Only the slide text changes; the slides' 'bg' pictures are no longer
       shown (hero.php). The video is mediaclockherosection.mp4 played forward
       then backward, so the loop has no jump, re-encoded without sound at
       near-source quality (x264 CRF 18). The source cuts the globe's right
       edge, so the frame is 160px wider (1440x720) and that strip rebuilds
       the edge and its glow from the globe's matching left side, mirrored. */
    /* back to the blue globe (mediaclockherosection.mp4, as asked on 10 Dec) */
    'hero_video' => [
        // 'src'    => 'assets/videos/home-hero-globe.mp4', // 1440 wide, 6.6 MB: most of the page's weight
        // same video re-encoded for speed (x264 CRF 30/31, faststart): looks the same behind the tint
        // 'src'       => 'assets/videos/home-hero-globe-1280.mp4', // 0.57 MB, tablets and up
        // 'src_small' => 'assets/videos/home-hero-globe-854.mp4',  // 0.24 MB, phones
        /* too blurry (feedback 11 Dec): both now full 1440 size, at much
           higher quality (x264 veryslow, CRF 26 / 28). The video only starts
           downloading once the page has loaded (home-new.js), so its size
           doesn't count against the speed score. Phones show the same
           pixels (a narrow slice of the frame), so they need the full size
           too, just a little more compressed. */
        'src'       => 'assets/videos/home-hero-globe-1440.mp4',       // 1.6 MB, tablets and up
        'src_small' => 'assets/videos/home-hero-globe-1440-phone.mp4', // 1.1 MB, phones
        // 'poster' => 'pages/home-new/hero/globe-poster.webp', // its first frame (1440 wide, 66 KB)
        'poster' => 'pages/home-new/hero/globe-poster-1280.webp', // the same frame, 1280 wide, 20 KB
    ],
    /* LOCAL TEST (16 Dec 2026): true = the 3D holographic background
       (assets/js/hero-3d.js, from holographic_3d_hero_background.html) in
       place of the globe video above; false = the globe video. */
    'hero_3d' => true,
    /* the orange globe (media clock orange globe.mp4), handled the
       same way — forward then backward (its own loop jumps), no sound,
       x264 CRF 18. Its globe sits inside the frame, so no widening needed.
       To use it again, swap this for the entry above.
    'hero_video' => [
        'src'    => 'assets/videos/home-hero-globe-orange.mp4',
        'poster' => 'pages/home-new/hero/globe-orange-poster.webp', // its first frame
    ],
    */

    'hero' => [
        /* order: mobile apps, CRM, websites (digital marketing slide removed) */
        /* order (17 Dec): CRM, mobile apps, websites. The CRM slide's
           headline is the homepage H1 from the SEO sheet; it is longer than the
           others, so 'k' scales its type down to fit the same two lines (the
           title keeps its height, so nothing below moves between slides). */
        // [
        //     'tag' => '01 · Web development',
        //     'a'   => 'Websites that',
        //     'b'   => 'win customers.',
        //     'sub' => 'Fast, beautiful websites and web platforms built around your goals, designed to earn trust and drive enquiries.',
        //     'bg'  => 'pages/home-new/hero/web-development.webp',
        // ],
        // [
        //     'tag' => '02 · App development',
        //     'a'   => 'Apps people',
        //     'b'   => 'love to use.',
        //     'sub' => 'Reliable iOS and Android apps designed for everyday use, from the first prototype to a confident launch.',
        //     'bg'  => 'pages/home-new/hero/app-development.webp',
        // ],
        // [
        //     'tag' => '03 · Digital marketing',
        //     'a'   => 'Growth you',
        //     'b'   => 'can measure.',
        //     'sub' => 'SEO, content and campaigns tied to real business outcomes, so the right people find you and take action.',
        //     'bg'  => 'pages/home-new/hero/digital-marketing.webp',
        // ],
        /* four slides (17 Dec, SEO sheet): mobile apps, custom software, CRM,
           AI. Each headline and description is from the sheet; the first
           slide's headline is the homepage H1. The three slides before
           (CRM, apps, websites) are kept below, commented out. */
        [
            'tag' => '01 · Mobile app development',
            // 'a'   => 'Custom Mobile App Development',   // line 1 ran past the column
            // 'b'   => 'for iOS & Android',
            'a'   => 'Custom Mobile App',
            'b'   => 'Development for iOS & Android',
            'sub' => 'We design and develop mobile applications that turn your ideas into engaging digital experiences.',
            'bg'  => 'pages/home-new/hero/app-development.webp',
        ],
        [
            'tag' => '02 · Custom software',
            'a'   => 'Custom Software',
            'b'   => 'Development Solutions',
            'sub' => 'Build scalable software tailored to your business processes, requirements and goals.',
            'bg'  => 'pages/home-new/hero/web-development.webp',
        ],
        [
            'tag' => '03 · CRM implementation & integration',
            'a'   => 'CRM Implementation',
            'b'   => '& Integration Services',
            'sub' => 'Streamline customer management and connect your business systems with the right CRM solution.',
            'bg'  => 'pages/home-new/hero/crm-integration.webp',
        ],
        [
            'tag' => '04 · AI & automation',
            'a'   => 'AI Development & Business',
            'b'   => 'Automation Solutions',
            'sub' => 'Automate repetitive tasks and create smarter workflows with practical AI solutions.',
            'bg'  => 'pages/home-new/hero/app-development.webp',
        ],
        // [
        //     // 'tag' => '02 · CRM implementation & integration',
        //     'tag' => '01 · CRM implementation & integration',
        //     // 'a'   => 'One view of',
        //     // 'b'   => 'every customer.',
        //     // 'a'   => 'One View of',
        //     // 'b'   => 'Every Customer',
        //     // 'sub' => 'CRM setup and integrations that bring your leads, emails, calls and sales tools together in one place.',
        //     'a'   => 'Custom Software, Mobile App,',
        //     'b'   => 'CRM & AI Solutions',
        //     'sub' => 'CRM Implementation & Integration sets up and integrates your CRM with tools that bring your leads, emails, calls, and sales activities together in one place.',
        //     // 'k'   => 0.62,   // (one size for every slide now: home-new.css)
        //     'bg'  => 'pages/home-new/hero/crm-integration.webp',
        // ],
        // [
        //     // 'tag' => '01 · App development',
        //     'tag' => '02 · App development',
        //     // 'a'   => 'Apps people',
        //     // 'b'   => 'love to use.',
        //     /* Title Case, no full stop (tester feedback) */
        //     'a'   => 'Apps People',
        //     'b'   => 'Love to Use',
        //     'sub' => 'Reliable iOS and Android apps designed for everyday use, from the first prototype to a confident launch.',
        //     'bg'  => 'pages/home-new/hero/app-development.webp',
        // ],
        // [
        //     'tag' => '03 · Web development',
        //     // 'a'   => 'Websites that',
        //     // 'b'   => 'win customers.',
        //     'a'   => 'Websites That',
        //     'b'   => 'Win Customers',
        //     'sub' => 'Fast, beautiful websites and web platforms built around your goals, designed to earn trust and drive enquiries.',
        //     'bg'  => 'pages/home-new/hero/web-development.webp',
        // ],
    ],

    /* * Hero : the three proof points under the buttons */
    'proof' => [
        // ['100s', 'projects delivered'],
        ['100+', 'projects delivered'],
        // ['2017', 'established in Australia'],
        /* the same claim as the ad pages' "★★★★★ Google reviews" note
           (data/landing/common.php); every review quoted there is 5 stars */
        // ['5★', 'Google reviews'],
        // ['★★★★★', 'Google reviews'],
        // ['End-to-End', 'strategy to launch'],
        /* a third entry 'google' shows the Google 'G' and gold stars after the figure */
        ['4.9', 'from 200+ reviews', 'google'],
        ['Built to Scale', 'technology that grows with you'],
    ],

    /* * Client logos : the band under the hero, sliding past (the same list
       and the same files as the US ad page, assets/images/landing-us/clients/).
       [file in landing-us/clients/, width, height, name] */
    'clients' => [
        ['the-australia-today.webp',       77, 72, 'The Australia Today'],
        ['victoria-state-government.webp', 111, 65, 'Victoria State Government'],
        ['keycon-constructions.webp',      114, 63, 'Keycon Constructions'],
        ['quick-key.webp',                 132, 54, 'Quick Key'],
        ['tasmanian-government.webp',      77, 72, 'Tasmanian Government'],
        ['australian-scaffold.webp',       159, 45, 'Australian Scaffold'],
        ['west-coast-council.webp',        76, 72, 'West Coast Council'],
        ['richards-aluminium.webp',        171, 42, 'Richards Aluminium Windows & Doors'],
        ['fnd-australia.webp',             64, 72, 'FND Australia Support Services Inc'],
        ['instro-west.webp',               110, 66, 'Instro West'],
        ['curious-beee.webp',              145, 50, 'Curious Beee'],
        ['one-stop-utilities.webp',        115, 62, 'One Stop Utilities'],
    ],

    /* * Recent projects : 2 x 2 grid.
       'case_study' optional — slug of data/portfolio/case-studies/<slug>.php;
       the arrow then opens that case study, otherwise the portfolio page.
       'location' optional — shown after the meta line, a little darker. */
    'work' => [
        [
            // 'title' => 'Shelynx',
            'title' => 'Shelynx',   // the client's spelling, as on the portfolio and case study
            'meta'  => 'Marketplace · Web & Mobile Platform',
            'location' => 'Melbourne, Victoria',
            'image' => 'pages/home-new/work/shylynx.webp',
            // 'alt'   => 'Shelynx marketplace with trust score, local agents and products, shown on a desktop screen and a phone',
            'alt'   => 'Shelynx marketplace with trust score, local agents and products, shown on a desktop screen and a phone',
            'case_study' => 'shelynx',
        ],
        [
            'title' => 'Richards Aluminium',
            'meta'  => 'Fabrication Management · Web Platform',
            'location' => 'Hobart, Tasmania',
            'image' => 'pages/home-new/work/richards-aluminium-platform.webp',
            'alt'   => 'Richards Aluminium sliding window designer with dimensions and panels, shown on a desktop screen and a phone',
            'case_study' => 'richards-aluminium',
        ],
        [
            'title' => 'Tas Precision',
            'meta'  => 'Job Management · Web Platform',
            'location' => 'Hobart, Tasmania',
            'image' => 'pages/home-new/work/tas-precision.webp',
            'alt'   => 'Tas Precision job management dashboard with jobs, claims and upcoming appointments, shown on a desktop screen and a phone',
            'case_study' => 'tas-precision',
        ],
        [
            'title' => 'HazCom',
            'meta'  => 'Mining & Safety · Hazard Reporting',
            'location' => 'Greater Sydney, NSW',
            'image' => 'pages/home-new/work/hazcom.webp',
            'alt'   => 'HazCom safety dashboard with hazard reports and an employee directory, shown on a desktop screen and a phone',
            'case_study' => 'hazcom',
        ],
    ],

    /* was: two projects and two design placeholders (their pictures are
       still in pages/home-new/work/)
    'work' => [
        [
            'title' => 'Richards Aluminium',
            'meta'  => 'Fabrication Management · Web Platform',
            'image' => 'pages/home-new/work/richards-aluminium.webp',
            'alt'   => 'Richards Aluminium responsive fabrication management platform shown on desktop, tablet, mobile and laptop screens',
            'case_study' => 'richards-aluminium',
        ],
        [
            'title' => 'Shelynx',
            'meta'  => 'Marketplace · Web & Mobile Platform',
            'image' => 'pages/home-new/work/shelynx.webp',
            'alt'   => 'Shelynx responsive marketplace platform shown on desktop, tablet, mobile and laptop screens',
            'case_study' => 'shelynx',
        ],
        // Placeholders from the design — swap for real projects before go-live
        [
            'title' => 'Placeholder Project 01',
            'meta'  => 'Placeholder values only · Final project details will be added later',
            'image' => 'pages/home-new/work/richards-aluminium.webp',
            'alt'   => 'Placeholder project 1 mockup for portfolio layout preview',
        ],
        [
            'title' => 'Placeholder Project 02',
            'meta'  => 'Placeholder values only · Final project details will be added later',
            'image' => 'pages/home-new/work/shelynx.webp',
            'alt'   => 'Placeholder project 2 mockup for portfolio layout preview',
        ],
    ],
    */

    /* * About : the three pillars under the intro copy */
    'pillars' => [
        // ['Business first', 'Every feature begins with a useful outcome.'],
        // ['Built together', 'Clear communication from discovery to launch.'],
        // ['Made to last', 'Scalable foundations without unnecessary complexity.'],
        ['Business First', 'Every feature begins with a useful outcome.'],
        ['Built Together', 'Clear communication from discovery to launch.'],
        ['Made to Last', 'Scalable foundations without unnecessary complexity.'],
    ],

    /* * What we do : hovering (or tapping / focusing) a service swaps the
       picture on the right, with "01 / TITLE" and its 'text' over the top
       of it (design from 10 Dec). */
    'services' => [
        [
            'title' => 'Mobile App Development',
            'text'  => 'Build high-performance native and cross-platform iOS and Android apps tailored to your users. From intuitive interfaces to scalable backends, we deliver mobile experiences that boost engagement and drive retention.',
            'image' => 'pages/home-new/services/mobile-app.webp',
            'alt'   => 'Property services mobile app shown on two phones and a tablet',
        ],
        [
            'title' => 'CRM Implementation & Integration',
            'text'  => 'Centralize customer data, streamline sales pipelines, and connect your existing tools into one unified platform. We configure, migrate, and customize CRMs so your team closes deals faster without manual busywork.',
            // 'image' => 'pages/home-new/services/crm.webp',
            // 'alt'   => 'CRM hub with contacts, activity and performance, connected to email, calendar, chat and video tools',
            'image' => 'pages/home-new/services/crm-hub.webp',
            'position' => '90% center', // subject on the right, white space on the left
            'alt'   => 'CRM hub with a contact, activity feed and sales analytics, synced with WhatsApp, Gmail, Google Calendar, Microsoft Teams, Zoho and Salesforce',
        ],
        [
            'title' => 'Custom Software Development',
            'text'  => 'Engineer secure, scalable software built around your exact operational needs rather than off-the-shelf workarounds. From internal portals to full SaaS platforms, we deliver reliable architecture that grows with your business.',
            // 'image' => 'pages/home-new/services/custom-software.webp',
            // 'alt'   => 'Richards Aluminium production board software shown on a screen in a fabrication workshop',
            'image' => 'pages/home-new/services/systems-synced.webp',
            'position' => '90% center', // subject on the right, white space on the left
            'alt'   => 'Custom software core connecting CRM, ERP, cloud, APIs and helpdesk, with all systems synced',
        ],
        [
            'title' => 'AI Automation',
            'text'  => 'Deploy intelligent workflows, custom AI agents, and automated data processing to cut response times and unlock new insights. We integrate practical AI directly into your stack to automate complex tasks and customer interactions.',
            // 'image' => 'pages/home-new/services/ai-automation.webp',
            // 'alt'   => 'AI agent running automated workflows, with a smart agent, an auto-workflow and completed tasks',
            'image' => 'pages/home-new/services/ai-agents-control.webp',
            'position' => '90% center', // subject on the right, white space on the left
            'alt'   => 'Three layers: human control on top, AI agents in the middle and your business tools below',
        ],
        [
            // was 'Business Automation'
            'title' => 'Business Process Automation',
            'text'  => 'Eliminate repetitive manual tasks by connecting your apps, approvals, and reporting into seamless end-to-end workflows. Save hours every week, reduce human error, and let your team focus on high-impact work.',
            // 'image' => 'pages/home-new/services/business-automation.webp',
            // 'alt'   => 'Automated workflow linking invoicing and finance, HR and onboarding, and operations, saving 18+ hours a week',
            'image' => 'pages/home-new/services/business-workflow.webp',
            'position' => '90% center', // subject on the right, white space on the left
            'alt'   => 'Business workflow running automatically, linking lead capture, invoice processing, smart approvals and live reports',
        ],
        [
            'title' => 'Website Design & Build',
            'text'  => 'Launch fast, responsive, conversion-focused websites that elevate your brand and turn visitors into customers. We handle everything from visual design and clean development to CMS setup and speed optimization.',
            // 'image' => 'pages/home-new/services/website-build.webp',
            // 'alt'   => 'Home builder website design shown in desktop and mobile layouts',
            'image' => 'pages/home-new/services/website-showcase.webp',
            'position' => '85% center', // screens on the right, blurred room on the left
            'alt'   => 'Northline Homes website shown as a desktop home page, a project page and a mobile layout',
        ],
        [
            // was 'SEO Marketing'
            'title' => 'Digital Marketing',
            'text'  => 'Increase organic visibility and attract high-intent traffic with data-backed technical, on-page, and content SEO. We optimize your site structure and search strategy to win top rankings and deliver measurable ROI.',
            // 'image' => 'pages/home-new/services/seo-marketing.webp',
            // 'alt'   => 'Local search results for a dental implant clinic, with consultation enquiries, phone calls and map visibility',
            'image' => 'pages/home-new/services/search-ranking.webp',
            'position' => '90% center', // subject on the right, white space on the left
            'alt'   => 'Magnifying glass over a #1 ranking, with Google ranking, AI answers and local search',
        ],
        [
            'title' => 'Product & UI/UX Design',
            'text'  => 'Turn complex ideas into intuitive, high-converting digital products grounded in real user research. From wireframes and interactive prototypes to complete design systems, we craft interfaces people love using.',
            // 'image' => 'pages/home-new/services/product-design.webp',
            'image' => 'pages/home-new/services/inspection-platform.webp',
            'position' => '80% center', // devices centre-right, wireframes on the left
            'alt'   => 'Property inspections product design shown on a desktop screen, a tablet and phones, with wireframes and UI components behind',
        ],
    ],

    /* was: the same eight, titles and pictures only
    'services' => [
        ['title' => 'Mobile App Development',           'image' => 'pages/home-new/services/mobile-app.webp',          'alt' => 'Property services mobile app shown on two phones and a tablet'],
        ['title' => 'CRM Implementation & Integration', 'image' => 'pages/home-new/services/crm.webp',                 'alt' => 'CRM hub with contacts, activity and performance, connected to email, calendar, chat and video tools'],
        ['title' => 'Custom Software Development',      'image' => 'pages/home-new/services/custom-software.webp',     'alt' => 'Richards Aluminium production board software shown on a screen in a fabrication workshop'],
        ['title' => 'AI Automation',                    'image' => 'pages/home-new/services/ai-automation.webp',       'alt' => 'AI agent running automated workflows, with a smart agent, an auto-workflow and completed tasks'],
        ['title' => 'Business Automation',              'image' => 'pages/home-new/services/business-automation.webp', 'alt' => 'Automated workflow linking invoicing and finance, HR and onboarding, and operations, saving 18+ hours a week'],
        ['title' => 'Website Design & Build',           'image' => 'pages/home-new/services/website-build.webp',       'alt' => 'Home builder website design shown in desktop and mobile layouts'],
        ['title' => 'SEO Marketing',                    'image' => 'pages/home-new/services/seo-marketing.webp',       'alt' => 'Local search results for a dental implant clinic, with consultation enquiries, phone calls and map visibility'],
        ['title' => 'Product & UI/UX Design',           'image' => 'pages/home-new/services/product-design.webp',      'alt' => 'Property inspections product design shown on a desktop screen, a tablet and phones'],
    ],
    */

    /* was: six services (their pictures are still in pages/home-new/services/)
    'services' => [
        ['title' => 'Product & UI/UX Design',      'image' => 'pages/home-new/services/ui-ux-design.webp',                'alt' => 'Product and UI UX design shown across desktop, tablet and mobile screens'],
        ['title' => 'Mobile App Development',      'image' => 'pages/home-new/services/mobile-app-development.webp',      'alt' => 'Mobile app development shown on phone screens'],
        ['title' => 'Web Application Development', 'image' => 'pages/home-new/services/web-application-development.webp', 'alt' => 'Richards Aluminium production management web application in a fabrication workshop'],
        ['title' => 'Website Design & Build',      'image' => 'pages/home-new/services/website-design.webp',              'alt' => 'Northline Homes responsive website design shown across desktop, tablet width and mobile width layouts'],
        ['title' => 'eCommerce Experiences',       'image' => 'pages/home-new/services/ecommerce.webp',                   'alt' => 'Atelier Lane eCommerce journey showing handbag customisation, checkout and fulfilment'],
        ['title' => 'Digital Marketing',           'image' => 'pages/home-new/services/digital-marketing.webp',           'alt' => 'Digital marketing campaign journey for a dental implant consultation campaign'],
    ],
    */

    /* * Our process : the five roadmap steps */
    /* step titles in Title Case (tester feedback): were 'Build & validate', 'Launch & improve' */
    'process' => [
        ['Discover',          'We unpack the business goal, user needs, risks and practical constraints before deciding what should be built.', 'Goals · users · scope'],
        ['Define',            'We structure the product, prioritise the right features and turn assumptions into a clear working plan.',        'Flows · features · roadmap'],
        ['Design',            'Wireframes become a polished, consistent interface that is understandable before development begins.',            'UX · UI · prototype'],
        ['Build & Validate',  'Development happens in visible increments, with review, testing and refinement throughout the process.',           'Engineering · QA · feedback'],
        ['Launch & Improve',  'We prepare for release, support the product in the real world and use evidence to guide what comes next.',        'Release · support · growth'],
    ],

    /* * Client perspective : which testimonial from data/shared/testimonials.php */
    'testimonial' => 'Adam Death',
    /* * Client perspective : the Google reviews after it, in this order —
       indexes into data/landing/reviews.php (text: the ad pages' shortened
       version). 2 (a one-line pizza-shop review) left out, as on the US page. */
    'reviews_order' => [6, 7, 1, 0, 3, 4, 5],

    /* * Contact band : the three notes under the copy */
    'contact_notes' => ['Free initial consultation', 'NDA available', 'Practical next steps'],
];
