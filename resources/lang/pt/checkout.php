<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Traduções da Página de Pagamento (Checkout Translation Strings)
    |--------------------------------------------------------------------------
    */

    'gateway_status' => 'Gateway de pagamento seguro encriptado com SSL',

    // Linha de tempo / Passos do Plano de Ativação
    'timeline' => [
        'title' => 'O Seu Plano de Ativação',
        'step_1' => [
            'title' => '1. Plano Escolhido',
            'status' => 'Concluído',
        ],
        'step_2' => [
            'title' => '2. Pagar Acesso',
            'status' => 'Passo Atual',
        ],
        'step_3' => [
            'title' => '3. Entrega Rápida',
            'status' => 'E-mail Imediato',
        ],
        'step_4' => [
            'title' => '4. Transmissão ao Vivo',
            'status' => 'Pronto a Reproduzir',
        ],
    ],

    // Informação do Produto / Pacote
    'product' => [
        'title' => 'Pacote de Assinatura (:duration Meses)',
        'description' => 'Ativação instantânea enviada diretamente para o seu e-mail de contacto. Servidores de alta velocidade com total facilidade de configuração.',
    ],

    // Detalhes da Fatura / Preços
    'invoice' => [
        'package_label' => 'Pacote de Assinatura (:duration Meses)',
        'delivery_label' => 'Custos de Envio Digital',
        'free_badge' => 'Gratuito',
        'guarantee_label' => 'Garantia de Processamento Seguro',
        'total_label' => 'Preço Total',
        'tax_inclusive_notice' => 'Todos os impostos e IVA incluídos',
    ],

    // Formulário e Botão de Ação
    'form' => [
        'email_label' => 'O Seu Endereço de E-mail',
        'email_placeholder' => 'nome@exemplo.pt',
        'submit_button' => 'Começar a Pagar Agora',
        'security_notice' => '<b>Verificação de Orçamento Seguro:</b> Os seus dados de pagamento estão isolados e são processados de forma totalmente segura. Nunca serão aplicados custos secundários ou renovações automáticas de assinatura.',
    ],'badges' => [
    'fast_activation' => 'Ativação rápida',
    'secure_payment'  => 'Pagamento seguro',
],'purchase_now' => 'Comprar agora',
'fac_live_details' => 'Página de pagamento',
];
