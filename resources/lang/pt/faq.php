<?php

return [
    'meta' => [
        'title'               => 'FAQ — :company | Cloaking de anúncios & proteção de tráfego',
        'description'         => 'Respostas sobre :company: cloaking, filtragem de bots/VPN, regras de roteamento, integrações, faturamento, pagamentos em cripto, tempos de ativação e mais.',
        'keywords'            => 'faq cloaking anúncios, ajuda cloaker, filtragem de bots, detecção vpn/proxy, roteamento por regras, proteção de tráfego, suporte :company_lc',
        'og_locale'           => 'pt_PT',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Tudo o que precisa saber sobre cloaking, filtragem, integrações, faturamento e configuração.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Respostas rápidas sobre cloaking e filtragem de tráfego da :company.',
    ],

    'breadcrumb' => [
        'title_html' => 'Cloaking <span>FAQ</span>',
        'kicker'     => 'Tudo sobre cloaking, filtragem & setup',
        'home'       => 'Início',
        'current'    => 'FAQ',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Perguntas</span> frequentes',
        'subtitle'   => 'Respostas rápidas sobre :company — cloaking de anúncios, filtragem de bots/VPN, regras de roteamento, integrações, faturamento, teste grátis e mais.',
    ],

    'items' => [
        [
            'q' => 'O que é :company e como o cloaking funciona?',
            'a' => ':company é uma plataforma de roteamento consciente de políticas e filtragem de tráfego. Avaliamos sinais como IP/ASN, uso de VPN/proxy, geo, dispositivo/SO, idioma, user-agent e comportamento para segmentar visitantes e direcioná-los à experiência correta—reduzindo fraude e protegendo o ROAS.',
        ],
        [
            'q' => 'O cloaking é compatível com as políticas das plataformas?',
            'a' => 'Nossas ferramentas ajudam a filtrar tráfego inválido e a rotear visitantes. É sua responsabilidade cumprir as políticas de Meta, Google, TikTok e as leis locais. :company não deve ser usado para enganar revisores nem violar regras de publicidade.',
        ],
        [
            'q' => 'Quais plataformas e fontes de tráfego são suportadas?',
            'a' => 'Somos agnósticos à origem: Facebook/Instagram, Google Ads, TikTok, YouTube, redes nativas, programática/DSPs, afiliados e compras diretas. Sendo tráfego web, você pode filtrá-lo e roteá-lo com :company.',
        ],
        [
            'q' => 'Como integro :company?',
            'a' => 'Adicione um snippet leve de JS/PHP ou use redirecionamentos servidor-a-servidor e nossa REST API. Fornecemos snippets para WordPress e exemplos de middleware. Nossa equipe ajuda no setup.',
        ],
        [
            'q' => 'Quais sinais vocês filtram?',
            'a' => 'Reputação de IP & ASN/ISP, uso de VPN/proxy/TOR, dispositivo/SO, navegador/user-agent, idioma/locale, verificações de geo & velocidade, tempo na página e padrões comportamentais básicos. Combine presets com regras próprias.',
        ],
        [
            'q' => 'A filtragem vai deixar minhas páginas mais lentas?',
            'a' => 'As decisões são em cache e tomadas na edge com baixa latência. Geralmente < 50 ms de ponta a ponta. Checks assíncronos mais rígidos são opcionais.',
        ],
        [
            'q' => 'Quão rápida é a ativação após o cadastro?',
            'a' => 'Instantânea. Crie o workspace, cole o snippet e comece a rotear. Add-ons enterprise ou regras personalizadas podem ser ativados no mesmo dia.',
        ],
        [
            'q' => 'Aceitam pagamentos em criptomoedas?',
            'a' => 'Sim. Criptos principais para planos mensais e anuais. Após criar sua conta, contate o suporte para endereço de pagamento ou fatura.',
        ],
        [
            'q' => 'Há teste grátis? Como funciona a cobrança?',
            'a' => 'Sim—comece grátis para validar a precisão da filtragem e os dashboards. Planos mensais ou anuais (com desconto). Cancelamento a qualquer momento.',
        ],
        [
            'q' => 'Como :company se compara a outros cloakers?',
            'a' => ':company foca em roteamento consciente de políticas, fingerprinting confiável e análises transparentes. Unimos inteligência IP/ASN a sinais de dispositivo e comportamento, oferecemos logs exportáveis e suporte ágil. Muitos são “caixa-preta”; nós mostramos o porquê de cada decisão.',
        ],
        [
            'q' => 'Posso usar meus próprios domínios e landings?',
            'a' => 'Claro. Direcione seus (sub)domínios e roteie para qualquer URL, variante de teste A/B ou página específica por geo/dispositivo.',
        ],
        [
            'q' => 'Vocês armazenam dados de usuários? Há DPA?',
            'a' => 'Armazenamos logs mínimos para segurança & análise (ex.: IP, user-agent, resultado da decisão). Retenção configurável por plano. DPA disponível sob solicitação.',
        ],
        [
            'q' => 'O que acontece se um revisor de anúncios acessar meu link?',
            'a' => 'Suas regras definem. Ex.: exibir página conforme ou soft-404 para revisores sinalizados, enquanto usuários reais seguem para sua oferta principal.',
        ],
        [
            'q' => 'Posso exportar logs e integrar com BI?',
            'a' => 'Sim. Exporte logs de decisão via CSV, webhooks ou API para seu data warehouse ou dashboards BI.',
        ],
        [
            'q' => 'Vocês oferecem suporte 24/7?',
            'a' => 'Sim. Suporte 24/7 por chat/e-mail para planos pagos, com SLAs opcionais para enterprise.',
        ],
    ],
];
