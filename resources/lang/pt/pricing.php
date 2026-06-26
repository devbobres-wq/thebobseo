<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => 'Preços :company | Cloaking de Anúncios & Proteção de Tráfego',
        'description'  => 'Planos de preços :company – cloaking avançado, filtragem de bots e proteção de tráfego para Facebook Ads, Google Ads, TikTok e muito mais. Comece seu teste grátis hoje.',
        'keywords'     => 'preço cloaking anúncios, planos filtragem tráfego, SaaS cloaker, proteção campanha publicitária, software filtragem bots, cloaking Facebook Ads, cloaking Google Ads, cloaking TikTok',
        'og_title'     => 'Preços — :company',
        'og_description'=> 'Cloaking com IA, filtragem de bots e VPN/proxy, roteamento baseado em regras e análises ao vivo para escalar com segurança.',
        'twitter_title'=> 'Preços — :company',
        'twitter_description' => 'Proteja campanhas com cloaking, filtragem e análises em todas as principais plataformas de anúncios.',
        'og_locale'    => 'pt_PT',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        'title_html'   => '<span>Preços</span> simples e transparentes',
        'kicker'       => 'Cloaking com IA, filtragem de bots e VPN/proxy e análises em tempo real. Comece grátis — sem cartão de crédito.',
        'save_pill'    => 'Poupe 17% anualmente',
        'home'         => 'Início',
        'current'      => 'Preços',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Nossos Preços',
        'title_html'   => 'Escolha o Melhor Plano para <span>:company</span>',
        'subtitle'     => 'Seja em campanhas pequenas ou compras globais de anúncios, :company protege seus anúncios com cloaking, filtragem de tráfego e análises em tempo real.',

        'tabs' => [
            'monthly'     => 'Mensal',
            'yearly'      => 'Anual',
            'yearly_save' => 'Poupe 17%',
        ],

        'card' => [
            'cta'         => 'Iniciar Teste Grátis',
            'badge_starter'  => 'Iniciante',
            'badge_popular'  => 'Popular',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => 'Pronto para começar?',
        'title'       => 'Proteja seus Anúncios Hoje',
        'subtitle'    => 'Comece grátis. Sem riscos. Cancele a qualquer momento.',
        'buttons' => [
            'watch_demo'   => 'Assistir Vídeo Demo',
            'start_trial'  => 'Iniciar Teste Grátis',
        ],
        'bullets' => [
            'Teste grátis de 7 dias',
            'Sem cartão de crédito',
            'Checkout seguro',
            'Suporte ao vivo 24/7',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Período de cobrança',
    ],

    'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Iniciante',
            'priceMonth'  => 49,
            'priceYear'   => 490,
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Iniciante',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 Campanha Ativa',
                '50k visitas/mês',
                'Filtragem de serviços espiões',
                'Filtragem VPN/Proxy',
                'Cliques em tempo real',
                'Integração PHP/JS',
                'GeoDB Premium',
                'Suporte IPv4/IPv6',
                'Todas as fontes de tráfego',
                'Suporte ao vivo',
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
                '4 Campanhas Ativas',
                '300k visitas/mês',
                'Inteligência de revisores',
                'Filtragem de bots (ML)',
                'Filtragem de serviços espiões',
                'Filtragem VPN/Proxy',
                'Cliques em tempo real',
                'Integração PHP/JS',
                'GeoDB Premium',
                'Suporte IPv4/IPv6',
                'Todas as fontes de tráfego',
                'Suporte ao vivo',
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
                '10 Campanhas Ativas',
                '1M visitas/mês',
                'Filtragem de serviços espiões',
                'Filtragem VPN/Proxy',
                'Cliques em tempo real',
                'Integração PHP/JS',
                'GeoDB Premium',
                'Suporte IPv4/IPv6',
                'Todas as fontes de tráfego',
                'Suporte ao vivo',
            ],
        ],
    ],

    'bullets'     => [
        'Configuração JS/PHP em 5 minutos',
        'Roteamento GEO/dispositivo/referência',
        'Reputação de IP e impressão digital',
        'Logs exportáveis & Webhooks',
    ],

];
