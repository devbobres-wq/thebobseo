<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'سروسز — :company | ٹریفک کلواکنگ اور جدید فلٹرنگ',
        'description' => ':company کی سروسز دریافت کریں: AI سے مدد یافتہ کلواکنگ، بوٹ/VPN فلٹرنگ، قواعد پر مبنی راؤٹنگ، اور ریئل ٹائم اینالیٹکس — جو Facebook، Google، TikTok وغیرہ پر مہمات کو محفوظ رکھتی ہیں۔',
        'keywords'    => 'ad cloaking, traffic filtering, bot protection, VPN proxy filtering, affiliate cloaking, campaign protection, rule-based routing, analytics, :company',
        'og_title'       => 'سروسز — :company',
        'og_description' => 'AI سے تقویت یافتہ کلواکنگ، بوٹ اور VPN/پراکسی فلٹرنگ، رول بیسڈ راؤٹنگ اور لائیو اینالیٹکس تاکہ اسکیلنگ محفوظ رہے۔',
        'twitter_title'  => 'سروسز — :company',
        'twitter_desc'   => 'بڑی اشتہاری پلیٹ فارمز پر کلواکنگ، فلٹرنگ اور اینالیٹکس کے ساتھ اپنی مہمات کو محفوظ بنائیں۔',
        'og_locale'      => 'ur_PK',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'ہوم',
        'services' => 'سروسز',
    ],
    'hero' => [
        'title_html' => 'ہماری <span>سروسز</span>',
        'kicker'     => 'ایڈوانسڈ کلواکنگ، بوٹ/VPN فلٹرنگ اور ٹریفک پروٹیکشن کا مکمل حل',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'ٹریفک کلواکنگ آئیکن',
            'title' => 'ٹریفک کلواکنگ',
            'desc'  => 'بوٹس، ریویوورز اور اسپائی ٹولز سے منی پیجز چھپائیں — جبکہ حقیقی صارفین آپ کی بہترین کنورٹنگ آفر دیکھیں۔',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'پالیسی سے ہم آہنگ قواعد'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'بوٹ اور VPN فلٹرنگ آئیکن',
            'title' => 'بوٹ اور VPN/پراکسی فلٹرنگ',
            'desc'  => 'ڈیوائس، نیٹ ورک اور ریپیوٹیشن چیکس کے ساتھ ریئل ٹائم میں ایمولیٹرز، کلک فارمز اور مشکوک IPs کو بلاک کریں۔',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'فنگرپرنٹنگ + IP انٹیلیجنس'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'رول بیسڈ راؤٹنگ آئیکن',
            'title' => 'قواعد پر مبنی راؤٹنگ',
            'desc'  => 'GEO، ڈیوائس، ریفرر، زبان اور IP ریپیوٹیشن کے مطابق راؤٹ کریں — KPIs محفوظ اور ROI بہتر۔',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'جیو/ڈیوائس/زبان'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'ریئل ٹائم اینالیٹکس آئیکن',
            'title' => 'ریئل ٹائم اینالیٹکس',
            'desc'  => 'کلکس، فلیگز اور کنورژن اثر کو ہوتے ہی دیکھیں۔ تیز آپٹیمائزیشن کے لیے لاگز ایکسپورٹ کریں۔',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'لائیو ڈیش بورڈز',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'کمپلائنس گارڈ آئیکن',
            'title' => 'کمپلائنس گارڈ',
            'desc'  => 'Facebook، Google، TikTok وغیرہ پر بین اور ریویوز کم کرنے کے لیے پالیسی آگاہ کنٹرولز۔',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'زیادہ محفوظ اسکیلنگ',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'آسان انٹیگریشن آئیکن',
            'title' => 'آسان انٹیگریشن',
            'desc'  => 'JS یا PHP اسنیپٹ پیسٹ کریں اور چند منٹ میں لائیو — سرور یا DNS میں تبدیلی نہیں۔',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '۵ منٹ میں سیٹ اپ',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'فراڈ پریونشن آئیکن',
            'title' => 'فراڈ پریونشن',
            'desc'  => 'اڈاپٹو بلاکنگ اور الاؤ لسٹس کے ساتھ کلک فارمز اور آٹومیشن سے ہونے والا ضیاع کم کریں۔',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'فراڈ میں کمی',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'ٹیمز اور ایجنسیاں آئیکن',
            'title' => 'ٹیمز اور ایجنسیاں',
            'desc'  => 'ورک اسپیسز، رولز اور آڈٹ لاگز — متعدد مہمات اور کلائنٹس کے لیے صاف ستھرا تعاون۔',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'ملٹی ورک اسپیس',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'پروفیشنل سروسز آئیکن',
            'title' => 'پروفیشنل سروسز اور سیٹ اپ',
            'desc'  => 'وائٹ گلاؤ آن بورڈنگ، رول ڈیزائن اور ٹربل شوٹنگ — ہماری ماہر ٹیم 24/7۔',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'ماہرین کی مدد',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'آپ کو کیا ملتا ہے',
        'title_html'  => 'سمارٹ انداز میں بڑھیں — <span>:company</span> کے ساتھ',
        'text'        => 'ہمارے AI اسسٹڈ فلٹرز، پالیسی آگاہ قواعد اور لائیو اینالیٹکس ریویوورز اور بوٹس کو باہر رکھتے ہیں — تاکہ حقیقی صارفین آپ کے ان فنلز تک پہنچیں جو کنورٹ کرتے ہیں۔',
        'bullets'     => [
            '۵ منٹ میں JS/PHP سیٹ اپ',
            'جیو/ڈیوائس/ریفرر کے مطابق راؤٹنگ',
            'IP ریپیوٹیشن اور فنگرپرنٹنگ',
            'ایکس پورٹ ایبل لاگز اور ویب ہُکس',
        ],
        'cta'         => 'شروع کریں',
        'faq' => [
            [
                'q' => 'کون سی ایڈ پلیٹ فارمز سپورٹڈ ہیں؟',
                'a' => ':company فیسبک، گوگل، ٹک ٹاک، یوٹیوب، اسنیپ چیٹ، نیٹو ایڈز اور 100+ ٹریفک سورسز کے ساتھ فوراً کام کرتی ہے۔',
            ],
            [
                'q' => 'کیا ڈویلپر اسکلز درکار ہیں؟',
                'a' => 'نہیں۔ بس اسنیپٹ پیسٹ کریں اور لائیو ہو جائیں۔ ایڈوانسڈ ٹیمز ویب ہُکس اور API کے ذریعے ایکسٹینڈ کر سکتی ہیں۔',
            ],
            [
                'q' => 'کیا یہ اکاؤنٹ رسک کم کرے گا؟',
                'a' => 'ٹارگٹ محفوظ اسکیلنگ ہے: مشکوک وزٹس کو ایڈز تک پہنچنے سے پہلے فلٹر کریں، پالیسی آگاہ قواعد لگائیں، اور ہر چیز ریئل ٹائم میں مانیٹر کریں۔',
            ],
        ],
    ],
];
