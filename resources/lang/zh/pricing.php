<?php

return [

    'meta' => [
        'title'        => ':company 定价 | 广告隐匿与流量保护',
        'description'  => ':company 定价方案 – 高级隐匿、机器人过滤和流量保护，适用于 Facebook Ads、Google Ads、TikTok 等。立即开始免费试用。',
        'keywords'     => '广告隐匿定价, 流量过滤方案, SaaS cloaker, 广告活动保护, 机器人过滤软件, Facebook Ads cloaking, Google Ads cloaking, TikTok cloaking',
        'og_title'     => '定价 — :company',
        'og_description'=> 'AI 驱动的隐匿，机器人和 VPN/代理过滤，规则路由，以及实时分析，帮助安全扩展。',
        'twitter_title'=> '定价 — :company',
        'twitter_description' => '使用隐匿、过滤和分析保护您的广告活动。',
        'og_locale'    => 'zh_CN',
    ],

    'breadcrumb' => [
        'title_html'   => '简单透明的 <span>定价</span>',
        'kicker'       => 'AI 驱动的隐匿、机器人和 VPN/代理过滤，实时分析。免费开始 — 无需信用卡。',
        'save_pill'    => '每年节省 17%',
        'home'         => '首页',
        'current'      => '定价',
    ],

    'section' => [
        'badge'        => '我们的定价',
        'title_html'   => '选择 <span>:company</span> 的最佳方案',
        'subtitle'     => '无论是小型广告还是全球推广，:company 通过隐匿、流量过滤和实时分析来保护您的广告。',

        'tabs' => [
            'monthly'     => '月度',
            'yearly'      => '年度',
            'yearly_save' => '节省 17%',
        ],

        'card' => [
            'cta'         => '开始免费试用',
            'badge_starter'  => '入门版',
            'badge_popular'  => '热门版',
            'badge_premium'  => '高级版',
        ],
    ],

    'cta' => [
        'badge'       => '准备好开始了吗？',
        'title'       => '今天就保护您的广告',
        'subtitle'    => '免费开始。零风险。随时取消。',
        'buttons' => [
            'watch_demo'   => '观看演示视频',
            'start_trial'  => '开始免费试用',
        ],
        'bullets' => [
            '7 天免费试用',
            '无需信用卡',
            '安全结账',
            '24/7 在线支持',
        ],
    ],

    'aria' => [
        'billing_period' => '计费周期',
    ],

    'plans' => [
        [
            'code' => 'starter',
            'name' => '入门版',
            'priceMonth' => 49,
            'priceYear' => 490,
            'flows' => 1,
            'headerClass' => 'bg-gradient-to-r from-sky-500 to-sky-400',
            'badge' => '入门版',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '1 个活跃广告系列',
                '每月 50k 访问量',
                '间谍服务过滤',
                'VPN/代理过滤',
                '实时点击',
                'PHP/JS 集成',
                '高级 GeoDB',
                '支持 IPv4/IPv6',
                '所有流量来源',
                '在线支持',
            ],
        ],
        [
            'code' => 'basic',
            'name' => '热门版',
            'priceMonth' => 159,
            'priceYear' => 1590,
            'flows' => 3,
            'headerClass' => 'active-2 top_view',
            'badge' => '热门版',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '4 个活跃广告系列',
                '每月 300k 访问量',
                '审核智能分析',
                '机器人过滤 (ML)',
                '间谍服务过滤',
                'VPN/代理过滤',
                '实时点击',
                'PHP/JS 集成',
                '高级 GeoDB',
                '支持 IPv4/IPv6',
                '所有流量来源',
                '在线支持',
            ],
        ],
        [
            'code' => 'premium',
            'name' => '高级版',
            'priceMonth' => 299,
            'priceYear' => 2990,
            'flows' => 10,
            'headerClass' => 'bg-gradient-to-r from-fuchsia-500 to-violet-500',
            'badge' => '高级版',
            'badgeClass' => 'bg-white/20 text-white',
            'features' => [
                '10 个活跃广告系列',
                '每月 100 万访问量',
                '间谍服务过滤',
                'VPN/代理过滤',
                '实时点击',
                'PHP/JS 集成',
                '高级 GeoDB',
                '支持 IPv4/IPv6',
                '所有流量来源',
                '在线支持',
            ],
        ],
    ],

    'bullets' => [
        '5 分钟 JS/PHP 设置',
        'GEO/设备/来源 路由',
        'IP 声誉与指纹识别',
        '可导出的日志与 Webhooks',
    ],

];
