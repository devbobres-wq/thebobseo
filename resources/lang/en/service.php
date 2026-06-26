<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Services — :company | Traffic Cloaking & Advanced Filtering',
        'description' => 'Explore :company services: AI-powered cloaking, bot/VPN filtering, rule-based routing, and real-time analytics that protect campaigns across Facebook, Google, TikTok, and more.',
        'keywords'    => 'ad cloaking, traffic filtering, bot protection, VPN proxy filtering, affiliate cloaking, campaign protection, rule-based routing, analytics, :company',
        'og_title'       => 'Services — :company',
        'og_description' => 'AI-powered cloaking, bot & VPN/proxy filtering, rule-based routing, and live analytics to scale safely.',
        'twitter_title'  => 'Services — :company',
        'twitter_desc'   => 'Protect campaigns with cloaking, filtering, and analytics across major ad platforms.',
        'og_locale'      => 'en_US',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Home',
        'services' => 'Services',
    ],
    'hero' => [
        'title_html' => 'Our <span>Services</span>',
        'kicker'     => 'Advanced cloaking, bot/VPN filtering & traffic protection suite',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Traffic Cloaking icon',
            'title' => 'Traffic Cloaking',
            'desc'  => 'Hide money pages from bots, reviewers, and spy tools while real users see your best-converting offer.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Policy-aware rules'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Bot & VPN Filtering icon',
            'title' => 'Bot & VPN/Proxy Filtering',
            'desc'  => 'Block emulators, click farms, and risky IPs in real time with device, network, and reputation checks.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + IP intel'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Rule-based routing icon',
            'title' => 'Rule-Based Routing',
            'desc'  => 'Route by GEO, device, referrer, language, and IP reputation to protect KPIs and boost ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/device/language'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Real-time analytics icon',
            'title' => 'Real-Time Analytics',
            'desc'  => 'See clicks, flags, and conversion impact as they happen. Export logs to optimize faster.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Live dashboards',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Compliance guard icon',
            'title' => 'Compliance Guard',
            'desc'  => 'Policy-aware controls engineered to reduce bans and reviews across Facebook, Google, TikTok, and more.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Safer scaling',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Easy integration icon',
            'title' => 'Easy Integration',
            'desc'  => 'Drop a JS or PHP snippet and go live in minutes—no server or DNS changes required.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5-minute setup',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Fraud prevention icon',
            'title' => 'Fraud Prevention',
            'desc'  => 'Cut wasted spend from click farms and automation with adaptive blocking and allowlists.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Reduce fraud',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Team and agency features icon',
            'title' => 'Teams & Agencies',
            'desc'  => 'Workspaces, roles, and audit logs for clean collaboration across multiple campaigns and clients.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Professional services icon',
            'title' => 'Pro Services & Setup',
            'desc'  => 'White-glove onboarding, rule design, and troubleshooting from our specialist team 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Expert help',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'What you get',
        'title_html'  => 'Scale smarter with <span>:company</span>',
        'text'        => 'Our AI-assisted filters, policy-aware rules, and live analytics keep reviewers and bots out—so real users hit the funnels that convert.',
        'bullets'     => [
            '5-minute JS/PHP setup',
            'GEO/device/referrer routing',
            'IP reputation & fingerprinting',
            'Exportable logs & webhooks',
        ],
        'cta'         => 'Get Started',
        'faq' => [
            [
                'q' => 'Which ad platforms are supported?',
                'a' => ':company works out of the box with Facebook, Google, TikTok, YouTube, Snapchat, native ads, and 100+ traffic sources.',
            ],
            [
                'q' => 'Do I need developer skills?',
                'a' => 'No. Paste a snippet and you’re live. Advanced teams can extend via webhooks and API.',
            ],
            [
                'q' => 'Will this reduce account risk?',
                'a' => 'The goal is safer scaling: filter risky traffic before it hits your ads, apply policy-aware rules, and monitor everything in real time.',
            ],
        ],
    ],
];
