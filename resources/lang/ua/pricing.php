<?php

return [

    'meta' => [
        'title'        => 'Ціни :company | Cloaking реклами та захист трафіку',
        'description'  => 'Тарифні плани :company – передове cloaking, фільтрація ботів і захист трафіку для Facebook Ads, Google Ads, TikTok та інших. Почніть безкоштовний тест вже сьогодні.',
        'keywords'     => 'ціни cloaking реклами, плани фільтрації трафіку, SaaS cloaker, захист рекламних кампаній, програмне забезпечення для фільтрації ботів, cloaking Facebook Ads, cloaking Google Ads, cloaking TikTok',
        'og_title'     => 'Ціни — :company',
        'og_description'=> 'AI-орієнтований cloaking, фільтрація ботів та VPN/проксі, маршрутизація за правилами та аналітика в реальному часі для безпечного масштабування.',
        'twitter_title'=> 'Ціни — :company',
        'twitter_description' => 'Захистіть кампанії за допомогою cloaking, фільтрації та аналітики.',
        'og_locale'    => 'uk_UA',
    ],

    'breadcrumb' => [
        'title_html'   => 'Просте та прозоре <span>ціноутворення</span>',
        'kicker'       => 'AI-орієнтований cloaking, фільтрація ботів та VPN/Proxy, аналітика в реальному часі. Почніть безкоштовно — кредитна картка не потрібна.',
        'save_pill'    => 'Заощаджуйте 17% щороку',
        'home'         => 'Головна',
        'current'      => 'Ціни',
    ],

    'section' => [
        'badge'        => 'Наші тарифи',
        'title_html'   => 'Обирайте найкращий план для <span>:company</span>',
        'subtitle'     => ':company захищає ваші оголошення з cloaking, фільтрацією трафіку та аналітикою в реальному часі.',

        'tabs' => [
            'monthly'     => 'Щомісяця',
            'yearly'      => 'Щорічно',
            'yearly_save' => 'Заощаджуйте 17%',
        ],

        'card' => [
            'cta'         => 'Розпочати безкоштовний тест',
            'badge_starter'  => 'Старт',
            'badge_popular'  => 'Популярний',
            'badge_premium'  => 'Преміум',
        ],
    ],

    'cta' => [
        'badge'       => 'Готові почати?',
        'title'       => 'Захистіть свої оголошення сьогодні',
        'subtitle'    => 'Почніть безкоштовно. Жодних ризиків. Можна скасувати будь-коли.',
        'buttons' => [
            'watch_demo'   => 'Переглянути демо-відео',
            'start_trial'  => 'Розпочати безкоштовний тест',
        ],
        'bullets' => [
            '7-денний безкоштовний тест',
            'Кредитна картка не потрібна',
            'Безпечна оплата',
            'Підтримка 24/7',
        ],
    ],

    'aria' => [
        'billing_period' => 'Платіжний період',
    ],

    'plans' => [
        [
            'code' => 'starter',
            'name' => 'Старт',
            'priceMonth' => 49,
            'priceYear' => 490,
            'flows' => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge' => 'Старт',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '1 активна кампанія',
                '50k відвідувань/місяць',
                'Фільтрація spy-сервісів',
                'Фільтрація VPN/Proxy',
                'Кліки в реальному часі',
                'Інтеграція PHP/JS',
                'Premium GeoDB',
                'Підтримка IPv4/IPv6',
                'Усі джерела трафіку',
                'Жива підтримка',
            ],
        ],
        [
            'code' => 'basic',
            'name' => 'Популярний',
            'priceMonth' => 159,
            'priceYear' => 1590,
            'flows' => 3,
            'headerClass' => 'active-2 top_view',
            'badge' => 'Популярний',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '4 активні кампанії',
                '300k відвідувань/місяць',
                'Аналітика рецензентів',
                'Фільтрація ботів (ML)',
                'Фільтрація spy-сервісів',
                'Фільтрація VPN/Proxy',
                'Кліки в реальному часі',
                'Інтеграція PHP/JS',
                'Premium GeoDB',
                'Підтримка IPv4/IPv6',
                'Усі джерела трафіку',
                'Жива підтримка',
            ],
        ],
        [
            'code' => 'premium',
            'name' => 'Преміум',
            'priceMonth' => 299,
            'priceYear' => 2990,
            'flows' => 10,
            'headerClass' => 'bg-gradient-to-r from-fuchsia-500 to-violet-500',
            'badge' => 'Преміум',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '10 активних кампаній',
                '1M відвідувань/місяць',
                'Фільтрація spy-сервісів',
                'Фільтрація VPN/Proxy',
                'Кліки в реальному часі',
                'Інтеграція PHP/JS',
                'Premium GeoDB',
                'Підтримка IPv4/IPv6',
                'Усі джерела трафіку',
                'Жива підтримка',
            ],
        ],
    ],

    'bullets' => [
        'Налаштування JS/PHP за 5 хвилин',
        'Маршрутизація GEO/пристрій/реферер',
        'Репутація IP та відбитки',
        'Експортовані логи та Webhooks',
    ],

];
