<?php

return [
    // ====== Meta / SEO ======
    'meta' => [
        'title'               => 'About — :company | Ad Cloaking, Bot Filtering & Traffic Protection',
        'description'         => 'Learn about :company — an AI-powered ad cloaking and traffic protection platform used by performance teams to filter bots/VPNs, route reviewers safely, and protect ROAS across Facebook, Google, TikTok, and more.',
        'keywords'            => 'ad cloaking platform, traffic cloaker, bot filtering, VPN detection, proxy filtering, affiliate cloaking, ad review routing, rule-based redirects, real-time analytics, :company_lc',
        'og_title'            => 'About — :company',
        'og_description'      => ':company helps advertisers cloak campaigns, filter bots/VPNs, and route reviewers to safe pages with real-time analytics.',
        'og_locale'           => 'en_US',
        'twitter_title'       => 'About — :company',
        'twitter_description' => 'AI-powered cloaking, filtering, and analytics to protect your ad spend.',
    ],

    // ====== Breadcrumb / Hero ======
    'breadcrumb' => [
        'title_html' => 'About <span>:company</span>',
        'kicker'     => 'Ad cloaking & advanced traffic protection platform',
        'home'       => 'Home',
        'current'    => 'About',
    ],

    // ====== Team (hero content block with image + bullets) ======
    'team' => [
        'badge'  => 'Our Expert Team',
        'title'  => 'Let’s make something awesome together',
        'desc'   => 'We build policy-aware routing, bot/VPN filtering, and analytics that help performance teams scale safely. Use our stack to protect approvals, keep dashboards fast, and defend ROAS.',
        'bullets_col1' => [
            'Policy-aware routing & reviewer protection',
            'Website & funnel optimization guidance',
        ],
        'bullets_col2' => [
            'Unlimited integrations & flows',
            '24/7 monitoring & incident alerts',
        ],
        'cta_label' => 'Explore More',
        'cta_href'  => '/team',
    ],

    // ====== Why section ======
    'why' => [
        'badge' => 'Why :company for Ad Cloaking',
        'title' => 'Ad Cloaking & Traffic Protection for performance teams',
        'desc'  => 'Run compliant, high-ROI campaigns. :company cloaks risky visits, filters bots/VPNs, and routes users by geo, device, ASN, ISP, and IP reputation. Monitor clicks, threats, and conversions in a live dashboard. Use only in accordance with platform policies and applicable law.',
        'items' => [
            [
                'title' => 'AI-Powered Cloaking Engine',
                'desc'  => 'Detects reviewers, data-center IPs, emulators, and proxies—sending clean users to money pages and auditors to safe pages.',
            ],
            [
                'title' => 'Unified Dashboard & Analytics',
                'desc'  => 'Real-time click stream, pass/fail reasons, geo/device breakdowns, and conversion insights to scale with confidence.',
            ],
            [
                'title' => 'Developer-Friendly Integration',
                'desc'  => 'Drop-in PHP/JS, postbacks & webhooks, multi-domain flows, and granular rules. Fast setup, enterprise control.',
            ],
        ],
    ],

    // ====== Automation / Metrics section ======
    'automation' => [
        'badge'         => 'Smarter Automation',
        'title'         => 'Automate cloaking & filtering, focus on scaling',
        'metric1_value' => '92',
        'metric1_desc'  => 'Cleaner traffic after bot/VPN filtering',
        'metric2_value' => '48',
        'metric2_desc'  => 'Less manual review & ops workload',
        'desc'          => 'Our engine fingerprints visitors, checks ASN/ISP/proxy status, scores risk, and routes by geo, device, language, and referrer. Reviewers see safe pages; buyers hit your money URLs. Auto-rotate landers, block bad sources, and track every decision in real time.',
        'cta_primary'   => 'Get started',
        'cta_secondary' => 'View demo',
        'cta_href'      => '/contact',
    ],

    // ====== Web App / Integrations ======
    'webapp' => [
        'badge' => 'Integrations & SDKs',
        'title' => 'All your flows, rules & analytics in one dashboard',
        'desc'  => 'Drop in our JS/PHP snippet, connect postbacks & webhooks, and manage multi-domain flows with granular rules. Preview reviewer vs. user views, import blacklists, and track conversions across Facebook, Google, TikTok, Bing, and more—live.',
        'quote' => 'One dashboard to control domains, routing, and alerts—no spreadsheets. Get device/geo/ASN breakdowns, pass/fail reasons, and full conversion trails to scale with confidence.',
        'quote_by' => 'Erika Neeley, Women Rocking Business',
    ],

    // ====== News / Insights ======
    'news' => [
        'badge' => ':company News',
        'title' => 'Latest Insights on Ad Cloaking, Traffic Filtering & Compliance',
        'desc'  => 'Read practical guides, product updates, and case studies on how :company blocks bots/VPNs, routes reviewers safely, and boosts ROAS across Facebook, Google, TikTok, and more.',
        'cta'   => 'View all articles',
    ],
];
