<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Servicios — :company | Cloaking de tráfico y filtrado avanzado',
        'description' => 'Explora los servicios de :company: cloaking con IA, filtrado de bots/VPN, enrutamiento basado en reglas y analíticas en tiempo real para proteger campañas en Facebook, Google, TikTok y más.',
        'keywords'    => 'cloaking, filtrado de tráfico, protección contra bots, filtrado VPN proxy, cloaking para afiliados, protección de campañas, enrutamiento por reglas, analíticas, :company',
        'og_title'       => 'Servicios — :company',
        'og_description' => 'Cloaking con IA, filtrado de bots y VPN/proxy, enrutamiento por reglas y paneles en vivo para escalar con seguridad.',
        'twitter_title'  => 'Servicios — :company',
        'twitter_desc'   => 'Protege tus campañas con cloaking, filtrado y analíticas en las principales plataformas.',
        'og_locale'      => 'es_ES',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Inicio',
        'services' => 'Servicios',
    ],
    'hero' => [
        'title_html' => 'Nuestros <span>Servicios</span>',
        'kicker'     => 'Suite de cloaking avanzado, filtrado de bots/VPN y protección de tráfico',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icono de cloaking de tráfico',
            'title' => 'Cloaking de tráfico',
            'desc'  => 'Oculta tus páginas de monetización a bots, revisores y herramientas espía, y muestra a los usuarios reales tu oferta que mejor convierte.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Reglas compatibles con políticas'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icono de filtrado de bots y VPN',
            'title' => 'Filtrado de bots y VPN/Proxy',
            'desc'  => 'Bloquea emuladores, granjas de clics e IP de riesgo en tiempo real con verificaciones de dispositivo, red y reputación.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + inteligencia IP'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icono de enrutamiento por reglas',
            'title' => 'Enrutamiento por reglas',
            'desc'  => 'Enruta por GEO, dispositivo, referente, idioma y reputación de IP para proteger KPIs y aumentar el ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/dispositivo/idioma'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Icono de analíticas en tiempo real',
            'title' => 'Analíticas en tiempo real',
            'desc'  => 'Observa clics, flags e impacto en conversiones al instante. Exporta logs para optimizar más rápido.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Paneles en vivo',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Icono de guardián de cumplimiento',
            'title' => 'Compliance Guard',
            'desc'  => 'Controles conscientes de políticas para reducir bloqueos y revisiones en Facebook, Google, TikTok y más.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Escalado seguro',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Icono de integración sencilla',
            'title' => 'Integración sencilla',
            'desc'  => 'Inserta un snippet JS o PHP y estarás en vivo en minutos—sin cambios en servidor o DNS.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => 'Configuración en 5 min',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Icono de prevención de fraude',
            'title' => 'Prevención de fraude',
            'desc'  => 'Reduce el gasto desperdiciado por granjas de clics y automatización con bloqueo adaptativo y listas permitidas.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Menos fraude',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Icono de funciones para equipos y agencias',
            'title' => 'Equipos y Agencias',
            'desc'  => 'Espacios de trabajo, roles y registros de auditoría para colaborar limpiamente entre múltiples campañas y clientes.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Icono de servicios profesionales',
            'title' => 'Servicios Pro & Setup',
            'desc'  => 'Onboarding “white-glove”, diseño de reglas y soporte experto 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Ayuda experta',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Lo que obtienes',
        'title_html'  => 'Escala con inteligencia con <span>:company</span>',
        'text'        => 'Nuestros filtros con IA, reglas conscientes de políticas y analíticas en vivo mantienen fuera a revisores y bots—para que los usuarios reales entren en los embudos que convierten.',
        'bullets'     => [
            'Configuración JS/PHP en 5 minutos',
            'Enrutamiento por GEO/dispositivo/referente',
            'Reputación de IP y fingerprinting',
            'Logs exportables y webhooks',
        ],
        'cta'         => 'Comenzar',
        'faq' => [
            [
                'q' => '¿Qué plataformas publicitarias son compatibles?',
                'a' => ':company funciona de inmediato con Facebook, Google, TikTok, YouTube, Snapchat, native ads y 100+ fuentes de tráfico.',
            ],
            [
                'q' => '¿Necesito conocimientos de desarrollo?',
                'a' => 'No. Pega un snippet y estarás en vivo. Los equipos avanzados pueden ampliar con webhooks y API.',
            ],
            [
                'q' => '¿Esto reduce el riesgo de la cuenta?',
                'a' => 'El objetivo es un escalado más seguro: filtra el tráfico riesgoso antes de que llegue a tus anuncios, aplica reglas de cumplimiento y monitorea todo en tiempo real.',
            ],
        ],
    ],
];
