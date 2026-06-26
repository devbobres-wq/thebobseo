<?php

return [
    // ======== SEO / Meta ========
    'meta' => [
        'title'               => 'FAQ — :company | Ad Cloaking & Traffic Protection',
        'description'         => 'Answers about :company cloaking, bot/VPN filtering, routing rules, integrations, billing, crypto payments, activation times, and more.',
        'keywords'            => 'ad cloaking FAQ, cloaker help, bot filtering, VPN proxy detection, rule-based routing, traffic protection, :company_lc support',
        'og_locale'           => 'en_US',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Everything you need to know about cloaking, filtering, integrations, billing, and setup.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Quick answers about :company cloaking & traffic filtering.',
    ],

    // ======== Breadcrumb / Header ========
    'breadcrumb' => [
        'title_html' => 'Cloaking <span>FAQ</span>',
        'kicker'     => 'Everything about cloaking, filtering & setup',
        'home'       => 'Home',
        'current'    => 'FAQ',
    ],

    // ======== Page Section ========
    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Frequently</span> Asked Questions',
        'subtitle'   => 'Quick answers about :company — ad cloaking, bot/VPN filtering, routing rules, integrations, billing, free trial, and more.',
    ],

    // ======== FAQ Items (Q/A list) ========
    'items' => [
        [
            'q' => 'What is :company and how does cloaking work?',
            'a' => ':company is a policy-aware routing and traffic filtering platform. We evaluate signals like IP/ASN, VPN/proxy usage, geo, device/OS, language, user-agent, and behavior to segment visitors and route them to the correct experience—reducing fraud and protecting ROAS.',
        ],
        [
            'q' => 'Is cloaking compliant with ad platform policies?',
            'a' => 'Our tooling helps filter invalid traffic and route visitors. You are responsible for complying with the policies of platforms such as Meta, Google, and TikTok, and with local laws. :company must not be used to mislead reviewers or violate advertising rules.',
        ],
        [
            'q' => 'Which ad platforms and traffic sources are supported?',
            'a' => 'We are source-agnostic: Facebook/Instagram, Google Ads, TikTok, YouTube, native networks, programmatic/DSPs, affiliates, and direct buys. If it’s web traffic, you can filter and route it with :company.',
        ],
        [
            'q' => 'How do I integrate :company?',
            'a' => 'Add a lightweight JS/PHP snippet or use server-to-server redirects and our REST API. We also provide WordPress snippets and example middleware for popular frameworks. Our team can help with setup.',
        ],
        [
            'q' => 'What signals do you filter?',
            'a' => 'IP reputation & ASN/ISP, VPN/proxy/TOR usage, device/OS, browser/user-agent, language/locale, geo & velocity checks, time-on-page, and basic behavior patterns. You can mix presets with your own rules.',
        ],
        [
            'q' => 'Will filtering slow down my pages?',
            'a' => 'Decisions are cached and made at the edge with low latency. Typical end-to-end decision time is under 50ms. You can enable stricter asynchronous checks when needed.',
        ],
        [
            'q' => 'How fast is activation after I sign up?',
            'a' => 'Instant. As soon as you create a workspace, you can paste the snippet and start routing traffic. Enterprise add-ons or custom rules can be enabled by our team the same day.',
        ],
        [
            'q' => 'Do you accept cryptocurrency payments?',
            'a' => 'Yes. We accept major cryptocurrencies for monthly and annual plans. After creating your account, contact support to receive a payment address or invoice in your preferred currency.',
        ],
        [
            'q' => 'Do you offer a free trial? How does billing work?',
            'a' => 'Yes—start free to validate filtering accuracy and dashboards. Plans are monthly or yearly (with an annual discount). You can cancel anytime from your dashboard.',
        ],
        [
            'q' => 'How does :company compare to other cloakers?',
            'a' => ':company focuses on policy-aware routing, reliable fingerprinting, and transparent analytics. We combine IP/ASN intelligence with device and behavioral signals, offer exportable decision logs, and provide quick-turn support. Many tools are “black box”—we show you why a visitor was allowed, blocked, or redirected.',
        ],
        [
            'q' => 'Can I use my own domains and landing pages?',
            'a' => 'Absolutely. Point your own domains or subdomains, and route traffic to any destination URL, split-test variant, or geo/device-specific page.',
        ],
        [
            'q' => 'Do you store user data? Is there a DPA available?',
            'a' => 'We store minimal logs for security and analytics (e.g., IP, user-agent, and decision results). Retention windows are configurable per plan. A Data Processing Addendum (DPA) is available on request.',
        ],
        [
            'q' => 'What happens if an ad reviewer hits my link?',
            'a' => 'Your rules decide. For example, you can show a compliant page or a soft-404 to flagged reviewers, while real users are routed to your primary offer.',
        ],
        [
            'q' => 'Can I export logs and integrate with BI tools?',
            'a' => 'Yes. You can export decision logs via CSV, webhooks, or API to push into your own data warehouse or BI dashboards.',
        ],
        [
            'q' => 'Do you provide 24/7 support?',
            'a' => 'Yes. We provide 24/7 chat/email support for all paid plans, with optional SLA upgrades for enterprise teams.',
        ],
    ],
];
