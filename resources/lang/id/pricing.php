<?php

return [

    // ------------ Meta / SEO ------------
    'meta' => [
        'title'        => 'Harga :company | Cloaking Iklan & Perlindungan Trafik',
        'description'  => 'Paket harga :company – cloaking canggih, pemfilteran bot, dan perlindungan trafik untuk Facebook Ads, Google Ads, TikTok, dan lainnya. Mulai uji coba gratis hari ini.',
        'keywords'     => 'harga layanan cloaking iklan, paket pemfilteran trafik, SaaS cloaker, perlindungan kampanye iklan, software pemfilteran bot, cloaking untuk Facebook Ads, cloaking untuk Google Ads, cloaking untuk TikTok',
        'og_title'     => 'Harga — :company',
        'og_description'=> 'Cloaking berbasis AI, pemfilteran bot & VPN/proxy, routing berbasis aturan, dan analitik langsung untuk skala yang aman.',
        'twitter_title'=> 'Harga — :company',
        'twitter_description' => 'Lindungi kampanye dengan cloaking, pemfilteran, dan analitik di semua platform iklan utama.',
        'og_locale'    => 'id_ID',
    ],

    // ------------ Breadcrumb ------------
    'breadcrumb' => [
        'title_html'   => '<span>Harga</span> sederhana & transparan',
        'kicker'       => 'Cloaking berbasis AI, pemfilteran bot & VPN/proxy, serta analitik waktu nyata. Mulai gratis — tanpa kartu kredit.',
        'save_pill'    => 'Hemat 17% per tahun',
        'home'         => 'Beranda',
        'current'      => 'Harga',
    ],

    // ------------ Main Section ------------
    'section' => [
        'badge'        => 'Harga Kami',
        'title_html'   => 'Pilih Paket Terbaik untuk <span>:company</span>',
        'subtitle'     => 'Baik kampanye kecil maupun pembelian iklan global, :company melindungi iklan Anda dengan cloaking, pemfilteran trafik, dan analitik waktu nyata.',

        'tabs' => [
            'monthly'     => 'Bulanan',
            'yearly'      => 'Tahunan',
            'yearly_save' => 'Hemat 17%',
        ],

        'card' => [
            'cta'         => 'Mulai Uji Coba Gratis',
            'badge_starter'  => 'Pemula',
            'badge_popular'  => 'Populer',
            'badge_premium'  => 'Premium',
        ],
    ],

    // ------------ CTA Stripe ------------
    'cta' => [
        'badge'       => 'Siap Memulai?',
        'title'       => 'Lindungi Iklan Anda Hari Ini',
        'subtitle'    => 'Mulai gratis. Tanpa risiko. Bisa dibatalkan kapan saja.',
        'buttons' => [
            'watch_demo'   => 'Tonton Video Demo',
            'start_trial'  => 'Mulai Uji Coba Gratis',
        ],
        'bullets' => [
            'Uji coba gratis 7 hari',
            'Tanpa kartu kredit',
            'Checkout aman',
            'Dukungan langsung 24/7',
        ],
    ],

    // ------------ Accessibility / ARIA ------------
    'aria' => [
        'billing_period' => 'Periode penagihan',
    ],

    'plans' => [
        [
            'code'        => 'starter',
            'name'        => 'Pemula',
            'priceMonth'  => 49,
            'priceYear'   => 490,
            'flows'       => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge'       => 'Pemula',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '1 Kampanye Aktif',
                '50k kunjungan/bulan',
                'Filter layanan mata-mata',
                'Filter VPN/Proxy',
                'Klik waktu nyata',
                'Integrasi PHP/JS',
                'GeoDB Premium',
                'Dukungan IPv4/IPv6',
                'Semua sumber trafik',
                'Dukungan langsung',
            ],
        ],
        [
            'code'        => 'basic',
            'name'        => 'Populer',
            'priceMonth'  => 159,
            'priceYear'   => 1590,
            'flows'       => 3,
            'headerClass' => 'active-2 top_view',
            'badge'       => 'Populer',
            'badgeClass'  => 'bg-white/20 text-white',
            'features'    => [
                '4 Kampanye Aktif',
                '300k kunjungan/bulan',
                'Intelijen Reviewer',
                'Filter bot (ML)',
                'Filter layanan mata-mata',
                'Filter VPN/Proxy',
                'Klik waktu nyata',
                'Integrasi PHP/JS',
                'GeoDB Premium',
                'Dukungan IPv4/IPv6',
                'Semua sumber trafik',
                'Dukungan langsung',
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
                '10 Kampanye Aktif',
                '1 juta kunjungan/bulan',
                'Filter layanan mata-mata',
                'Filter VPN/Proxy',
                'Klik waktu nyata',
                'Integrasi PHP/JS',
                'GeoDB Premium',
                'Dukungan IPv4/IPv6',
                'Semua sumber trafik',
                'Dukungan langsung',
            ],
        ],
    ],

    'bullets'     => [
        'Setup JS/PHP 5 menit',
        'Routing GEO/perangkat/referer',
        'Reputasi IP & fingerprinting',
        'Log dapat diekspor & Webhooks',
    ],

];
