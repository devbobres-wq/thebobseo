<?php

return [
    'meta' => [
        'title'               => 'FAQ — :company | Cloaking de anuncios & protección de tráfico',
        'description'         => 'Respuestas sobre :company: cloaking, filtrado de bots/VPN, reglas de enrutamiento, integraciones, facturación, pagos en cripto, tiempos de activación y más.',
        'keywords'            => 'faq cloaking anuncios, ayuda cloaker, filtrado de bots, detección vpn/proxy, enrutamiento por reglas, protección de tráfico, soporte :company_lc',
        'og_locale'           => 'es_ES',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Todo lo que necesitas saber sobre cloaking, filtrado, integraciones, facturación y configuración.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Respuestas rápidas sobre cloaking y filtrado de tráfico de :company.',
    ],

    'breadcrumb' => [
        'title_html' => 'Cloaking <span>FAQ</span>',
        'kicker'     => 'Todo sobre cloaking, filtrado y configuración',
        'home'       => 'Inicio',
        'current'    => 'FAQ',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Preguntas</span> frecuentes',
        'subtitle'   => 'Respuestas rápidas sobre :company — cloaking de anuncios, filtrado de bots/VPN, reglas de enrutamiento, integraciones, facturación, prueba gratuita y más.',
    ],

    'items' => [
        [
            'q' => '¿Qué es :company y cómo funciona el cloaking?',
            'a' => ':company es una plataforma de enrutamiento consciente de políticas y filtrado de tráfico. Evaluamos señales como IP/ASN, uso de VPN/proxy, geo, dispositivo/SO, idioma, user-agent y comportamiento para segmentar visitantes y dirigirlos a la experiencia correcta—reduciendo fraude y protegiendo el ROAS.',
        ],
        [
            'q' => '¿El cloaking cumple con las políticas de las plataformas?',
            'a' => 'Nuestras herramientas ayudan a filtrar tráfico inválido y a enrutar visitantes. Eres responsable de cumplir con las políticas de Meta, Google, TikTok y las leyes locales. No se debe usar :company para engañar a revisores ni violar reglas publicitarias.',
        ],
        [
            'q' => '¿Qué plataformas y fuentes de tráfico se admiten?',
            'a' => 'Somos agnósticos: Facebook/Instagram, Google Ads, TikTok, YouTube, redes nativas, programática/DSPs, afiliados y compras directas. Si es tráfico web, puedes filtrarlo y enrutarlo con :company.',
        ],
        [
            'q' => '¿Cómo integro :company?',
            'a' => 'Agrega un snippet ligero de JS/PHP o usa redirecciones servidor-a-servidor y nuestra REST API. Ofrecemos snippets para WordPress y middleware de ejemplo. Nuestro equipo puede ayudarte con la configuración.',
        ],
        [
            'q' => '¿Qué señales filtráis?',
            'a' => 'Reputación de IP y ASN/ISP, uso de VPN/proxy/TOR, dispositivo/SO, navegador/user-agent, idioma/locale, geo y velocidad, tiempo en página y patrones básicos de comportamiento. Mezcla presets con tus propias reglas.',
        ],
        [
            'q' => '¿El filtrado ralentizará mis páginas?',
            'a' => 'Las decisiones se cachean y se toman en el edge con baja latencia. Normalmente menos de 50 ms de extremo a extremo. Puedes habilitar comprobaciones asíncronas más estrictas cuando sea necesario.',
        ],
        [
            'q' => '¿Cuánto tarda la activación tras registrarme?',
            'a' => 'Instantáneo. Al crear un espacio de trabajo, pegas el snippet y empiezas a enrutar tráfico. Complementos Enterprise o reglas personalizadas el mismo día.',
        ],
        [
            'q' => '¿Aceptan pagos con criptomonedas?',
            'a' => 'Sí. Aceptamos principales criptomonedas en planes mensuales y anuales. Tras crear tu cuenta, contacta soporte para dirección o factura en tu moneda preferida.',
        ],
        [
            'q' => '¿Hay prueba gratis? ¿Cómo funciona la facturación?',
            'a' => 'Sí—empieza gratis para validar la precisión del filtrado y los dashboards. Planes mensuales o anuales (con descuento anual). Puedes cancelar en cualquier momento.',
        ],
        [
            'q' => '¿Cómo se compara :company con otros cloakers?',
            'a' => ':company se centra en enrutamiento consciente de políticas, fingerprinting fiable y analítica transparente. Combinamos inteligencia IP/ASN con señales de dispositivo y comportamiento, ofrecemos logs exportables y soporte rápido. Muchas herramientas son “caja negra”; nosotros mostramos el porqué de cada decisión.',
        ],
        [
            'q' => '¿Puedo usar mis propios dominios y landings?',
            'a' => 'Por supuesto. Usa tus dominios/subdominios y enruta a cualquier URL destino, variante A/B o página específica por geo/dispositivo.',
        ],
        [
            'q' => '¿Guardáis datos de usuario? ¿Tenéis DPA?',
            'a' => 'Guardamos logs mínimos para seguridad y analítica (p. ej., IP, user-agent y resultados de decisión). Retención configurable por plan. DPA disponible bajo solicitud.',
        ],
        [
            'q' => '¿Qué ocurre si un revisor de anuncios abre mi enlace?',
            'a' => 'Lo deciden tus reglas. Por ejemplo, puedes mostrar una página conforme o un soft-404 a revisores marcados, mientras que los usuarios reales van a tu oferta principal.',
        ],
        [
            'q' => '¿Puedo exportar logs e integrar con BI?',
            'a' => 'Sí. Exporta logs de decisiones vía CSV, webhooks o API hacia tu data warehouse o dashboards BI.',
        ],
        [
            'q' => '¿Ofrecen soporte 24/7?',
            'a' => 'Sí. Soporte 24/7 por chat/email para planes de pago, con SLAs opcionales para Enterprise.',
        ],
    ],
];
