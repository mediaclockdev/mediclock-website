<?php
/* ============================================================
   * AI Automation Services page — content (ai-automation-services.php)
   Copy from the "ai" design (dhairya0170.github.io/media-clock/ai.html).
   Headings, buttons and questions are in Title Case, the hero title has no
   full stop and the labels have no "02 /" numbers, as on the AppSheet,
   Zoho and Salesforce pages.
   Pictures: assets/images/pages/ai-automation/ (from the supplied JPGs).

   Which section shows what (only the copy is here):
     hero           -> the CRM page's hero         (includes/sections/crm/hero.php)
     overview       -> includes/sections/ai/overview.php
     transformation -> the CRM page's rows         (includes/sections/crm/transformation.php):
                       traditional vs. AI automation
     build          -> includes/sections/ai/build.php
     action         -> the platform picture panels (includes/sections/platform/clouds.php)
     flow           -> the site's "Our process"    (includes/sections/home-new/process.php)
     tech           -> includes/sections/ai/tech.php
     responsible    -> includes/sections/ai/responsible.php
     faq            -> the site's FAQ              (includes/components/faq.php)
     contact        -> home-new enquiry band       (includes/sections/home-new/contact.php):
                       the site's working form in place of the design's, which
                       only opened the visitor's email app
   ============================================================ */
return [
    // * To hide the page again: set false (noindex, no canonical), and take it
    //   out of sitemap.xml and data/shared/services.php (the menu's Business
    //   Automation group).
    'live' => true, // public since 24 Dec 2026

    // * Hero (the CRM hero: home-new's hero with a photo)
    'hero' => [
        'eyebrow'      => 'AI automation services',
        'title_a'      => 'Make Your Business',
        'title_b'      => '',
        'title_accent' => 'Work Smarter with AI',
        'lead'         => 'Turn repetitive tasks and complex information into intelligent workflows. We build practical AI automation solutions that help your team move faster, work with greater clarity and focus on what matters.',
        'cta'          => 'Book a Free Consultation',
        'cta_2'        => 'Explore AI Solutions',
        'cta_2_href'   => '#what-we-build',
        // the design's own hero picture (hero-background.png), cropped a little
        // tighter: plain dark wall under the copy, the screen on the right
        // 24 Dec: the wall's edge drew a line down the banner (tester, point 28); the new
        // files are the same photo with only that edge faded out
        // 'image'        => 'pages/ai-automation/hero.webp',      // 1920 × 1080
        'image'        => 'pages/ai-automation/hero-soft.webp',      // 1920 × 1080
        // 'image_sm'     => 'pages/ai-automation/hero-960.webp',  // 960 × 540, phones
        'image_sm'     => 'pages/ai-automation/hero-soft-960.webp',  // 960 × 540, phones
    ],

    // * AI automation overview: three numbered rows beside a photo
    'overview' => [
        'id'      => 'ai-overview',
        'eyebrow' => 'AI automation overview',
        'title'   => 'AI That Works with Your Business,',
        'accent'  => 'Not Against It.',
        'intro'   => 'Practical AI integrated smoothly into your existing systems, helping your team move faster without disrupting how you work.',
        'items'   => ['Less Repetitive Work', 'Smarter Business Workflows', 'More Time for What Matters'],
        'image'   => 'pages/ai-automation/overview.webp',
        'alt'     => 'Two colleagues going through a simple AI automation workflow on a laptop',
        // light: the first band after the dark hero; then dark, light, … down the page
        'theme'   => 'light',
    ],

    // * The difference -> the CRM page's before/after rows
    'transformation' => [
        'eyebrow'      => 'The difference',
        'title'        => 'Beyond Rules.',
        'accent'       => 'Into Understanding.',
        'intro'        => 'Traditional automation follows instructions. AI automation can interpret information and handle variation, with people in control.',
        'before_label' => 'Traditional automation',
        'after_label'  => 'AI automation',
        'list_label'   => 'How AI automation differs from traditional automation',
        'rows'         => [
            ['Follows fixed rules',     'Understands context'],
            ['Needs structured inputs', 'Works with documents and language'],
            ['Stops at exceptions',     'Flags uncertainty for review'],
        ],
        'theme'        => 'dark',
    ],

    // * What we build: a list that opens one service at a time, with its picture
    'build' => [
        'id'      => 'what-we-build',
        'eyebrow' => 'What we build',
        'title'   => 'Intelligent Solutions.',
        'accent'  => 'Built Around Your Business.',
        'intro'   => 'From smart assistants to automated document workflows, we design practical AI systems tailored to how your team works.',
        'items'   => [
            [
                'title' => 'AI Assistants & Chatbots',
                'text'  => 'Helpful AI assistants that answer questions and handle routine tasks.',
                'image' => 'pages/ai-automation/build/ai-assistants-chatbots.webp',
                'alt'   => 'Man chatting with an AI assistant on his desktop screen',
            ],
            [
                'title' => 'Intelligent Document Processing',
                'text'  => 'Extract and organise information from forms, invoices and documents.',
                'image' => 'pages/ai-automation/build/intelligent-document-processing.webp',
                'alt'   => 'Woman holding a paper form while its details are organised on screen',
            ],
            [
                'title' => 'AI Workflow Automation',
                'text'  => 'Connect tasks, decisions and systems in smarter workflows.',
                'image' => 'pages/ai-automation/build/ai-workflow-automation.webp',
                'alt'   => 'Workflow on a monitor: new request, review, update system, done',
            ],
            [
                'title' => 'AI-Powered Customer Support',
                'text'  => 'Help teams respond faster while keeping human oversight.',
                'image' => 'pages/ai-automation/build/ai-customer-support.webp',
                'alt'   => 'Two support staff checking an AI diagnostics screen together',
            ],
            [
                'title' => 'AI Data Analysis & Insights',
                'text'  => 'Turn business information into clear, useful insights.',
                'image' => 'pages/ai-automation/build/ai-data-insights.webp',
                'alt'   => 'Man reading an AI analytics dashboard with charts and an insight',
            ],
            [
                'title' => 'Custom AI Integrations',
                'text'  => 'Bring AI into the tools your business already uses.',
                'image' => 'pages/ai-automation/build/custom-ai-integrations.webp',
                'alt'   => 'Screen showing AI connected to email, CRM, calendar and documents',
            ],
        ],
        'theme'   => 'light',
    ],

    // * AI automation in action -> platform picture panels
    //   'position': which part of the tall photo the wide open panel shows
    'action' => [
        'id'      => 'ai-in-action',
        'eyebrow' => 'AI automation in action',
        'title'   => 'Intelligence at Work.',
        'accent'  => 'Real Business Impact.',
        'intro'   => 'Explore practical ways AI can help your team respond, process and decide with less manual effort.',
        'items'   => [
            [
                'title'    => 'Customer Enquiries',
                'text'     => 'Help customers get timely answers and route complex questions to your team.',
                'image'    => 'pages/ai-automation/action/customer-enquiries.webp',
                'alt'      => 'Support agent in a headset beside a customer enquiries chat',
                'position' => '50% 45%',
            ],
            [
                'title'    => 'Invoice Processing',
                'text'     => 'Read invoices, capture key details and prepare them for review.',
                'image'    => 'pages/ai-automation/action/invoice-processing.webp',
                'alt'      => 'Invoice on a monitor with its supplier, date and total picked out',
                'position' => '50% 42%',
            ],
            [
                'title'    => 'Support Triage',
                'text'     => 'Sort incoming requests and direct them to the right people.',
                'image'    => 'pages/ai-automation/action/support-triage.webp',
                'alt'      => 'Support requests sorted into billing, technical and sales on a tablet',
                'position' => '50% 52%',
            ],
            [
                'title'    => 'Business Insights',
                'text'     => 'Summarise business data into clearer, actionable information.',
                'image'    => 'pages/ai-automation/action/business-insights.webp',
                'alt'      => 'Team meeting around a business insights screen',
                'position' => '50% 38%',
            ],
        ],
        'theme'   => 'dark',
    ],

    // * How an AI workflow works -> home-new "Our process": the heading stays
    //   beside the steps while the orange route is drawn down them
    'flow' => [
        // 'id'   => 'how-ai-works', // the shared section's id is "process"
        'eyebrow' => 'How an AI workflow works',
        'title'   => 'From Information to',
        'accent'  => 'Intelligent Action.',
        'intro'   => 'AI turns everyday business information into useful actions, with people involved whenever judgement is needed.',
        'steps'   => [
            ['Input', 'Emails, forms, documents and connected data enter the workflow.'],
            ['Understand', 'AI interprets the information and identifies the next step.'],
            ['Act', 'Records update, tasks move forward or responses are prepared.'],
            ['Review', 'People check exceptions and approve important decisions.'],
        ],
        'theme'   => 'light',
    ],

    // * AI technologies & integrations: three rows of names.
    //   [icon (drawn in ai/tech.php), name]. The design has empty boxes where
    //   brand logos would go; none were supplied, so these are plain icons.
    //   A logo file as a third value ('pages/ai-automation/logos/x.webp') takes its place.
    'tech' => [
        'id'      => 'ai-technologies',
        'eyebrow' => 'AI technologies & integrations',
        'title'   => 'The Right AI.',
        'accent'  => 'Connected to Your Business.',
        'intro'   => 'Thoughtful technology choices help AI fit your existing tools, data and workflows.',
        'rows'    => [
            ['AI Models & Services', [['spark', 'OpenAI'], ['cloud', 'Azure AI'], ['chip', 'Google AI']]],
            ['Business Platforms', [['grid', 'Microsoft 365'], ['files', 'Google Workspace'], ['layers', 'Zoho'], ['people', 'Salesforce']]],
            ['Automation & Integrations', [['bolt', 'Power Automate'], ['code', 'APIs'], ['nodes', 'Connected Workflows']]],
        ],
        'note'    => 'Technology selection depends on your requirements, licensing, security and integration needs.',
        'theme'   => 'dark',
    ],

    // * Responsible AI: large rows, the open one shows its photo and text
    'responsible' => [
        'id'      => 'responsible-ai',
        'eyebrow' => 'Responsible AI',
        'title'   => 'Intelligent by Design.',
        'accent'  => 'Responsible by Default.',
        'intro'   => 'Useful AI needs more than automation. It needs clear boundaries, thoughtful controls and accountability.',
        'items'   => [
            [
                'title' => 'Human Oversight',
                'text'  => 'Keep people involved when decisions carry real consequences.',
                'image' => 'pages/ai-automation/responsible/human-oversight.webp',
                'alt'   => 'Woman reviewing AI suggested changes before approving them',
            ],
            [
                'title' => 'Data Privacy & Security',
                'text'  => 'Design access, data handling and safeguards around your needs.',
                'image' => 'pages/ai-automation/responsible/data-privacy-security.webp',
                'alt'   => 'Access request waiting for approval on a monitor',
            ],
            [
                'title' => 'Accuracy & Reliability',
                'text'  => 'Test outputs, monitor quality and plan for exceptions.',
                'image' => 'pages/ai-automation/responsible/accuracy-reliability.webp',
                'alt'   => 'Quality check results on two monitors, one exception marked for review',
            ],
            [
                'title' => 'Transparency & Control',
                'text'  => 'Make workflows understandable, reviewable and adjustable.',
                'image' => 'pages/ai-automation/responsible/transparency-control.webp',
                'alt'   => 'Man following an AI workflow with a human review step on screen',
            ],
        ],
        'theme'   => 'light',
    ],

    // * FAQ -> the site's FAQ component (also sent to Google as FAQPage data)
    'faq' => [
        'eyebrow' => 'Frequently asked questions',
        'title'   => 'Questions About AI? Let’s Make Things Clear',
        'lead'    => 'Practical answers before you take the next step.',
        'items'   => [
            ['question' => 'What Business Tasks Can AI Automate?', 'answer' => 'AI can assist with customer enquiries, document extraction, data entry, routing requests, reporting and other repeatable workflows. We identify suitable tasks based on your processes and goals.'],
            ['question' => 'Can AI Integrate with Our Existing Software?', 'answer' => 'Often, yes. Integrations may be possible through APIs, Microsoft 365, Zoho, Salesforce and other platforms. We assess access, licensing and technical limitations before recommending an approach.'],
            ['question' => 'How Much Does AI Automation Cost?', 'answer' => 'Costs depend on workflow complexity, integrations, AI usage, security requirements and ongoing support. We scope the opportunity first so you can evaluate the investment.'],
            ['question' => 'How Long Does Implementation Take?', 'answer' => 'A focused pilot can be simpler than a multi-system rollout. The timeline depends on your data, integrations, approvals and testing requirements, and is confirmed during scoping.'],
            ['question' => 'Is Our Business Data Secure with AI?', 'answer' => 'Security depends on the chosen tools and configuration. We plan access controls, data handling, human review and suitable safeguards for your requirements.'],
            ['question' => 'Can We Start Small and Expand Later?', 'answer' => 'Yes. A single high-value workflow is often a sensible starting point. Once tested, the solution can be refined and extended to other processes.'],
        ],
    ],

    // * Let's talk -> home-new enquiry band
    'contact' => [
        'eyebrow'      => 'Let’s talk',
        'title'        => 'Ready to Make Work',
        'accent'       => 'Work Smarter?',
        'text'         => 'Tell us where time gets lost. We’ll explore a practical AI automation approach that fits your team and systems.',
        'notes'        => ['Start with your workflow', 'Find the right opportunity', 'Plan the next step'],
        'interest'     => 'AI automation services',
        'page_context' => 'AI automation services page',
        'theme'        => 'light',
    ],
];
