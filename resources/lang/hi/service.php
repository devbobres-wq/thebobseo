<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'सेवाएँ — :company | ट्रैफ़िक क्लोकिंग और उन्नत फ़िल्टरिंग',
        'description' => ':company की सेवाएँ देखें: एआई-संचालित क्लोकिंग, बॉट/वीपीएन फ़िल्टरिंग, नियम-आधारित रूटिंग और रीयल-टाइम एनालिटिक्स—Facebook, Google, TikTok आदि पर कैंपेन सुरक्षित रखने के लिए।',
        'keywords'    => 'ad cloaking, traffic filtering, bot protection, VPN proxy filtering, affiliate cloaking, campaign protection, rule-based routing, analytics, :company',
        'og_title'       => 'सेवाएँ — :company',
        'og_description' => 'एआई-पावर्ड क्लोकिंग, बॉट व वीपीएन/प्रॉक्सी फ़िल्टरिंग, नियम-आधारित रूटिंग और लाइव एनालिटिक्स—सुरक्षित स्केलिंग के लिए।',
        'twitter_title'  => 'सेवाएँ — :company',
        'twitter_desc'   => 'प्रमुख ऐड प्लेटफॉर्म्स पर क्लोकिंग, फ़िल्टरिंग और एनालिटिक्स से कैंपेन सुरक्षित रखें।',
        'og_locale'      => 'hi_IN',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'होम',
        'services' => 'सेवाएँ',
    ],
    'hero' => [
        'title_html' => 'हमारी <span>सेवाएँ</span>',
        'kicker'     => 'एडवांस्ड क्लोकिंग, बॉट/वीपीएन फ़िल्टरिंग और ट्रैफ़िक सुरक्षा',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'ट्रैफ़िक क्लोकिंग आइकन',
            'title' => 'ट्रैफ़िक क्लोकिंग',
            'desc'  => 'बॉट्स, रिव्यूअर्स और स्पाय टूल्स से मनी पेज छिपाएँ—सच्चे यूज़र्स को आपकी सबसे बेहतर कनवर्टिंग ऑफ़र दिखाएँ।',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'पॉलिसी-अवेयर नियम'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'बॉट और वीपीएन फ़िल्टरिंग आइकन',
            'title' => 'बॉट एवं वीपीएन/प्रॉक्सी फ़िल्टरिंग',
            'desc'  => 'डिवाइस/नेटवर्क/प्रतिष्ठा जाँच के साथ एमुलेटर, क्लिक फ़ार्म और जोखिमयुक्त IPs को रीयल-टाइम में ब्लॉक करें।',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'फिंगरप्रिंटिंग + IP इंटेल'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'नियम-आधारित रूटिंग आइकन',
            'title' => 'नियम-आधारित रूटिंग',
            'desc'  => 'GEO, डिवाइस, रेफ़रर, भाषा और IP प्रतिष्ठा के अनुसार रूट करें—KPI बचाएँ और ROI बढ़ाएँ।',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/डिवाइस/भाषा'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'रीयल-टाइम एनालिटिक्स आइकन',
            'title' => 'रीयल-टाइम एनालिटिक्स',
            'desc'  => 'क्लिक्स, फ़्लैग्स और कन्वर्ज़न प्रभाव को उसी समय देखें। तेज़ ऑप्टिमाइज़ेशन हेतु लॉग्स निर्यात करें।',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'लाइव डैशबोर्ड',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'कम्प्लायंस गार्ड आइकन',
            'title' => 'कम्प्लायंस गार्ड',
            'desc'  => 'Facebook, Google, TikTok आदि पर बैन और रिव्यू कम करने के लिए पॉलिसी-सचेत कंट्रोल्स।',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'सुरक्षित स्केलिंग',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'आसान इंटीग्रेशन आइकन',
            'title' => 'आसान इंटीग्रेशन',
            'desc'  => 'JS या PHP स्निपेट जोड़ें और मिनटों में लाइव हो जाएँ—सर्वर या DNS बदलाव की ज़रूरत नहीं।',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5-मिनट सेटअप',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'फ़्रॉड प्रिवेंशन आइकन',
            'title' => 'फ़्रॉड प्रिवेंशन',
            'desc'  => 'एडैप्टिव ब्लॉकिंग और अलाउलिस्ट्स से क्लिक फ़ार्म/ऑटोमेशन के अपव्यय को घटाएँ।',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'कम धोखाधड़ी',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'टीम/एजेंसी फीचर्स आइकन',
            'title' => 'टीम्स एवं एजेंसियाँ',
            'desc'  => 'कई कैंपेन और क्लाइंट्स पर साफ-सुथरे सहयोग हेतु वर्कस्पेस, रोल्स और ऑडिट लॉग्स।',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'मल्टी-वर्कस्पेस',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'प्रोफेशनल सर्विसेज आइकन',
            'title' => 'प्रो सर्विसेज एवं सेटअप',
            'desc'  => 'व्हाइट-ग्लव ऑनबोर्डिंग, नियम डिज़ाइन और 24/7 विशेषज्ञ सहायता।',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'विशेषज्ञ मदद',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'क्या मिलेगा',
        'title_html'  => '<span>:company</span> के साथ स्मार्ट स्केल करें',
        'text'        => 'हमारे एआई-सहायता प्राप्त फ़िल्टर, पॉलिसी-अवेयर नियम और लाइव एनालिटिक्स—रिव्यूअर्स और बॉट्स को बाहर रखते हैं ताकि असली यूज़र्स कन्वर्टिंग फ़नल पर पहुँचे।',
        'bullets'     => [
            '5-मिनट JS/PHP सेटअप',
            'GEO/डिवाइस/रेफ़रर रूटिंग',
            'IP प्रतिष्ठा व फिंगरप्रिंटिंग',
            'एक्सपोर्टेबल लॉग्स व वेबहुक्स',
        ],
        'cta'         => 'शुरू करें',
        'faq' => [
            [
                'q' => 'कौन-सी ऐड प्लेटफ़ॉर्म्स सपोर्टेड हैं?',
                'a' => ':company, Facebook, Google, TikTok, YouTube, Snapchat, नैटिव ऐड्स और 100+ ट्रैफ़िक स्रोतों पर तुरंत काम करता है।',
            ],
            [
                'q' => 'क्या डेवलपर स्किल चाहिए?',
                'a' => 'नहीं। स्निपेट पेस्ट करें और लाइव हो जाएँ। एडवांस्ड टीमें वेबहुक्स/एपीआई से विस्तार कर सकती हैं।',
            ],
            [
                'q' => 'क्या इससे अकाउंट रिस्क कम होगा?',
                'a' => 'लक्ष्य सुरक्षित स्केलिंग है: जोखिमयुक्त ट्रैफ़िक को पहले ही फ़िल्टर करें, पॉलिसी-अवेयर नियम लागू करें और सबकुछ रीयल-टाइम में मॉनिटर करें।',
            ],
        ],
    ],
];
