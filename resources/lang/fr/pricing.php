<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => 'Tarifs :company | Cloaking publicitaire & protection du trafic',
        'description'  => 'Plans tarifaires de :company – cloaking avancé, filtrage des bots et protection du trafic pour Facebook Ads, Google Ads, TikTok et plus encore. Commencez votre essai gratuit dès aujourd\'hui.',
        'keywords'     => 'tarifs cloaking publicitaire, plans filtrage trafic, SaaS cloaker, protection campagnes publicitaires, logiciel filtrage bots, cloaking Facebook Ads, cloaking Google Ads, cloaking TikTok',
        'og_title'     => 'Tarifs — :company',
        'og_description'=> 'Cloaking alimenté par IA, filtrage des bots et VPN/proxy, routage basé sur des règles et analyses en direct pour évoluer en toute sécurité.',
        'twitter_title'=> 'Tarifs — :company',
        'twitter_description' => 'Protégez vos campagnes avec cloaking, filtrage et analyses sur les principales plateformes publicitaires.',
        'og_locale'    => 'fr_FR',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        'title_html'   => 'Tarifs <span>simples et transparents</span>',
        'kicker'       => 'Cloaking alimenté par IA, filtrage bots & VPN/proxy et analyses en temps réel. Commencez gratuitement — sans carte bancaire.',
        'save_pill'    => 'Économisez 17% par an',
        'home'         => 'Accueil',
        'current'      => 'Tarifs',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Nos tarifs',
        'title_html'   => 'Choisissez le meilleur plan pour <span>:company</span>',
        'subtitle'     => 'Que vous gériez de petites campagnes ou des achats médias globaux, :company protège vos annonces avec cloaking, filtrage du trafic et analyses en temps réel.',

        'tabs' => [
            'monthly'     => 'Mensuel',
            'yearly'      => 'Annuel',
            'yearly_save' => 'Économisez 17%',
        ],

        'card' => [
            'cta'         => 'Commencer l’essai gratuit',
            'badge_starter'  => 'Débutant',
            'badge_popular'  => 'Populaire',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => 'Prêt à commencer ?',
        'title'       => 'Protégez vos annonces dès aujourd\'hui',
        'subtitle'    => 'Commencez gratuitement. Aucun risque. Résiliable à tout moment.',
        'buttons' => [
            'watch_demo'   => 'Voir la vidéo démo',
            'start_trial'  => 'Commencer l’essai gratuit',
        ],
        'bullets' => [
            'Essai gratuit de 7 jours',
            'Aucune carte bancaire requise',
            'Paiement sécurisé',
            'Support en direct 24/7',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Période de facturation',
    ],

    'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Débutant',
            'priceMonth'  => 49,
            'priceYear'   => 490,
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Débutant',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 campagne active',
                '50k visites/mois',
                'Filtrage des services espions',
                'Filtrage VPN/Proxy',
                'Clics en temps réel',
                'Intégration PHP/JS',
                'GeoDB premium',
                'Support IPv4/IPv6',
                'Toutes les sources de trafic',
                'Support en direct',
            ],
        ],
        [
            'code'        => 'basic',
            'name'        => 'Populaire',
            'priceMonth'  => 159,
            'priceYear'   => 1590,
            'flows'       => 3,
            'headerClass' => 'active-2 top_view',
            'badge'       => 'Populaire',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '4 campagnes actives',
                '300k visites/mois',
                'Intelligence des réviseurs',
                'Filtrage des bots (ML)',
                'Filtrage des services espions',
                'Filtrage VPN/Proxy',
                'Clics en temps réel',
                'Intégration PHP/JS',
                'GeoDB premium',
                'Support IPv4/IPv6',
                'Toutes les sources de trafic',
                'Support en direct',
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
                '10 campagnes actives',
                '1M visites/mois',
                'Filtrage des services espions',
                'Filtrage VPN/Proxy',
                'Clics en temps réel',
                'Intégration PHP/JS',
                'GeoDB premium',
                'Support IPv4/IPv6',
                'Toutes les sources de trafic',
                'Support en direct',
            ],
        ],
    ],

    'bullets'     => [
        'Installation JS/PHP en 5 minutes',
        'Routage par GEO/appareil/référent',
        'Réputation IP & empreintes digitales',
        'Logs exportables & Webhooks',
    ],

];
