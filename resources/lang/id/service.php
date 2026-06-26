<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Layanan — :company | Traffic Cloaking & Pemfilteran Lanjutan',
        'description' => 'Jelajahi layanan :company: cloaking bertenaga AI, pemfilteran bot/VPN, routing berbasis aturan, dan analitik real-time yang melindungi kampanye di Facebook, Google, TikTok, dan lainnya.',
        'keywords'    => 'cloaking iklan, pemfilteran traffic, perlindungan bot, pemfilteran VPN proxy, cloaking afiliasi, perlindungan kampanye, routing berbasis aturan, analitik, :company',
        'og_title'       => 'Layanan — :company',
        'og_description' => 'Cloaking berbasis AI, pemfilteran bot & VPN/proxy, routing berbasis aturan, serta analitik live untuk scaling yang aman.',
        'twitter_title'  => 'Layanan — :company',
        'twitter_desc'   => 'Lindungi kampanye dengan cloaking, filtering, dan analitik di platform iklan utama.',
        'og_locale'      => 'id_ID',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Beranda',
        'services' => 'Layanan',
    ],
    'hero' => [
        'title_html' => 'Layanan <span>Kami</span>',
        'kicker'     => 'Suite cloaking lanjutan, filter bot/VPN & perlindungan traffic',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Ikon Traffic Cloaking',
            'title' => 'Traffic Cloaking',
            'desc'  => 'Sembunyikan money page dari bot, reviewer, dan alat spy, sementara pengguna asli melihat penawaran terbaik Anda.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Aturan sesuai kebijakan'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Ikon Filter Bot & VPN',
            'title' => 'Filter Bot & VPN/Proxy',
            'desc'  => 'Blokir emulator, click farm, dan IP berisiko secara real-time dengan cek perangkat, jaringan, dan reputasi.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + intel IP'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Ikon Routing berbasis aturan',
            'title' => 'Routing Berbasis Aturan',
            'desc'  => 'Rute berdasarkan GEO, perangkat, referrer, bahasa, dan reputasi IP untuk melindungi KPI dan menaikkan ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/perangkat/bahasa'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Ikon analitik real-time',
            'title' => 'Analitik Real-time',
            'desc'  => 'Lihat klik, flag, dan dampak konversi saat itu juga. Ekspor log untuk optimasi lebih cepat.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Dashboard live',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Ikon penjaga kepatuhan',
            'title' => 'Compliance Guard',
            'desc'  => 'Kontrol sadar kebijakan untuk mengurangi ban dan review di Facebook, Google, TikTok, dan lainnya.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Scaling lebih aman',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Ikon integrasi mudah',
            'title' => 'Integrasi Mudah',
            'desc'  => 'Tempel snippet JS atau PHP dan live dalam hitungan menit—tanpa ubah server atau DNS.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => 'Setup 5 menit',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Ikon pencegahan fraud',
            'title' => 'Pencegahan Fraud',
            'desc'  => 'Kurangi pemborosan dari click farm & otomatisasi dengan pemblokiran adaptif dan allowlist.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Kurangi fraud',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Ikon fitur tim & agensi',
            'title' => 'Tim & Agensi',
            'desc'  => 'Workspace, peran, dan audit log untuk kolaborasi rapi di banyak kampanye dan klien.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Multi-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Ikon layanan profesional',
            'title' => 'Layanan Pro & Setup',
            'desc'  => 'Onboarding white-glove, desain aturan, dan troubleshooting oleh tim spesialis 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Bantuan ahli',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Yang Anda dapatkan',
        'title_html'  => 'Scale lebih cerdas dengan <span>:company</span>',
        'text'        => 'Filter berbantuan AI, aturan peka kebijakan, dan analitik live kami menjauhkan reviewer & bot—sehingga pengguna asli masuk ke funnel yang mengonversi.',
        'bullets'     => [
            'Setup JS/PHP 5 menit',
            'Routing GEO/perangkat/referrer',
            'Reputasi IP & fingerprinting',
            'Log dapat diekspor & webhook',
        ],
        'cta'         => 'Mulai Sekarang',
        'faq' => [
            [
                'q' => 'Platform iklan apa saja yang didukung?',
                'a' => ':company langsung berfungsi dengan Facebook, Google, TikTok, YouTube, Snapchat, iklan native, dan 100+ sumber traffic.',
            ],
            [
                'q' => 'Perlu skill developer?',
                'a' => 'Tidak. Tempel snippet dan langsung live. Tim mahir bisa memperluas via webhook & API.',
            ],
            [
                'q' => 'Apakah ini mengurangi risiko akun?',
                'a' => 'Tujuannya scaling yang lebih aman: saring traffic berisiko sebelum menyentuh iklan Anda, terapkan aturan sesuai kebijakan, dan pantau semuanya secara real-time.',
            ],
        ],
    ],
];
