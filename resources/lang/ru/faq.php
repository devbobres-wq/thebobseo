<?php

return [
    'meta' => [
        'title'               => 'SSS — :company | Reklam Cloaking & Trafik Koruması',
        'description'         => ':company hakkında yanıtlar: cloaking, bot/VPN filtreleme, yönlendirme kuralları, entegrasyonlar, faturalama, kripto ödemeler, aktivasyon süreleri ve daha fazlası.',
        'keywords'            => 'cloaking sss, cloaker yardım, bot filtreleme, vpn/proxy tespiti, kurala dayalı yönlendirme, trafik koruması, :company_lc destek',
        'og_locale'           => 'tr_TR',
        'og_title'            => 'SSS — :company',
        'og_description'      => 'Cloaking, filtreleme, entegrasyonlar, faturalama ve kurulum hakkında bilmeniz gereken her şey.',
        'twitter_title'       => 'SSS — :company',
        'twitter_description' => ':company ile cloaking & trafik filtreleme üzerine hızlı yanıtlar.',
    ],

    'breadcrumb' => [
        'title_html' => 'Cloaking <span>SSS</span>',
        'kicker'     => 'Cloaking, filtreleme & kurulum hakkında her şey',
        'home'       => 'Ana Sayfa',
        'current'    => 'SSS',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Sıkça</span> Sorulan Sorular',
        'subtitle'   => ':company hakkında hızlı yanıtlar — reklam cloaking, bot/VPN filtreleme, yönlendirme kuralları, entegrasyonlar, faturalama, ücretsiz deneme ve daha fazlası.',
    ],

    'items' => [
        [
            'q' => ':company nedir ve cloaking nasıl çalışır?',
            'a' => ':company, politikaları gözeten yönlendirme ve trafik filtreleme platformudur. IP/ASN, VPN/proxy kullanımı, coğrafya, cihaz/OS, dil, user-agent ve davranış gibi sinyalleri değerlendirerek ziyaretçileri segmente eder ve doğru deneyime yönlendirir—dolandırıcılığı azaltır ve ROAS’ı korur.',
        ],
        [
            'q' => 'Cloaking, reklam platformu politikalarıyla uyumlu mu?',
            'a' => 'Araçlarımız geçersiz trafiği filtrelemeye ve ziyaretçileri yönlendirmeye yardımcı olur. Meta, Google, TikTok politikaları ve yerel yasalara uyum sizin sorumluluğunuzdadır. :company, inceleyicileri yanıltmak veya kuralları ihlal etmek için kullanılmamalıdır.',
        ],
        [
            'q' => 'Hangi platformlar ve trafik kaynakları destekleniyor?',
            'a' => 'Kaynak-agnostik: Facebook/Instagram, Google Ads, TikTok, YouTube, native ağlar, programatik/DSP’ler, afiliye ve direkt satın almalar. Web trafiği ise :company ile filtrelenip yönlendirilebilir.',
        ],
        [
            'q' => ':company’yi nasıl entegre ederim?',
            'a' => 'Hafif JS/PHP snippet’i ekleyin veya sunucudan sunucuya yönlendirmeler ve REST API’mizi kullanın. WordPress snippet’leri ve örnek middleware sağlıyoruz. Kurulumda ekibimiz destek olur.',
        ],
        [
            'q' => 'Hangi sinyalleri filtreliyorsunuz?',
            'a' => 'IP itibarı & ASN/ISP, VPN/proxy/TOR kullanımı, cihaz/OS, tarayıcı/user-agent, dil/yerel ayar, coğrafya & hız kontrolleri, sayfada kalma süresi ve temel davranış kalıpları. Preset’lerle kendi kurallarınızı harmanlayabilirsiniz.',
        ],
        [
            'q' => 'Filtreleme sayfalarımı yavaşlatır mı?',
            'a' => 'Kararlar önbelleğe alınır ve edge’de düşük gecikmeyle verilir. Uçtan uca tipik süre 50 ms’nin altındadır. Gerekirse daha sıkı asenkron kontrolleri açabilirsiniz.',
        ],
        [
            'q' => 'Kayıttan sonra aktivasyon ne kadar hızlı?',
            'a' => 'Anında. Workspace oluşturur oluşturmaz snippet’i yapıştırıp trafiği yönlendirebilirsiniz. Kurumsal eklentiler veya özel kurallar aynı gün açılır.',
        ],
        [
            'q' => 'Kripto para ile ödeme kabul ediyor musunuz?',
            'a' => 'Evet. Aylık ve yıllık planlarda başlıca kriptoları kabul ediyoruz. Hesabı oluşturduktan sonra ödeme adresi/fatura için destekle iletişime geçin.',
        ],
        [
            'q' => 'Ücretsiz deneme var mı? Faturalama nasıl?',
            'a' => 'Evet—filtre doğruluğu ve panoları doğrulamak için ücretsiz başlayın. Planlar aylık veya yıllık (yıllık indirimli). İstediğiniz zaman iptal edebilirsiniz.',
        ],
        [
            'q' => ':company diğer cloaker’larla nasıl karşılaştırılır?',
            'a' => ':company, politika-odaklı yönlendirme, güvenilir fingerprinting ve şeffaf analitik sunar. IP/ASN zekâsını cihaz ve davranış sinyalleriyle birleştirir, dışa aktarılabilir karar günlükleri ve hızlı destek sağlar. Birçok araç “kara kutu”dur—biz her kararın nedenini gösteririz.',
        ],
        [
            'q' => 'Kendi alan adlarımı ve landing’lerimi kullanabilir miyim?',
            'a' => 'Kesinlikle. (Alt)alan adlarınızı yönlendirin ve herhangi bir hedef URL’ye, A/B varyantına veya coğrafya/cihaz özel sayfaya trafik gönderin.',
        ],
        [
            'q' => 'Kullanıcı verisi saklıyor musunuz? DPA var mı?',
            'a' => 'Güvenlik ve analitik için asgari loglar (örn. IP, user-agent, karar sonucu) tutarız. Saklama süresi plana göre yapılandırılabilir. Talep üzerine DPA mevcuttur.',
        ],
        [
            'q' => 'Bir reklam inceleyicisi linkime gelirse ne olur?',
            'a' => 'Kurallarınız belirler. Örn. işaretli inceleyicilere uyumlu bir sayfa veya soft-404 gösterilirken, gerçek kullanıcılar ana teklifinize yönlendirilir.',
        ],
        [
            'q' => 'Logları dışa aktarabilir ve BI ile entegre edebilir miyim?',
            'a' => 'Evet. CSV, webhook veya API ile karar loglarını veri ambarınıza veya BI panolarınıza aktarabilirsiniz.',
        ],
        [
            'q' => '7/24 destek sağlıyor musunuz?',
            'a' => 'Evet. Tüm ücretli planlarda 7/24 sohbet/e-posta desteği; kurumsal ekipler için isteğe bağlı SLA’lar.',
        ],
    ],
];
