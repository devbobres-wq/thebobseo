<?php

return [

    'meta' => [
        'title'        => ':company Fiyatlandırma | Reklam Cloaking & Trafik Koruması',
        'description'  => ':company fiyat planları – gelişmiş cloaking, bot filtreleme ve trafik koruması. Facebook Ads, Google Ads, TikTok ve daha fazlası için. Bugün ücretsiz deneme başlatın.',
        'keywords'     => 'reklam cloaking fiyat, trafik filtreleme planları, SaaS cloaker, kampanya koruma, bot filtreleme yazılımı, Facebook Ads cloaking, Google Ads cloaking, TikTok cloaking',
        'og_title'     => 'Fiyatlar — :company',
        'og_description'=> 'AI destekli cloaking, bot & VPN/proxy filtreleme, kural tabanlı yönlendirme ve canlı analizler ile güvenli ölçekleme.',
        'twitter_title'=> 'Fiyatlar — :company',
        'twitter_description' => 'Kampanyalarınızı cloaking, filtreleme ve analiz ile koruyun.',
        'og_locale'    => 'tr_TR',
    ],

    'breadcrumb' => [
        'title_html'   => 'Basit ve şeffaf <span>Fiyatlandırma</span>',
        'kicker'       => 'AI destekli cloaking, bot ve VPN/proxy filtreleme, gerçek zamanlı analizler. Ücretsiz başlayın — kredi kartı gerekmez.',
        'save_pill'    => 'Yıllık %17 tasarruf edin',
        'home'         => 'Ana Sayfa',
        'current'      => 'Fiyatlar',
    ],

    'section' => [
        'badge'        => 'Fiyatlarımız',
        'title_html'   => '<span>:company</span> için en iyi planı seçin',
        'subtitle'     => 'İster küçük ister global kampanyalar yönetin, :company reklamlarınızı cloaking, trafik filtreleme ve gerçek zamanlı analizlerle korur.',

        'tabs' => [
            'monthly'     => 'Aylık',
            'yearly'      => 'Yıllık',
            'yearly_save' => '%17 tasarruf',
        ],

        'card' => [
            'cta'         => 'Ücretsiz Denemeyi Başlat',
            'badge_starter'  => 'Başlangıç',
            'badge_popular'  => 'Popüler',
            'badge_premium'  => 'Premium',
        ],
    ],

    'cta' => [
        'badge'       => 'Başlamaya hazır mısınız?',
        'title'       => 'Reklamlarınızı Bugün Koruyun',
        'subtitle'    => 'Ücretsiz başlayın. Risksiz. İstediğiniz zaman iptal edin.',
        'buttons' => [
            'watch_demo'   => 'Demo Videosunu İzle',
            'start_trial'  => 'Ücretsiz Deneme Başlat',
        ],
        'bullets' => [
            '7 gün ücretsiz deneme',
            'Kredi kartı gerekmez',
            'Güvenli ödeme',
            '7/24 canlı destek',
        ],
    ],

    'aria' => [
        'billing_period' => 'Faturalandırma dönemi',
    ],

    'plans' => [
        [
            'code' => 'starter',
            'name' => 'Başlangıç',
            'priceMonth' => 49,
            'priceYear' => 490,
            'flows' => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge' => 'Başlangıç',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '1 Aktif Kampanya',
                '50k ziyaret/ay',
                'Spy servis filtreleme',
                'VPN/Proxy filtreleme',
                'Gerçek zamanlı tıklamalar',
                'PHP/JS entegrasyonu',
                'Premium GeoDB',
                'IPv4/IPv6 desteği',
                'Tüm trafik kaynakları',
                'Canlı destek',
            ],
        ],
        [
            'code' => 'basic',
            'name' => 'Popüler',
            'priceMonth' => 159,
            'priceYear' => 1590,
            'flows' => 3,
            'headerClass' => 'active-2 top_view',
            'badge' => 'Popüler',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '4 Aktif Kampanya',
                '300k ziyaret/ay',
                'İnceleme zekası',
                'Bot filtreleme (ML)',
                'Spy servis filtreleme',
                'VPN/Proxy filtreleme',
                'Gerçek zamanlı tıklamalar',
                'PHP/JS entegrasyonu',
                'Premium GeoDB',
                'IPv4/IPv6 desteği',
                'Tüm trafik kaynakları',
                'Canlı destek',
            ],
        ],
        [
            'code' => 'premium',
            'name' => 'Premium',
            'priceMonth' => 299,
            'priceYear' => 2990,
            'flows' => 10,
            'headerClass' => 'bg-gradient-to-r from-fuchsia-500 to-violet-500',
            'badge' => 'Premium',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '10 Aktif Kampanya',
                '1M ziyaret/ay',
                'Spy servis filtreleme',
                'VPN/Proxy filtreleme',
                'Gerçek zamanlı tıklamalar',
                'PHP/JS entegrasyonu',
                'Premium GeoDB',
                'IPv4/IPv6 desteği',
                'Tüm trafik kaynakları',
                'Canlı destek',
            ],
        ],
    ],

    'bullets' => [
        '5 dakikada JS/PHP kurulumu',
        'GEO/cihaz/referans yönlendirme',
        'IP itibarı ve parmak izi',
        'Dışa aktarılabilir loglar & Webhooks',
    ],

];
