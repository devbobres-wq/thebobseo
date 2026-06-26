<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => ':company Preise | Ad Cloaking & Traffic-Schutz',
        'description'  => ':company Preispläne – erweitertes Cloaking, Bot-Filterung und Traffic-Schutz für Facebook Ads, Google Ads, TikTok und mehr. Starten Sie noch heute Ihre kostenlose Testversion.',
        'keywords'     => 'Ad Cloaking Service Preise, Traffic-Filter-Pläne, SaaS Cloaker, Ad-Kampagnenschutz, Bot-Filter-Software, Cloaking für Facebook Ads, Cloaking für Google Ads, Cloaking für TikTok',
        'og_title'     => 'Preise — :company',
        'og_description'=> 'KI-gestütztes Cloaking, Bot- & VPN/Proxy-Filterung, regelbasierte Weiterleitung und Live-Analysen für sicheres Skalieren.',
        'twitter_title'=> 'Preise — :company',
        'twitter_description' => 'Schützen Sie Kampagnen mit Cloaking, Filterung und Analysen über führende Werbeplattformen.',
        'og_locale'    => 'de_DE',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        'title_html'   => 'Einfache, transparente <span>Preise</span>',
        'kicker'       => 'KI-gestütztes Cloaking, Bot- & VPN/Proxy-Filterung und Echtzeit-Analysen. Kostenlos starten – keine Kreditkarte erforderlich.',
        'save_pill'    => '17% jährlich sparen',
        'home'         => 'Startseite',
        'current'      => 'Preise',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Unsere Preise',
        'title_html'   => 'Wählen Sie den besten Plan für <span>:company</span>',
        'subtitle'     => 'Egal ob kleine Kampagnen oder globale Ad Buys, :company schützt Ihre Anzeigen mit Cloaking, Traffic-Filterung und Echtzeit-Analysen.',

        'tabs' => [
            'monthly'     => 'Monatlich',
            'yearly'      => 'Jährlich',
            'yearly_save' => '17% sparen',
        ],

        'card' => [
            'cta'         => 'Kostenlosen Test starten',
            'badge_starter'  => 'Starter',
            'badge_popular'  => 'Beliebt',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => 'Bereit zum Start?',
        'title'       => 'Schützen Sie Ihre Anzeigen noch heute',
        'subtitle'    => 'Kostenlos starten. Kein Risiko. Jederzeit kündbar.',
        'buttons' => [
            'watch_demo'   => 'Demo-Video ansehen',
            'start_trial'  => 'Kostenlosen Test starten',
        ],
        'bullets' => [
            '7 Tage kostenlos testen',
            'Keine Kreditkarte erforderlich',
            'Sicherer Checkout',
            '24/7 Live-Support',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Abrechnungszeitraum',
    ],

    'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Starter',
            'priceMonth'  => 49,
            'priceYear'   => 490,
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Starter',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 aktive Kampagne',
                '50k Besuche/Monat',
                'Spy-Service-Filterung',
                'VPN/Proxy-Filterung',
                'Echtzeit-Klicks',
                'PHP/JS-Integration',
                'Premium GeoDB',
                'IPv4/IPv6 Unterstützung',
                'Alle Traffic-Quellen',
                'Live-Support',
            ],
        ],
        [
            'code'        => 'basic',
            'name'        => 'Beliebt',
            'priceMonth'  => 159,
            'priceYear'   => 1590,
            'flows'       => 3,
            'headerClass' => 'active-2 top_view',
            'badge'       => 'Beliebt',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '4 aktive Kampagnen',
                '300k Besuche/Monat',
                'Reviewer-Intelligenz',
                'Bot-Filterung (ML)',
                'Spy-Service-Filterung',
                'VPN/Proxy-Filterung',
                'Echtzeit-Klicks',
                'PHP/JS-Integration',
                'Premium GeoDB',
                'IPv4/IPv6 Unterstützung',
                'Alle Traffic-Quellen',
                'Live-Support',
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
                '10 aktive Kampagnen',
                '1 Mio Besuche/Monat',
                'Spy-Service-Filterung',
                'VPN/Proxy-Filterung',
                'Echtzeit-Klicks',
                'PHP/JS-Integration',
                'Premium GeoDB',
                'IPv4/IPv6 Unterstützung',
                'Alle Traffic-Quellen',
                'Live-Support',
            ],
        ],
    ],

    'bullets'     => [
        '5-Minuten JS/PHP Setup',
        'GEO/Device/Referrer Routing',
        'IP-Reputation & Fingerprinting',
        'Exportierbare Logs & Webhooks',
    ],

];
