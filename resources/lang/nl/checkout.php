<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Vertalingen voor de Afrekenpagina (Checkout Translation Strings)
    |--------------------------------------------------------------------------
    */

    'gateway_status' => 'Beveiligde SSL-betalingsgateway',

    // Activeringsplan / Tijdlijn stappen
    'timeline' => [
        'title' => 'Jouw Activeringsplan',
        'step_1' => [
            'title' => '1. Plan Gekozen',
            'status' => 'Voltooid',
        ],
        'step_2' => [
            'title' => '2. Betaling',
            'status' => 'Huidige Stap',
        ],
        'step_3' => [
            'title' => '3. Snelle Levering',
            'status' => 'Directe E-mail',
        ],
        'step_4' => [
            'title' => '4. Live Streaming',
            'status' => 'Klaar voor Start',
        ],
    ],

    // Product- / Pakketinformatie
    'product' => [
        'title' => 'Abonnementspakket (:duration Maanden)',
        'description' => 'Directe activering rechtstreeks verzonden naar je opgegeven e-mailadres. Hogesnelheidsservers met absoluut installatiegemak.',
    ],

    // Factuuroverzicht / Prijzen
    'invoice' => [
        'package_label' => 'Abonnementspakket (:duration Maanden)',
        'delivery_label' => 'Digitale Leveringskosten',
        'free_badge' => 'Gratis',
        'guarantee_label' => 'Garantie op Veilige Verwerking',
        'total_label' => 'Totale Prijs',
        'tax_inclusive_notice' => 'Inclusief alle belastingen & btw',
    ],

    // Formulier en Actieknop
    'form' => [
        'email_label' => 'Jouw E-mailadres',
        'email_placeholder' => 'naam@voorbeeld.nl',
        'submit_button' => 'Nu Veilig Betalen',
        'security_notice' => '<b>Veilig Budget Verificatie:</b> Je betalingsgegevens worden geïsoleerd en volledig veilig verwerkt. Er worden nooit automatisch extra kosten of abonnementsverlengingen in rekening gebracht.',
    ],'badges' => [
    'fast_activation' => 'Snelle activatie',
    'secure_payment'  => 'Veilige betaling',
],'purchase_now' => 'Nu kopen',
'fac_live_details' => 'Betaalpagina',
];
