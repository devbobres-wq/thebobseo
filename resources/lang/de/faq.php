<?php

return [
    'meta' => [
        'title'               => 'FAQ — :company | Ad Cloaking & Traffic-Schutz',
        'description'         => 'Antworten zu :company: Cloaking, Bot/VPN-Filterung, Routing-Regeln, Integrationen, Abrechnung, Krypto-Zahlungen, Aktivierungszeiten u. v. m.',
        'keywords'            => 'ad cloaking faq, cloaker hilfe, bot filterung, vpn/proxy erkennung, regelbasiertes routing, traffic schutz, :company_lc support',
        'og_locale'           => 'de_DE',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Alles zu Cloaking, Filterung, Integrationen, Abrechnung und Setup.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Schnelle Antworten zu Cloaking & Traffic-Filterung von :company.',
    ],

    'breadcrumb' => [
        'title_html' => 'Cloaking-<span>FAQ</span>',
        'kicker'     => 'Alles über Cloaking, Filterung & Setup',
        'home'       => 'Startseite',
        'current'    => 'FAQ',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Häufig</span> gestellte Fragen',
        'subtitle'   => 'Kurze Antworten zu :company — Ad Cloaking, Bot/VPN-Filterung, Routing-Regeln, Integrationen, Abrechnung, Testphase u. a.',
    ],

    'items' => [
        [
            'q' => 'Was ist :company und wie funktioniert Cloaking?',
            'a' => ':company ist eine richtlinienbewusste Routing- und Traffic-Filterplattform. Wir bewerten Signale wie IP/ASN, VPN/Proxy-Nutzung, Geo, Gerät/OS, Sprache, User-Agent und Verhalten, um Besucher zu segmentieren und korrekt zu routen—Betrug zu reduzieren und ROAS zu schützen.',
        ],
        [
            'q' => 'Ist Cloaking mit Werberichtlinien vereinbar?',
            'a' => 'Unsere Tools helfen, ungültigen Traffic zu filtern und Besucher zu routen. Die Einhaltung der Richtlinien von Meta, Google, TikTok etc. sowie geltender Gesetze liegt in Ihrer Verantwortung. :company darf nicht genutzt werden, um Reviewer zu täuschen oder Werberegeln zu verletzen.',
        ],
        [
            'q' => 'Welche Plattformen und Quellen werden unterstützt?',
            'a' => 'Quellenagnostisch: Facebook/Instagram, Google Ads, TikTok, YouTube, Native, Programmatic/DSPs, Affiliates, Direct Buys. Web-Traffic kann mit :company gefiltert und geroutet werden.',
        ],
        [
            'q' => 'Wie integriere ich :company?',
            'a' => 'Leichtes JS/PHP-Snippet einbinden oder Server-zu-Server-Redirects und unsere REST-API nutzen. Es gibt WordPress-Snippets und Middleware-Beispiele. Unser Team unterstützt beim Setup.',
        ],
        [
            'q' => 'Welche Signale filtert ihr?',
            'a' => 'IP-Reputation & ASN/ISP, VPN/Proxy/TOR, Gerät/OS, Browser/User-Agent, Sprache/Locale, Geo- & Velocity-Checks, Verweildauer, Basisverhalten. Presets mit eigenen Regeln kombinierbar.',
        ],
        [
            'q' => 'Verlangsamt die Filterung meine Seiten?',
            'a' => 'Entscheidungen werden gecacht und am Edge mit geringer Latenz getroffen. Typisch unter 50 ms End-to-End. Strengere asynchrone Checks sind optional.',
        ],
        [
            'q' => 'Wie schnell werde ich nach Registrierung aktiviert?',
            'a' => 'Sofort. Workspace anlegen, Snippet einfügen und Traffic routen. Enterprise-Add-ons oder Custom Rules schalten wir am selben Tag frei.',
        ],
        [
            'q' => 'Akzeptiert ihr Kryptowährungen?',
            'a' => 'Ja. Gängige Kryptowährungen für Monats- und Jahrespläne. Nach Kontoerstellung Support für Adresse oder Rechnung kontaktieren.',
        ],
        [
            'q' => 'Gibt es eine Testphase? Wie läuft die Abrechnung?',
            'a' => 'Ja—kostenlos starten, um Filter-Genauigkeit & Dashboards zu validieren. Monatlich oder jährlich (mit Rabatt). Kündigung jederzeit im Dashboard.',
        ],
        [
            'q' => 'Wie schneidet :company im Vergleich zu anderen Cloakern ab?',
            'a' => ':company fokussiert Richtlinienkonformität, zuverlässiges Fingerprinting und transparente Analysen. IP/ASN-Intelligenz mit Geräte- und Verhaltenssignalen, exportierbare Entscheidungslogs und schneller Support. Viele Tools sind Black Boxes—wir zeigen das „Warum“ jeder Entscheidung.',
        ],
        [
            'q' => 'Kann ich eigene Domains und Landingpages nutzen?',
            'a' => 'Absolut. Eigene (Sub-)Domains zeigen und Traffic auf beliebige URLs, Split-Tests oder geo/geräte-spezifische Seiten routen.',
        ],
        [
            'q' => 'Speichert ihr Nutzerdaten? Gibt es eine DPA?',
            'a' => 'Minimalprotokolle für Sicherheit & Analysen (z. B. IP, User-Agent, Entscheidung). Aufbewahrung pro Plan konfigurierbar. DPA auf Anfrage.',
        ],
        [
            'q' => 'Was passiert, wenn ein Ad-Reviewer meinen Link aufruft?',
            'a' => 'Ihre Regeln entscheiden. Z. B. compliance-konforme Seite oder Soft-404 für Reviewer, echte Nutzer auf das Hauptangebot.',
        ],
        [
            'q' => 'Kann ich Logs exportieren und mit BI-Tools integrieren?',
            'a' => 'Ja. Export als CSV, per Webhooks oder API in Ihr Data Warehouse/BI.',
        ],
        [
            'q' => 'Bietet ihr 24/7-Support?',
            'a' => 'Ja. 24/7 Chat/E-Mail-Support für alle bezahlten Pläne, optionale SLA-Upgrades für Enterprise.',
        ],
    ],
];
