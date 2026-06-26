<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Leistungen — :company | Traffic-Cloaking & Erweiterte Filterung',
        'description' => 'Entdecken Sie die Services von :company: KI-gestütztes Cloaking, Bot/VPN-Filterung, regelbasierte Weiterleitungen und Echtzeit-Analysen zum Schutz Ihrer Kampagnen auf Facebook, Google, TikTok u.v.m.',
        'keywords'    => 'Ad-Cloaking, Traffic-Filterung, Bot-Schutz, VPN/Proxy-Filterung, Affiliate-Cloaking, Kampagnenschutz, regelbasierte Weiterleitung, Analysen, :company',
        'og_title'       => 'Leistungen — :company',
        'og_description' => 'KI-Cloaking, Bot- & VPN/Proxy-Filterung, regelbasiertes Routing und Live-Analysen für sicheres Skalieren.',
        'twitter_title'  => 'Leistungen — :company',
        'twitter_desc'   => 'Schützen Sie Kampagnen mit Cloaking, Filterung und Analysen auf großen Werbeplattformen.',
        'og_locale'      => 'de_DE',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Start',
        'services' => 'Leistungen',
    ],
    'hero' => [
        'title_html' => 'Unsere <span>Leistungen</span>',
        'kicker'     => 'Erweitertes Cloaking, Bot/VPN-Filter & Traffic-Schutz',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icon Traffic-Cloaking',
            'title' => 'Traffic-Cloaking',
            'desc'  => 'Verbergen Sie Money-Pages vor Bots, Prüfern und Spy-Tools, während echte Nutzer Ihre stärksten Angebote sehen.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Richtlinienkonforme Regeln'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icon Bot- & VPN-Filterung',
            'title' => 'Bot- & VPN/Proxy-Filterung',
            'desc'  => 'Blockieren Sie Emulatoren, Klickfarmen und riskante IPs in Echtzeit mittels Geräte-, Netzwerk- und Reputationsprüfungen.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + IP-Intelligence'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icon Regelbasiertes Routing',
            'title' => 'Regelbasiertes Routing',
            'desc'  => 'Routen nach GEO, Gerät, Referrer, Sprache und IP-Reputation, um KPIs zu schützen und ROI zu steigern.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/Gerät/Sprache'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Icon Echtzeit-Analytik',
            'title' => 'Echtzeit-Analysen',
            'desc'  => 'Sehen Sie Klicks, Flags und Conversion-Effekte, sobald sie passieren. Exportieren Sie Logs für schnelleres Optimieren.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Live-Dashboards',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Icon Compliance Guard',
            'title' => 'Compliance Guard',
            'desc'  => 'Richtlinienbewusste Kontrollen zur Reduktion von Sperren und Prüfungen auf Facebook, Google, TikTok & Co.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Sicher skalieren',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Icon Einfache Integration',
            'title' => 'Einfache Integration',
            'desc'  => 'JS- oder PHP-Snippet einfügen und in Minuten live—ohne Server- oder DNS-Änderungen.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5-Minuten-Setup',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icon Betrugsprävention',
            'title' => 'Betrugsprävention',
            'desc'  => 'Reduzieren Sie Verschwendung durch Klickfarmen/Automatisierung mit adaptivem Blocking und Allowlists.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Weniger Fraud',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icon Teams & Agenturen',
            'title' => 'Teams & Agenturen',
            'desc'  => 'Workspaces, Rollen und Audit-Logs für saubere Zusammenarbeit über mehrere Kampagnen und Kunden.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-Workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icon Professional Services',
            'title' => 'Pro Services & Setup',
            'desc'  => 'Premium-Onboarding, Regeldesign und Troubleshooting durch unser Expertenteam – 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Expertenhilfe',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Das erhalten Sie',
        'title_html'  => 'Smarter skalieren mit <span>:company</span>',
        'text'        => 'KI-gestützte Filter, richtlinienkonforme Regeln und Live-Analysen halten Prüfer und Bots draußen – echte Nutzer landen in konvertierenden Funnels.',
        'bullets'     => [
            'JS/PHP-Setup in 5 Minuten',
            'Routing nach GEO/Gerät/Referrer',
            'IP-Reputation & Fingerprinting',
            'Exportierbare Logs & Webhooks',
        ],
        'cta'         => 'Jetzt starten',
        'faq' => [
            [
                'q' => 'Welche Werbeplattformen werden unterstützt?',
                'a' => ':company funktioniert out-of-the-box mit Facebook, Google, TikTok, YouTube, Snapchat, Native Ads und 100+ Traffic-Quellen.',
            ],
            [
                'q' => 'Brauche ich Entwicklerkenntnisse?',
                'a' => 'Nein. Snippet einfügen und live gehen. Fortgeschrittene Teams können per Webhooks und API erweitern.',
            ],
            [
                'q' => 'Senkt das das Kontorisiko?',
                'a' => 'Ziel ist sicheres Skalieren: Riskanten Traffic vorab filtern, richtlinienkonforme Regeln anwenden und alles in Echtzeit überwachen.',
            ],
        ],
    ],
];
