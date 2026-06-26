<?php

return [
    // ======== SEO / Meta ========
    'meta' => [
        'title'               => 'Cookie Policy — :company | Ad Cloaking & Traffic Protection',
        'description'         => 'Learn how :company uses cookies and similar technologies to keep dashboards secure, improve performance, and measure product usage. Manage your preferences anytime.',
        'keywords'            => 'cookie policy, cookies, consent, analytics cookies, essential cookies, :company_lc, ad cloaking, bot filtering',
        'og_locale'           => 'en_US',
        'og_title'            => 'Cookie Policy — :company',
        'og_description'      => 'Understand how we use cookies to secure your account and improve :company. Update your cookie preferences anytime.',
        'twitter_title'       => 'Cookie Policy — :company',
        'twitter_description' => 'How :company uses cookies & similar technologies.',
    ],

    // ======== Breadcrumb / Header ========
    'breadcrumb' => [
        'title_html' => 'Cookie <span>Policy</span>',
        'kicker'     => 'How we use cookies & similar technologies',
        'home'       => 'Home',
        'current'    => 'Cookie Policy',
    ],

    // ======== Section labels / static strings ========
    'labels' => [
        'last_updated'  => 'Last updated: :date',
        'on_this_page'  => 'On this page',
        'cta_badge'     => 'Ready to start?',
        'cta_title'     => 'Protect Your Ad Spend with :company',
        'cta_subtitle'  => 'Start free. No credit card required. Cancel anytime.',
        'btn_demo'      => 'Request Demo',
        'btn_trial'     => 'Start Free Trial',
        'open_settings' => 'Open Cookie Settings',
        'clear_non_essential' => 'Clear Non-Essential Cookies',
    ],

    // ======== Headings ========
    'h' => [
        'overview'       => '1) Overview',
        'what_are'       => '2) What are cookies?',
        'types'          => '3) Types of cookies we use',
        'examples'       => '4) Examples of cookies',
        'third_party'    => '5) Third-party cookies',
        'legal_bases'    => '6) Legal bases',
        'manage'         => '7) Managing your preferences',
        'regions'        => '8) Regional information',
        'retention'      => '9) Retention',
        'changes'        => '10) Changes to this policy',
        'contact'        => '11) Contact',
    ],

    // ======== Body copy ========
    'body' => [
        'overview' => 'This Cookie Policy explains how :company (“we”, “us”, “our”) uses cookies and similar technologies on our website and inside the :company dashboard. We use cookies to secure your account, remember preferences, analyze product usage, and improve performance for ad cloaking, traffic filtering, and analytics features.',
        'what_are' => 'Cookies are small text files stored on your device by your browser. Related technologies include local storage, pixels, and SDKs. We refer to these collectively as “cookies”.',
        'types_intro' => null, // no intro paragraph needed
        'third_party_intro' => 'We may use trusted third parties to help operate our service. Typical examples include:',
        'third_party_points' => [
            'Analytics (e.g., privacy-aware analytics) — aggregated usage insights.',
            'Performance monitoring — stability, uptime, and crash reports.',
            'Security/CDN — protect from DDoS and speed up content delivery.',
            'Advertising attribution — measure campaign performance (not to build personal ad profiles within our app).',
        ],
        'third_party_note' => 'Where required, these providers act as our processors and process data under our instructions and data protection agreements.',
        'legal_bases' => 'In the EEA/UK, we rely on <b>consent</b> for non-essential cookies. Essential cookies are processed under <b>legitimate interests</b> (to deliver a secure, functional service) or to perform a <b>contract</b> (your subscription).',
        'manage_intro' => 'You can change your cookie settings anytime:',
        'manage_points' => [
            '<b>Browser controls:</b> Block or delete cookies via your browser settings.',
            '<b>Do Not Track / GPC:</b> Where supported, we treat Global Privacy Control as an opt-out signal for marketing cookies.',
        ],
        'regions_points' => [
            '<b>EEA/UK:</b> You have rights to access, rectify, erase, or restrict processing. Non-essential cookies load only after consent.',
            '<b>California (CPRA):</b> You may opt-out of the “sale” or “sharing” of personal information related to ad attribution. See our <a href=":privacy_url">Privacy Policy</a> and, if applicable, <a href=":dns_url">Do Not Sell or Share</a>.',
            '<b>Brazil (LGPD):</b> We process cookies according to the principles and legal bases set forth in LGPD.',
        ],
        'retention' => 'Cookie lifetimes are shown below. Aggregated analytics may be retained longer for security, auditing, and product improvement.',
        'changes'   => 'We may update this policy to reflect product or regulatory changes. We’ll post updates here with a new “Last updated” date.',
        'contact'   => 'Questions? Email us at <a style="color: black" href="mailto::email">:email</a> or write to: :company, :address.',
    ],

    // ======== Types list ========
    'types' => [
        'Strictly necessary — required for core functionality like authentication, session management, CSRF protection, and load balancing.',
        'Performance & diagnostics — help us measure API latency, error rates, and client-side performance to keep dashboards fast and reliable.',
        'Analytics — inform product decisions by aggregating usage (e.g., which features are used most). We do not build personal ad profiles.',
        'Functional — remember your language, theme, and UI preferences in the app.',
        'Marketing / attribution — measure campaign effectiveness and attribute sign-ups to channels (e.g., UTM, referral).',
        'Security — detect unusual login patterns and help prevent abuse and fraud.',
    ],

    // ======== Cookies table ========
    'table' => [
        'head' => ['Cookie', 'Purpose', 'Type', 'Duration'],
        'rows' => [
            ['_session / XSRF-TOKEN', 'Authentication & CSRF protection in dashboard', 'Strictly necessary', 'Session'],
            ['locale / theme', 'Remember language and UI theme', 'Functional', '6–12 months'],
            ['_perf, _err', 'Performance metrics & error diagnostics', 'Performance', '90 days'],
            ['_analytics', 'Aggregate product usage (features, flows)', 'Analytics', '6–12 months'],
            ['_attribution / utm_*', 'Campaign attribution for sign-ups', 'Marketing', '90–180 days'],
            ['_sec', 'Fraud/abuse detection signals', 'Security', '30–180 days'],
        ],
    ],
];
