<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Serviços — :company | Ocultação de Tráfego & Filtragem Avançada',
        'description' => 'Explore os serviços da :company: cloaking com IA, filtragem de bots/VPN, roteamento baseado em regras e análises em tempo real para proteger campanhas no Facebook, Google, TikTok e mais.',
        'keywords'    => 'cloaking de anúncios, filtragem de tráfego, proteção contra bots, filtragem de VPN proxy, cloaking de afiliados, proteção de campanhas, roteamento por regras, análises, :company',
        'og_title'       => 'Serviços — :company',
        'og_description' => 'Cloaking com IA, filtragem de bots e VPN/proxy, roteamento por regras e dashboards ao vivo para escalar com segurança.',
        'twitter_title'  => 'Serviços — :company',
        'twitter_desc'   => 'Proteja campanhas com cloaking, filtragem e análises nas principais plataformas.',
        'og_locale'      => 'pt_BR',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Início',
        'services' => 'Serviços',
    ],
    'hero' => [
        'title_html' => 'Nossos <span>Serviços</span>',
        'kicker'     => 'Suite de cloaking avançado, filtro de bots/VPN e proteção de tráfego',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Ícone de cloaking de tráfego',
            'title' => 'Cloaking de Tráfego',
            'desc'  => 'Oculte suas páginas de conversão de bots, revisores e ferramentas espiãs, mostrando aos usuários reais sua melhor oferta.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Regras alinhadas às políticas'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Ícone de filtragem de bots e VPN',
            'title' => 'Filtragem de Bots e VPN/Proxy',
            'desc'  => 'Bloqueie emuladores, fazendas de cliques e IPs de risco em tempo real com checagens de dispositivo, rede e reputação.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + inteligência de IP'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Ícone de roteamento por regras',
            'title' => 'Roteamento por Regras',
            'desc'  => 'Roteie por GEO, dispositivo, referenciador, idioma e reputação do IP para proteger KPIs e aumentar o ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/dispositivo/idioma'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Ícone de análises em tempo real',
            'title' => 'Análises em Tempo Real',
            'desc'  => 'Veja cliques, flags e impacto nas conversões conforme acontecem. Exporte logs para otimizar mais rápido.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Dashboards ao vivo',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Ícone de compliance',
            'title' => 'Compliance Guard',
            'desc'  => 'Controles sensíveis às políticas para reduzir bans e revisões no Facebook, Google, TikTok e mais.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Escala mais segura',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Ícone de integração fácil',
            'title' => 'Integração Fácil',
            'desc'  => 'Cole um snippet JS ou PHP e fique no ar em minutos—sem mudar servidor ou DNS.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => 'Setup em 5 min',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Ícone de prevenção a fraude',
            'title' => 'Prevenção de Fraude',
            'desc'  => 'Reduza desperdícios de fazendas de cliques e automação com bloqueio adaptativo e allowlists.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Menos fraude',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Ícone para equipes e agências',
            'title' => 'Equipes & Agências',
            'desc'  => 'Workspaces, papéis e logs de auditoria para colaboração limpa entre múltiplas campanhas e clientes.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Ícone de serviços profissionais',
            'title' => 'Serviços Pro & Setup',
            'desc'  => 'Onboarding white-glove, design de regras e troubleshooting por nossa equipe especialista 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Ajuda especialista',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'O que você recebe',
        'title_html'  => 'Escale com inteligência com a <span>:company</span>',
        'text'        => 'Nossos filtros com IA, regras alinhadas às políticas e análises ao vivo mantêm revisores e bots fora — usuários reais seguem para funis que convertem.',
        'bullets'     => [
            'Setup JS/PHP em 5 minutos',
            'Roteamento por GEO/dispositivo/referenciador',
            'Reputação de IP & fingerprinting',
            'Logs exportáveis & webhooks',
        ],
        'cta'         => 'Começar',
        'faq' => [
            [
                'q' => 'Quais plataformas de anúncios são compatíveis?',
                'a' => ':company funciona imediatamente com Facebook, Google, TikTok, YouTube, Snapchat, anúncios nativos e 100+ fontes de tráfego.',
            ],
            [
                'q' => 'Preciso de habilidades de desenvolvedor?',
                'a' => 'Não. Cole um snippet e vá ao ar. Equipes avançadas podem estender via webhooks e API.',
            ],
            [
                'q' => 'Isso reduz o risco da conta?',
                'a' => 'O objetivo é escalar com segurança: filtre tráfego arriscado antes de chegar aos anúncios, aplique regras de compliance e monitore tudo em tempo real.',
            ],
        ],
    ],
];
