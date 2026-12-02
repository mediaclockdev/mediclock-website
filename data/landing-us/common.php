<?php
/* ============================================================
   * US mobile app development ad page — all of the page's words
   Read by includes/landing-us/page.php. Change copy here, not in the
   section files. Image paths are relative to assets/images/.

   Separate from data/landing/ and data/landing-v2/ on purpose: the US page
   has no AU phone number, no AU wording and no AU tracking. The one thing it
   shares is the Google reviews (names from data/landing/reviews.php, text
   from v2_reviews_excerpt), so they stay the same as the Melbourne page.
   ============================================================ */
return [
    /* ---- <head> ---- */
    'title'       => 'Mobile App Development for US Companies | Media Clock',
    'description' => 'iOS and Android app development for US companies. Get a written scope, a fixed price, weekly builds and full code ownership. Book a free call.',
    /* The live address. Canonical, social cards and structured data need
       full URLs, so they are built from these rather than the local base. */
    'site_url' => 'https://mediaclock.com.au',
    'slug'     => 'mobile-app-development-usa',
    /* * Kept out of search, like the AU ad pages: it is for paid traffic and
       should not compete with /mobile-app-development/. To let Google list it,
       change this to 'index, follow'. */
    'robots' => 'noindex, nofollow',
    /* social card (Facebook, LinkedIn, X, iMessage, Slack…): 1200×630 */
    'og_title'     => 'Mobile App Development for US Companies | Media Clock',
    'og_desc'      => 'iOS and Android apps with a written scope and price, a new build to test every week, and full ownership of your code.',
    'og_image'     => 'landing-us/og-image.jpg',
    'og_image_alt' => 'Media Clock: mobile app development built around your business, with two app screens',
    /* sent with each lead; the email badge reads "Mobile App Development | USA" */
    'lead_source'  => 'USA',
    'lead_service' => 'Mobile App Development',

    /* ---- header ---- */
    'brand' => 'Media Clock',
    /* 'nav' — the header's section links (Reviews, Our work, Services,
       Process, FAQ) were removed: logo and button only */
    'header_cta' => 'Book a call',

    /* ---- hero ---- */
    /* 'hero_eyebrow' => 'For US companies',  — removed from the hero */
    'hero_title'   => 'Mobile app development built around your business',
    'hero_lead'    => 'Launch a new iOS or Android app, or fix the one you have. We’ll help you plan, design, build and improve it.',
    'hero_checks'  => [
        'Scope, price and dates in writing',
        'A new build to test every week',
        'Full ownership of your code',
    ],
    'hero_cta'   => 'Book a free call',
    'hero_cta_2' => 'See our services',
    /* back phone first; the front one loads first (it is the larger paint) */
    'hero_phones' => [
        ['class' => 'back',  'src' => 'landing-us/work/hero-mining-safety.webp',     'w' => 540, 'h' => 1107, 'alt' => 'Mining safety app showing active hazards'],
        ['class' => 'front', 'src' => 'landing-us/work/hero-total-inspections.webp', 'w' => 540, 'h' => 1109, 'alt' => 'Total Inspections app showing inspections in progress'],
    ],
    'facts' => [
        ['iOS and Android', 'Native or cross-platform'],
        ['NDA available', 'Before you share details'],
        ['Your store accounts', 'You control the app'],
        ['Free first call', 'No commitment'],
    ],

    /* ---- client logos: [file in landing-us/clients/, width, height, name] ---- */
    // 'clients_title' => 'Trusted by businesses and government teams',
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

    /* ---- problems: [heading, problem, how we fix it, icon] ----
       icon is a name from us_icon() in includes/landing-us/helpers.php */
    // 'problems_label' => 'Common problems',  — removed; the heading stands alone
    'problems_title'     => 'What’s holding your app back?',
    'problems_fix_label' => 'How we help',
    'problems' => [
        ['Users sign up, then leave', 'People download the app but give up before it becomes useful.', 'We find where they get stuck and make those steps simpler.', 'leave'],
        ['The feature list keeps growing', 'Every team wants something different, and there is still no launch date.', 'We help you choose what goes in the first release and write it down.', 'list'],
        ['Small updates take too long', 'Old code makes every change slow, costly or risky.', 'We review the code and recommend whether to repair or rebuild it.', 'clock'],
    ],

    /* ---- our work (images in landing-us/work/, 1000px wide) ---- */
    // 'work_label' => 'Our work',  — labels removed; headings stand alone
    'work_title' => 'Apps we’ve designed and built',
    'work' => [
        ['img' => 'total-inspections.webp', 'h' => 805, 'bg' => '#d5e3ea', 'kind' => 'Property and field teams', 'name' => 'Total Inspections',
         'text' => 'Inspectors record photos and notes on site, then create and share the finished report.',
         'alt' => 'Total Inspections app: home, welcome and site photo screens'],
        ['img' => 'shelynx.webp', 'h' => 805, 'bg' => '#fbdfe3', 'kind' => 'Retail and orders', 'name' => 'Shelynx',
         'text' => 'Customers can browse, shop and track orders, while staff manage orders in an admin panel.',
         'alt' => 'Shelynx app: find an agent, sign-in and order tracking screens'],
        ['img' => 'mining-safety.webp', 'h' => 805, 'bg' => '#ffe0cf', 'kind' => 'Mining and safety', 'name' => 'Mining Safety App',
         'text' => 'Crews report hazards from the field, and managers can see them in real time.',
         'alt' => 'Mining safety app: hazard details, active hazards and report category screens'],
        ['img' => 'rental-marketplace.webp', 'h' => 805, 'bg' => '#d8ebe7', 'kind' => 'Marketplace', 'name' => 'Rental Marketplace',
         'text' => 'Owners list items, and renters book and pay in the same app.',
         'alt' => 'Rental marketplace app: item details, browse and order screens'],
        ['img' => 'health-tracking.webp', 'h' => 805, 'bg' => '#f7e3b8', 'kind' => 'Healthcare', 'name' => 'Health Tracking App',
         'text' => 'Users track symptoms and wellbeing, with data from Apple Watch and Wear OS.',
         'alt' => 'Health tracking app: energy check-in, cycle calendar and sign-up screens'],
        ['img' => 'photo-storage.webp', 'h' => 830, 'bg' => '#dcdcfa', 'kind' => 'Photos and subscriptions', 'name' => 'Photo Storage App',
         'text' => 'Users upload, sort and share photos, with credits and subscriptions built in.',
         'alt' => 'Photo storage app: credit use, subscription and transaction history screens'],
    ],

    /* ---- reviews: the Melbourne page's Google reviews, picked by their
       index in data/landing/reviews.php. Strongest app reviews first. ---- */
    // 'reviews_label'  => 'Client reviews',  — labels removed; headings stand alone
    'reviews_title'  => 'What clients say', /* was 'What clients say about working with us' */
    'reviews_source' => 'Reviews from Google',
    /* the rating badge under the heading — the same claim the v2 ad pages make */
    'reviews_rating'      => 'Excellent',
    'reviews_rating_note' => 'on Google',
    /* the five reviews about apps; dropped 4, 5 (websites) and 2 (a short
       pizza-shop review) — was [6, 7, 1, 0, 3, 4, 5, 2] */
    'reviews_order'  => [6, 7, 1, 0, 3],

    /* ---- services: ticking one adds it to the form ---- */
    // 'services_label' => 'Services',  — labels removed; headings stand alone
    'services_title' => 'What do you need help with?',
    // 'services_lead' => 'Choose the services you need, and we’ll add them to your request.',  — removed; the heading says it
    'services' => [
        ['New app or MVP', 'Plan and launch a focused first release that real users can test.'],
        ['App redesign', 'Make an existing app easier to learn, use and return to.'],
        ['Rescue or rebuild', 'Get a stalled, outdated or unreliable app moving again.'],
        ['Backend and integrations', 'Connect accounts, payments, notifications and the systems you already use.'],
        ['Speed and offline use', 'Improve slow screens and plan for places with a weak signal.'],
        ['Store launch and support', 'Prepare for App Store and Google Play review, then keep the app up to date.'],
    ],
    'brief_empty_count' => 'Choose what you need',
    'brief_empty_text'  => 'Select one or more services above, or tell us in your own words.',
    'brief_count'       => '{n} selected',
    'brief_text'        => 'We’ve added this to your request.',
    'brief_cta'         => 'Continue to the form',

    /* ---- how we help: [title, text, [checks], icon] — icon from us_icon() ---- */
    // 'stages_label' => 'How we help',  — labels removed; headings stand alone
    'stages_title' => 'Get support at every stage',
    'stages' => [
        ['Product strategy', 'Agree on who the app is for, what it needs to do and what can wait.',
            ['User and business goals', 'Features for the first release', 'Written scope, price and dates'], 'target'],
        ['UX and interface design', 'Work out each screen and test the main steps before development starts.',
            ['User flows and wireframes', 'Interface design', 'Prototype you can tap through'], 'layout'],
        ['App engineering', 'Build native or cross-platform, depending on what your app needs to do.',
            ['iOS and Android development', 'Backend and API integrations', 'Testing throughout the build'], 'code'],
        ['Launch and improvement', 'Release the app, see how people use it and decide what to improve next.',
            ['App Store and Google Play submission', 'Support after launch', 'Plan for future releases'], 'rocket'],
    ],

    /* ---- process ---- */
    // 'process_label' => 'Process',  — labels removed; headings stand alone
    'process_title' => 'From first call to launch',
    'process' => [
        ['Talk', 'Tell us about your goals, users and any existing app.'],
        ['Scope', 'Review the features, price and dates in writing.'],
        ['Design', 'Try a prototype and tell us what to change.'],
        ['Build', 'Test a new build every week as the app takes shape.'],
        ['Launch', 'Go live on the app stores and plan what comes next.'],
    ],

    /* ---- what happens if… : three cards. 'if' finishes the heading's sentence;
       'tab' was the old tab label, kept for reference. ---- */
    // 'whatif_label' => 'Before you commit',  — labels removed; headings stand alone
    'whatif_title' => 'What happens if…',
    'whatif' => [
        ['id' => 'scope', 'icon' => 'edit', 'tab' => 'The scope changes', 'if' => '…the scope changes', 'title' => 'Know what changes before we build it',
         'text' => 'Your scope, price and dates are agreed in writing. If you need something new, we’ll agree on the change with you before we start on it.'],
        ['id' => 'progress', 'icon' => 'eye', 'tab' => 'I need to see progress', 'if' => '…I need to see progress', 'title' => 'Use the app while we’re building it',
         'text' => 'You’ll get a new build to test every week and can speak directly with the people designing and developing your app.'],
        ['id' => 'owner', 'icon' => 'key', 'tab' => 'I change teams later', 'if' => '…I change teams later', 'title' => 'Your app stays with you',
         'text' => 'You own the code. The app is published through your own Apple and Google developer accounts, so you stay in control of it.'],
    ],

    /* ---- FAQ: [question, answer]. Seven, most important first; the first starts open.
       Cut from twelve — these five are answered elsewhere on the page or matter less:
         - What happens after I book a call?
         - How will I know my app is on track?
         - Can the app take payments and connect to our other systems?
         - Will you submit the app to the App Store and Google Play?
         - Will you sign an NDA?
       (their answers are in backup/us-landing/us-app-development.html) ---- */
    'faq_title' => 'Frequently asked questions',
    'faq' => [
        ['How much does it cost to build a mobile app?', 'It depends on the number of screens, the features, the design, and any systems the app needs to connect to. After a free call about your project, we’ll send a fixed quote in writing, usually within 3 business days. You can review it before you commit.'],
        ['How long does it take to build an app?', 'A first version, or MVP, usually takes 6–8 weeks, and a full product takes 10–14 weeks. Your schedule depends on the scope. We’ll confirm the dates in writing before work starts.'],
        ['Where is your team, and can we meet during US hours?', 'We’re based in Australia and work with clients remotely. Our morning is the afternoon on the West Coast, and late afternoon or evening on the East Coast. We’ll agree on call times with you before the project starts.'],
        ['Should I build for iPhone, Android, or both?', 'It depends on your users, budget, and features. Cross-platform development covers both with one codebase, so it’s often faster to launch and cheaper to maintain. Separate native apps can be a better fit if you rely heavily on device features or performance. We’ll recommend an option and explain why.'],
        ['Can you fix or take over an existing app?', 'Often, yes. We start with a code review. Then we’ll tell you what can be kept, what needs work, and whether it makes more sense to fix the app or rebuild it.'],
        ['Who owns the app and its code?', 'You do. You own all of the code, and the app is published through your own Apple and Google developer accounts.'],
        ['What support do I get after launch?', 'Support is included for 1–3 months, depending on your project. After that, you can choose a monthly plan that covers updates, bug fixes, and new features.'],
    ],
    'faq_more'     => 'Still have a question?',
    'faq_more_cta' => 'Ask us on a free call',

    /* ---- contact ---- */
    'contact_title' => 'Let’s talk about your app',
    'contact_lead'  => 'You don’t need a finished brief. Tell us what you want to build or improve.',
    /* three short promises under the steps */
    'contact_trust' => ['Free first call', 'NDA available', 'No commitment'],
    'contact_next'  => [
        ['We’ll reply within one business day', 'We’ll contact you to arrange a time to talk.'],
        ['We’ll talk through your project', 'Ask questions and find out whether we’re a good fit.'],
        ['You’ll get a written scope and price', 'Review them before you decide what to do next.'],
    ],
    /* the v2 pages' form (includes/landing/sections/contact.php): four
       inputs with the words inside them — name, then phone and email side
       by side, then the app idea. Was: Name, Company (optional), Work email,
       Phone and "About your project", with labels above. */
    'form_title'        => 'Tell us about your app',
    /* v2 says "within 4 business hours"; kept to one business day here, to
       match the steps beside the form and the thank-you message */
    'form_lead'         => 'Share your idea and we’ll call you back within one business day.',
    'form_name'         => 'Your name*',
    'form_phone'        => 'Phone number*',
    'form_email'        => 'Email*',
    'form_message'      => 'What’s your app idea?',
    'form_picked'       => 'You selected:',
    'form_send'         => 'Request my free call',
    'form_sending'      => 'Sending…',
    /* shown only in the shared HTML copy opened as a file, which can't send */
    'form_preview'      => 'This is a preview copy, so the form doesn’t send. On the live page it sends your details to our team.',
    'form_redirecting'  => 'Redirecting…',
    /* matches "NDA available" in the hero and beside the form (was "Your
       idea is protected by our Non-Disclosure Agreement (NDA)", which read
       as if one were already in place) */
    'form_note'         => 'We’re happy to sign an NDA before you share details.',
    'form_privacy'      => 'Privacy policy',
    /* the same checks and wording as the v2 ad pages' form (main.js) */
    'form_error_name'        => 'Please enter your name.',
    'form_error_name_short'  => 'Name must be at least 2 characters.',
    'form_error_name_chars'  => 'Name can only contain letters, spaces, apostrophes and hyphens.',
    'form_error_email_empty' => 'Please enter your email address.',
    'form_error_email'       => 'Please enter a valid email address, e.g. name@company.com.',
    'form_error_phone_empty' => 'Please enter your phone number.',
    'form_error_phone_chars' => 'Phone number can only contain digits, spaces, +, - and brackets.',
    'form_error_phone'       => 'Please enter a valid phone number (8–15 digits).',
    'form_error_send'   => 'We couldn’t send your request. Your details are still here, so please try again.',
    'form_done_title'   => 'Thanks, we’ve got your request',
    'form_done_text'    => 'We’ll reply within one business day to arrange your call.',

    /* ---- footer and phone-size button ---- */
    'footer_company' => 'Media Clock Pty Ltd',
    'footer_privacy' => 'Privacy policy',
    'sticky_cta'     => 'Book a free call',
];
