<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => 'Precios de :company | Cloaking de anuncios y protección de tráfico',
        'description'  => 'Planes de precios de :company – cloaking avanzado, filtrado de bots y protección de tráfico para Facebook Ads, Google Ads, TikTok y más. Empieza tu prueba gratuita hoy.',
        'keywords'     => 'precios de cloaking de anuncios, planes de filtrado de tráfico, SaaS cloaker, protección de campañas publicitarias, software de filtrado de bots, cloaking para Facebook Ads, cloaking para Google Ads, cloaking para TikTok',
        'og_title'     => 'Precios — :company',
        'og_description'=> 'Cloaking con IA, filtrado de bots y VPN/proxy, enrutamiento basado en reglas y análisis en vivo para escalar con seguridad.',
        'twitter_title'=> 'Precios — :company',
        'twitter_description' => 'Protege campañas con cloaking, filtrado y análisis en todas las principales plataformas de anuncios.',
        'og_locale'    => 'es_ES',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        'title_html'   => '<span>Precios</span> simples y transparentes',
        'kicker'       => 'Cloaking con IA, filtrado de bots y VPN/proxy y análisis en tiempo real. Empieza gratis — no se requiere tarjeta de crédito.',
        'save_pill'    => 'Ahorra 17% anual',
        'home'         => 'Inicio',
        'current'      => 'Precios',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Nuestros precios',
        'title_html'   => 'Elige el mejor plan para <span>:company</span>',
        'subtitle'     => 'Ya sea que ejecutes campañas pequeñas o compras globales de anuncios, :company protege tus anuncios con cloaking, filtrado de tráfico y análisis en tiempo real.',

        'tabs' => [
            'monthly'     => 'Mensual',
            'yearly'      => 'Anual',
            'yearly_save' => 'Ahorra 17%',
        ],

        'card' => [
            'cta'         => 'Comenzar prueba gratuita',
            'badge_starter'  => 'Inicial',
            'badge_popular'  => 'Popular',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => '¿Listo para empezar?',
        'title'       => 'Protege tus anuncios hoy',
        'subtitle'    => 'Comienza gratis. Sin riesgos. Cancela en cualquier momento.',
        'buttons' => [
            'watch_demo'   => 'Ver video demo',
            'start_trial'  => 'Comenzar prueba gratuita',
        ],
        'bullets' => [
            'Prueba gratuita de 7 días',
            'No se requiere tarjeta de crédito',
            'Pago seguro',
            'Soporte en vivo 24/7',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Período de facturación',
    ],

    'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Inicial',
            'priceMonth'  => 49,
            'priceYear'   => 490,
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Inicial',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 campaña activa',
                '50k visitas/mes',
                'Filtrado de servicios espía',
                'Filtrado VPN/Proxy',
                'Clics en tiempo real',
                'Integración PHP/JS',
                'GeoDB premium',
                'Soporte IPv4/IPv6',
                'Todas las fuentes de tráfico',
                'Soporte en vivo',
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
                '4 campañas activas',
                '300k visitas/mes',
                'Inteligencia de revisores',
                'Filtrado de bots (ML)',
                'Filtrado de servicios espía',
                'Filtrado VPN/Proxy',
                'Clics en tiempo real',
                'Integración PHP/JS',
                'GeoDB premium',
                'Soporte IPv4/IPv6',
                'Todas las fuentes de tráfico',
                'Soporte en vivo',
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
                '10 campañas activas',
                '1M visitas/mes',
                'Filtrado de servicios espía',
                'Filtrado VPN/Proxy',
                'Clics en tiempo real',
                'Integración PHP/JS',
                'GeoDB premium',
                'Soporte IPv4/IPv6',
                'Todas las fuentes de tráfico',
                'Soporte en vivo',
            ],
        ],
    ],

    'bullets'     => [
        'Configuración JS/PHP en 5 minutos',
        'Enrutamiento por GEO/dispositivo/referente',
        'Reputación IP y huellas digitales',
        'Registros exportables y Webhooks',
    ],

];
