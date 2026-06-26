<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Services — :company | Cloaking de trafic & filtrage avancé',
        'description' => 'Découvrez les services de :company : cloaking piloté par IA, filtrage des bots/VPN, routage basé sur des règles et analyses en temps réel pour protéger vos campagnes sur Facebook, Google, TikTok et plus.',
        'keywords'    => 'cloaking, filtrage de trafic, protection contre les bots, filtrage VPN/proxy, cloaking affilié, protection des campagnes, routage par règles, analyses, :company',
        'og_title'       => 'Services — :company',
        'og_description' => 'Cloaking IA, filtrage bots & VPN/proxy, routage par règles et tableaux de bord en direct pour un scale sécurisé.',
        'twitter_title'  => 'Services — :company',
        'twitter_desc'   => 'Protégez vos campagnes avec cloaking, filtrage et analyses sur les principales plateformes.',
        'og_locale'      => 'fr_FR',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Accueil',
        'services' => 'Services',
    ],
    'hero' => [
        'title_html' => 'Nos <span>Services</span>',
        'kicker'     => 'Suite de cloaking avancé, filtrage bots/VPN & protection du trafic',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icône cloaking de trafic',
            'title' => 'Cloaking de trafic',
            'desc'  => 'Masquez vos pages monétisées aux bots, reviewers et outils d’espionnage, tout en montrant aux vrais utilisateurs votre meilleure offre.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Règles conformes aux politiques'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icône filtrage bots & VPN',
            'title' => 'Filtrage des bots & VPN/Proxy',
            'desc'  => 'Bloquez émulateurs, fermes de clics et IP à risque en temps réel via contrôles d’appareil, réseau et réputation.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + intelligence IP'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icône routage par règles',
            'title' => 'Routage par règles',
            'desc'  => 'Routez selon GEO, appareil, référent, langue et réputation IP pour protéger les KPI et booster le ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/appareil/langue'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Icône analyses temps réel',
            'title' => 'Analyses en temps réel',
            'desc'  => 'Visualisez clics, flags et impact sur la conversion à la seconde. Exportez les logs pour optimiser plus vite.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Tableaux en direct',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Icône garde conformité',
            'title' => 'Compliance Guard',
            'desc'  => 'Contrôles sensibles aux politiques pour réduire bans et revues sur Facebook, Google, TikTok, etc.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Scale plus sûr',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Icône intégration facile',
            'title' => 'Intégration facile',
            'desc'  => 'Ajoutez un snippet JS ou PHP et passez live en quelques minutes — sans changer serveur ni DNS.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => 'Setup 5 min',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icône prévention fraude',
            'title' => 'Prévention de la fraude',
            'desc'  => 'Réduisez le gaspillage dû aux fermes de clics et à l’automatisation via blocage adaptatif et allowlists.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Moins de fraude',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icône équipes & agences',
            'title' => 'Équipes & Agences',
            'desc'  => 'Espaces de travail, rôles et journaux d’audit pour une collaboration propre sur plusieurs campagnes et clients.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icône services pro',
            'title' => 'Services Pro & Setup',
            'desc'  => 'Onboarding premium, design de règles et dépannage par notre équipe d’experts 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Aide experte',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Ce que vous obtenez',
        'title_html'  => 'Scalez plus intelligemment avec <span>:company</span>',
        'text'        => 'Nos filtres assistés par IA, règles compatibles et analyses live tiennent reviewers et bots à l’écart — vos vrais utilisateurs arrivent dans les tunnels qui convertissent.',
        'bullets'     => [
            'Mise en place JS/PHP en 5 min',
            'Routage GEO/appareil/référent',
            'Réputation IP & fingerprinting',
            'Logs exportables & webhooks',
        ],
        'cta'         => 'Commencer',
        'faq' => [
            [
                'q' => 'Quelles plateformes publicitaires sont prises en charge ?',
                'a' => ':company fonctionne immédiatement avec Facebook, Google, TikTok, YouTube, Snapchat, la publicité native et 100+ sources de trafic.',
            ],
            [
                'q' => 'Ai-je besoin de compétences de développement ?',
                'a' => 'Non. Collez un snippet et c’est en ligne. Les équipes avancées peuvent étendre via webhooks et API.',
            ],
            [
                'q' => 'Est-ce que cela réduit le risque de compte ?',
                'a' => 'L’objectif est un scale plus sûr : filtrer le trafic risqué avant les annonces, appliquer des règles conformes et tout suivre en temps réel.',
            ],
        ],
    ],
];
