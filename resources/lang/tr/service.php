<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Hizmetler — :company | Trafik Gizleme & İleri Düzey Filtreleme',
        'description' => ':company hizmetlerini keşfedin: Yapay zekâ destekli cloaking, bot/VPN filtreleme, kurala dayalı yönlendirme ve gerçek zamanlı analizlerle kampanyalarınızı Facebook, Google, TikTok ve daha fazlasında koruyun.',
        'keywords'    => 'cloaking, trafik filtreleme, bot koruması, VPN proxy filtreleme, affiliate cloaking, kampanya koruması, kural tabanlı yönlendirme, analitik, :company',
        'og_title'       => 'Hizmetler — :company',
        'og_description' => 'YZ destekli cloaking, bot & VPN/proxy filtreleme, kural tabanlı yönlendirme ve canlı panellerle güvenli ölçekleme.',
        'twitter_title'  => 'Hizmetler — :company',
        'twitter_desc'   => 'Başlıca reklam platformlarında cloaking, filtreleme ve analitikle kampanyalarınızı koruyun.',
        'og_locale'      => 'tr_TR',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Ana Sayfa',
        'services' => 'Hizmetler',
    ],
    'hero' => [
        'title_html' => '<span>Hizmetlerimiz</span>',
        'kicker'     => 'Gelişmiş cloaking, bot/VPN filtreleme ve trafik koruma paketi',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Trafik gizleme simgesi',
            'title' => 'Trafik Gizleme',
            'desc'  => 'Botlardan, inceleyicilerden ve casus araçlardan para kazandıran sayfaları saklayın; gerçek kullanıcılar en çok dönüştüren teklifinizi görsün.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Politika uyumlu kurallar'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Bot & VPN filtreleme simgesi',
            'title' => 'Bot & VPN/Proxy Filtreleme',
            'desc'  => 'Cihaz, ağ ve itibar kontrolleriyle emülatörleri, tıklama çiftliklerini ve riskli IP’leri anlık olarak engelleyin.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Parmak izi + IP zekâsı'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Kural tabanlı yönlendirme simgesi',
            'title' => 'Kural Tabanlı Yönlendirme',
            'desc'  => 'GEO, cihaz, yönlendiren, dil ve IP itibarıyla yönlendirin; KPI’ları koruyup ROI’yi artırın.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/cihaz/dil'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Gerçek zamanlı analiz simgesi',
            'title' => 'Gerçek Zamanlı Analitik',
            'desc'  => 'Tıklamaları, bayrakları ve dönüşüm etkisini anında görün. Daha hızlı optimizasyon için logları dışa aktarın.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Canlı paneller',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Uyumluluk koruması simgesi',
            'title' => 'Compliance Guard',
            'desc'  => 'Facebook, Google, TikTok ve diğerlerinde yasak ve incelemeleri azaltmak için politika duyarlı kontroller.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Daha güvenli ölçek',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Kolay entegrasyon simgesi',
            'title' => 'Kolay Entegrasyon',
            'desc'  => 'JS veya PHP snippet’ini ekleyin, dakikalar içinde yayına çıkın—sunucu ya da DNS değişikliği yok.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5 dakikada kurulum',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Sahtekârlık önleme simgesi',
            'title' => 'Dolandırıcılık Önleme',
            'desc'  => 'Uyarlanabilir engelleme ve izin listeleriyle tıklama çiftlikleri/otomasyondan kaynaklı israfı azaltın.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Daha az fraud',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Ekip ve ajans özellikleri simgesi',
            'title' => 'Ekipler & Ajanslar',
            'desc'  => 'Birden çok kampanya ve müşteride temiz işbirliği için çalışma alanları, roller ve denetim günlükleri.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Çoklu çalışma alanı',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Profesyonel hizmetler simgesi',
            'title' => 'Pro Hizmetler & Kurulum',
            'desc'  => 'White-glove onboarding, kural tasarımı ve 7/24 uzman ekip desteği.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Uzman yardım',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Neler kazanırsınız',
        'title_html'  => '<span>:company</span> ile daha akıllı ölçekleyin',
        'text'        => 'YZ destekli filtrelerimiz, politika uyumlu kurallar ve canlı analitik; inceleyicileri ve botları dışarıda tutar—gerçek kullanıcılar dönüşüm sağlayan hunilere ulaşır.',
        'bullets'     => [
            '5 dakikalık JS/PHP kurulumu',
            'GEO/cihaz/yönlendiren yönlendirme',
            'IP itibarı & parmak izi',
            'Dışa aktarılabilir loglar & webhooks',
        ],
        'cta'         => 'Hemen Başla',
        'faq' => [
            [
                'q' => 'Hangi reklam platformları destekleniyor?',
                'a' => ':company, Facebook, Google, TikTok, YouTube, Snapchat, native ads ve 100+ trafik kaynağıyla hazır çalışır.',
            ],
            [
                'q' => 'Geliştirici becerisi gerekir mi?',
                'a' => 'Hayır. Bir snippet yapıştırın ve yayına çıkın. İleri ekipler webhooks ve API ile genişletebilir.',
            ],
            [
                'q' => 'Bu hesap riskini azaltır mı?',
                'a' => 'Hedef daha güvenli ölçekleme: riskli trafiği reklamlara gelmeden önce filtreleyin, politika kuralları uygulayın ve her şeyi gerçek zamanlı izleyin.',
            ],
        ],
    ],
];
