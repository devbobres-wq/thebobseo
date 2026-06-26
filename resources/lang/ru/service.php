<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => 'Услуги — :company | Сокрытие трафика и продвинутая фильтрация',
        'description' => 'Ознакомьтесь с услугами :company: cloaking на базе ИИ, фильтрация ботов/VPN, маршрутизация по правилам и аналитика в реальном времени для защиты кампаний в Facebook, Google, TikTok и др.',
        'keywords'    => 'cloaking, фильтрация трафика, защита от ботов, VPN proxy фильтрация, affiliate cloaking, защита кампаний, маршрутизация по правилам, аналитика, :company',
        'og_title'       => 'Услуги — :company',
        'og_description' => 'Cloaking на ИИ, фильтрация ботов и VPN/proxy, маршрутизация по правилам и живые дашборды для безопасного масштабирования.',
        'twitter_title'  => 'Услуги — :company',
        'twitter_desc'   => 'Защищайте кампании с помощью cloaking, фильтрации и аналитики на ведущих платформах.',
        'og_locale'      => 'ru_RU',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => 'Главная',
        'services' => 'Услуги',
    ],
    'hero' => [
        'title_html' => 'Наши <span>услуги</span>',
        'kicker'     => 'Расширенный cloaking, фильтрация ботов/VPN и защита трафика',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Иконка сокрытия трафика',
            'title' => 'Сокрытие трафика',
            'desc'  => 'Скрывайте money-страницы от ботов, модераторов и шпионских инструментов, показывая реальным пользователям лучшие офферы.',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => 'Правила с учётом политики'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Иконка фильтрации ботов и VPN',
            'title' => 'Фильтрация ботов и VPN/Proxy',
            'desc'  => 'Блокируйте эмуляторы, клик-фермы и рискованные IP в реальном времени с проверками устройства, сети и репутации.',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => 'Fingerprinting + IP-интел'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Иконка маршрутизации по правилам',
            'title' => 'Маршрутизация по правилам',
            'desc'  => 'Маршрутизация по GEO, устройству, рефереру, языку и репутации IP для защиты KPI и роста ROI.',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => 'GEO/устройство/язык'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => 'Иконка аналитики в реальном времени',
            'title' => 'Аналитика в реальном времени',
            'desc'  => 'Смотрите клики, флаги и влияние на конверсии по мере их возникновения. Экспорт логов для быстрой оптимизации.',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => 'Живые дашборды',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => 'Иконка Compliance Guard',
            'title' => 'Compliance Guard',
            'desc'  => 'Контроли, учитывающие правила платформ, чтобы снизить баны и проверки на Facebook, Google, TikTok и др.',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => 'Безопасный масштаб',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => 'Иконка простой интеграции',
            'title' => 'Простая интеграция',
            'desc'  => 'Вставьте JS или PHP-сниппет и выходите в прод за минуты — без изменений сервера или DNS.',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5 минут на запуск',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Иконка предотвращения мошенничества',
            'title' => 'Предотвращение мошенничества',
            'desc'  => 'Снижайте потери от клик-ферм и автоматизации с помощью адаптивной блокировки и списков разрешений.',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => 'Меньше фрода',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => 'Иконка для команд и агентств',
            'title' => 'Команды и агентства',
            'desc'  => 'Рабочие пространства, роли и журналы аудита для чистого взаимодействия между множеством кампаний и клиентов.',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => 'Мульти-workspace',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => 'Иконка профессиональных услуг',
            'title' => 'Pro-услуги и настройка',
            'desc'  => 'Onboarding “white-glove”, дизайн правил и поддержка от нашей команды специалистов 24/7.',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => 'Помощь экспертов',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => 'Что вы получаете',
        'title_html'  => 'Масштабируйтесь умнее с <span>:company</span>',
        'text'        => 'Наши AI-фильтры, правила с учётом политики и live-аналитика держат модераторов и ботов снаружи — реальные пользователи попадают в конвертирующие воронки.',
        'bullets'     => [
            'JS/PHP-настройка за 5 минут',
            'Маршрутизация по GEO/устройству/рефереру',
            'Репутация IP и фингерпринтинг',
            'Экспорт логов и webhooks',
        ],
        'cta'         => 'Начать',
        'faq' => [
            [
                'q' => 'Какие рекламные платформы поддерживаются?',
                'a' => ':company работает “из коробки” с Facebook, Google, TikTok, YouTube, Snapchat, нативной рекламой и 100+ источниками трафика.',
            ],
            [
                'q' => 'Нужны ли навыки разработчика?',
                'a' => 'Нет. Вставьте сниппет — и вы онлайн. Продвинутые команды могут расширяться через webhooks и API.',
            ],
            [
                'q' => 'Снизит ли это риск блокировки аккаунта?',
                'a' => 'Цель — безопасное масштабирование: фильтруйте рискованный трафик до показа рекламы, применяйте правила соответствия и мониторьте всё в реальном времени.',
            ],
        ],
    ],
];
