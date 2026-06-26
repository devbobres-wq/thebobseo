<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Traducciones de la Página de Pago (Checkout Translation Strings)
    |--------------------------------------------------------------------------
    */

    'gateway_status' => 'Pasarela de pago segura cifrada con SSL',

    // Línea de tiempo / Pasos del Plan de Activación
    'timeline' => [
        'title' => 'Su Plan de Activación',
        'step_1' => [
            'title' => '1. Plan Elegido',
            'status' => 'Completado',
        ],
        'step_2' => [
            'title' => '2. Pagar Suscripción',
            'status' => 'Paso Actual',
        ],
        'step_3' => [
            'title' => '3. Entrega Rápida',
            'status' => 'Correo Inmediato',
        ],
        'step_4' => [
            'title' => '4. Transmisión en Vivo',
            'status' => 'Listo para Reproducir',
        ],
    ],

    // Información del Producto / Paquete
    'product' => [
        'title' => 'Paquete de Suscripción (:duration Meses)',
        'description' => 'Activación instantánea enviada directamente a su correo electrónico de contacto. Servidores de alta velocidad con total facilidad de configuración.',
    ],

    // Desglose de Factura / Precios
    'invoice' => [
        'package_label' => 'Paquete de Suscripción (:duration Meses)',
        'delivery_label' => 'Gastos de Envío Digital',
        'free_badge' => 'Gratis',
        'guarantee_label' => 'Garantía de Procesamiento Seguro',
        'total_label' => 'Precio Total',
        'tax_inclusive_notice' => 'Todos los impuestos y el IVA incluidos',
    ],

    // Formulario y Botón de Acción
    'form' => [
        'email_label' => 'Su Dirección de Correo Electrónico',
        'email_placeholder' => 'nombre@ejemplo.es',
        'submit_button' => 'Comenzar a Pagar Ahora',
        'security_notice' => '<b>Verificación de Presupuesto Seguro:</b> Sus datos de pago están aislados y se procesan de forma totalmente segura. Nunca se aplicarán cargos secundarios ni renovaciones automáticas de suscripción.',
    ],'badges' => [
    'fast_activation' => 'Activación rápida',
    'secure_payment'  => 'Pago seguro',
],'purchase_now' => 'Comprar ahora',
'fac_live_details' => 'Página de pago',
];
