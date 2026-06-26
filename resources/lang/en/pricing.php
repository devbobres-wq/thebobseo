<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => ':company Pricing | Ad Cloaking & Traffic Protection',
        'description'  => ':company pricing plans – advanced cloaking, bot filtering, and traffic protection for Facebook Ads, Google Ads, TikTok, and more. Start your free trial today.',
        'keywords'     => 'ad cloaking service pricing, traffic filtering plans, SaaS cloaker, ad campaign protection, bot filtering software, cloaking for Facebook Ads, cloaking for Google Ads, cloaking for TikTok',
        'og_title'     => 'Pricing — :company',
        'og_description'=> 'AI-powered cloaking, bot & VPN/proxy filtering, rule-based routing, and live analytics to scale safely.',
        'twitter_title'=> 'Pricing — :company',
        'twitter_description' => 'Protect campaigns with cloaking, filtering, and analytics across major ad platforms.',
        'og_locale'    => 'en_US',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        // h1 allows inline styling of the first <span>
        'title_html'   => 'Simple, transparent <span>Pricing</span>',
        'kicker'       => 'AI-powered cloaking, bot & VPN/proxy filtering, and real-time analytics. Start free—no credit card required.',
        'save_pill'    => 'Save 17% annually',
        'home'         => 'Home',
        'current'      => 'Pricing',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Our Pricing',
        'title_html'   => 'Choose the Best Plan for <span>:company</span>',
        'subtitle'     => 'Whether you run small campaigns or global ad buys, :company protects your ads with cloaking, traffic filtering, and real-time analytics.',

        'tabs' => [
            'monthly'     => 'Monthly',
            'yearly'      => 'Yearly',
            'yearly_save' => 'Save 17%',
        ],

        'card' => [
            'cta'         => 'Start Free Trial',
            // Optional labels if you later show plan badges from lang:
            'badge_starter'  => 'Starter',
            'badge_popular'  => 'Popular',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => 'Ready to Start?',
        'title'       => 'Protect Your Ads Today',
        'subtitle'    => 'Start free. No risk. Cancel anytime.',
        'buttons' => [
            'watch_demo'   => 'Watch Demo Video',
            'start_trial'  => 'Start Free Trial',
        ],
        'bullets' => [
            '7-day free trial',
            'No credit card required',
            'Secure checkout',
            '24/7 live support',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Billing period',
    ],
  'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Starter',
            'priceMonth'  => 49,
            'priceYear'   => 490,   // will be auto-recalculated by JS to enforce 17% off if you want
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Starter',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 Active Campaign',
                '50k visits/month traffic',
                'Spy service filtration',
                'VPN/Proxy filtration',
                'Realtime clicks',
                'PHP/JS integration',
                'Premium GeoDB',
                'IPv4/IPv6 support',
                'All traffic sources',
                'Live support',
            ],
        ],
        [
            'code'        => 'basic',
            'name'        => 'Popular',
            'priceMonth'  => 159,
            'priceYear'   => 1590,
            'flows'       => 3,
            'headerClass' => 'active-2 top_view',
            'badge'       => 'Popular',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '4 Active Campaign',
                '300k visits/month traffic',
                'Reviewers intelligence',
                'Bots filtration (ML)',
                'Spy service filtration',
                'VPN/Proxy filtration',
                'Realtime clicks',
                'PHP/JS integration',
                'Premium GeoDB',
                'IPv4/IPv6 support',
                'All traffic sources',
                'Live support',
            ],
        ],
        [
            'code'        => 'premium',
            'name'        => 'Premium',
            'priceMonth'  => 299,
            'priceYear'   => 2990,
            'flows'       => 10,
            'headerClass' => 'bg-gradient-to-r from-fuchsia-500 to-violet-500',
            'badge'       => 'Premium',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '10 Active Campaign',
                '1m visits/month traffic',
                'Spy service filtration',
                'VPN/Proxy filtration',
                'Realtime clicks',
                'PHP/JS integration',
                'Premium GeoDB',
                'IPv4/IPv6 support',
                'All traffic sources',
                'Live support',
            ],
        ],
    ],

     'bullets'     => [
            '5-minute JS/PHP setup',
            'GEO/device/referrer routing',
            'IP reputation & fingerprinting',
            'Exportable logs & webhooks',
        ],

];


