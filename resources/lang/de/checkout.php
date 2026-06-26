<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Checkout-Übersetzungen (Checkout Translation Strings)
    |--------------------------------------------------------------------------
    */

    'gateway_status' => 'Sicheres SSL-Zahlungsgateway',

    // Aktivierungsplan / Timeline-Schritte
    'timeline' => [
        'title' => 'Ihr Aktivierungsplan',
        'step_1' => [
            'title' => '1. Plan ausgewählt',
            'status' => 'Abgeschlossen',
        ],
        'step_2' => [
            'title' => '2. Pass bezahlen',
            'status' => 'Aktueller Schritt',
        ],
        'step_3' => [
            'title' => '3. Schnelle Lieferung',
            'status' => 'Sofortige E-Mail',
        ],
        'step_4' => [
            'title' => '4. Live-Streaming',
            'status' => 'Bereit zum Abspielen',
        ],
    ],

    // Produkt- / Paketinformationen
    'product' => [
        'title' => 'Abonnement-Paket (:duration Monate)',
        'description' => 'Sofortige Bereitstellung direkt an Ihre Kontakt-E-Mail-Adresse. Hochgeschwindigkeitsserver mit absolut komfortabler Einrichtung.',
    ],

    // Rechnungsaufschlüsselung / Preise
    'invoice' => [
        'package_label' => 'Abonnement-Paket (:duration Monate)',
        'delivery_label' => 'Digitale Liefergebühren',
        'free_badge' => 'Kostenlos',
        'guarantee_label' => 'Sichere Verarbeitungsgarantie',
        'total_label' => 'Gesamtpreis',
        'tax_inclusive_notice' => 'Inklusive aller Steuern & MwSt.',
    ],

    // Formular und Button
    'form' => [
        'email_label' => 'Ihre E-Mail-Adresse',
        'email_placeholder' => 'name@beispiel.de',
        'submit_button' => 'Jetzt Zahlung starten',
        'security_notice' => '<b>Sichere Budget-Verifizierung:</b> Ihre Zahlungsdaten werden isoliert und absolut sicher verarbeitet. Es fallen niemals automatische Folgekosten oder ungewollte Abonnement-Verlängerungen an.',
    ], 'badges' => [
    'fast_activation' => 'Schnelle Aktivierung',
    'secure_payment'  => 'Sichere Zahlung',
],'purchase_now' => 'Jetzt kaufen',
'fac_live_details' => 'Zahlungsseite',
];
