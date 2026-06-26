<?php

return [
    // ---------- SEO ----------
    'meta' => [
        'title'       => '服务 — :company | 流量伪装与高级过滤',
        'description' => '了解 :company 的服务：AI 驱动的流量伪装（Cloaking）、Bot/VPN 过滤、规则路由，以及实时分析，帮助在 Facebook、Google、TikTok 等平台上更安全地投放与扩量。',
        'keywords'    => '广告伪装, 流量过滤, 机器人防护, VPN 代理过滤, 联盟伪装, 活动保护, 基于规则的路由, 分析, :company',
        'og_title'       => '服务 — :company',
        'og_description' => 'AI 驱动的伪装、Bot & VPN/代理过滤、规则路由与实时分析，助你安全扩量。',
        'twitter_title'  => '服务 — :company',
        'twitter_desc'   => '以伪装、过滤和分析保护你的广告投入，覆盖主流平台。',
        'og_locale'      => 'zh_CN',
    ],

    // ---------- Breadcrumb / Hero ----------
    'breadcrumb' => [
        'home'     => '首页',
        'services' => '服务',
    ],
    'hero' => [
        'title_html' => '我们的 <span>服务</span>',
        'kicker'     => '高级伪装、Bot/VPN 过滤与流量防护套件',
    ],

    // ---------- Grid of services ----------
    'grid' => [
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => '流量伪装图标',
            'title' => '流量伪装（Cloaking）',
            'desc'  => '对审核工具、爬虫与窥探工具隐藏“变现页”，让真实用户直接看到最能转化的页面。',
            'url'   => '/solutions/traffic-cloaking',
            'metrics' => [
                ['i' => 'fa-solid fa-shield', 't' => '遵循平台政策的规则'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => 'Bot 与 VPN 过滤图标',
            'title' => 'Bot 与 VPN/代理过滤',
            'desc'  => '基于设备、网络与信誉检查，实时拦截模拟器、点击农场和高风险 IP。',
            'url'   => '/solutions/bot-vpn-filtering',
            'metrics' => [
                ['i' => 'fa-regular fa-eye-slash', 't' => '指纹识别 + IP 情报'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => '规则路由图标',
            'title' => '基于规则的路由',
            'desc'  => '按地域、设备、来源、语言与 IP 信誉进行分流，保护 KPI、提升 ROI。',
            'url'   => '/solutions/rule-based-routing',
            'metrics' => [
                ['i' => 'fa-solid fa-map-location-dot', 't' => '地域/设备/语言'],
            ],
            'pill' => null,
        ],
        [
            'icon' => 'assets/client/img/service/icon-4.avif',
            'icon_alt' => '实时分析图标',
            'title' => '实时分析',
            'desc'  => '即时查看点击、拦截标记与转化影响；导出日志，加速优化。',
            'url'   => '/solutions/real-time-analytics',
            'metrics' => [],
            'pill' => '实时看板',
        ],
        [
            'icon' => 'assets/client/img/service/icon-5.avif',
            'icon_alt' => '合规防护图标',
            'title' => '合规防护',
            'desc'  => '面向 Facebook、Google、TikTok 等平台设计的合规控制，降低封禁与审核频次。',
            'url'   => '/solutions/compliance-guard',
            'metrics' => [],
            'pill' => '更安全扩量',
        ],
        [
            'icon' => 'assets/client/img/service/icon-2.avif',
            'icon_alt' => '快速接入图标',
            'title' => '快速接入',
            'desc'  => '粘贴 JS 或 PHP 代码片段，数分钟即可上线——无需改动服务器或 DNS。',
            'url'   => '/solutions/easy-integration',
            'metrics' => [],
            'pill' => '5 分钟上线',
        ],
        [
            'icon' => 'assets/client/img/service/icon-6.avif',
            'icon_alt' => '欺诈防护图标',
            'title' => '欺诈防护',
            'desc'  => '通过自适应拦截与白名单，减少点击农场与自动化造成的浪费。',
            'url'   => '/solutions/fraud-prevention',
            'metrics' => [],
            'pill' => '降低欺诈',
        ],
        [
            'icon' => 'assets/client/img/service/icon-3.avif',
            'icon_alt' => '团队与代理图标',
            'title' => '团队与代理',
            'desc'  => '工作区、角色与审计日志，支持多活动与多客户的清晰协作。',
            'url'   => '/solutions/teams',
            'metrics' => [],
            'pill' => '多工作区',
        ],
        [
            'icon' => 'assets/client/img/service/icon-1.avif',
            'icon_alt' => '专业服务图标',
            'title' => '专业服务与部署',
            'desc'  => '一站式上手、规则设计与故障处理；我们的专家团队 7×24 支持。',
            'url'   => '/solutions/pro-services',
            'metrics' => [],
            'pill' => '专家支持',
        ],
    ],

    // ---------- “What you get” ----------
    'what' => [
        'badge'       => '你将获得',
        'title_html'  => '与 <span>:company</span> 一起更聪明地扩量',
        'text'        => 'AI 辅助过滤、合规规则与实时分析将审核员与机器人拒之门外——让真实用户进入真正转化的漏斗。',
        'bullets'     => [
            '5 分钟 JS/PHP 接入',
            '按地域/设备/来源路由',
            'IP 信誉与指纹识别',
            '可导出的日志与 Webhooks',
        ],
        'cta'         => '开始使用',
        'faq' => [
            [
                'q' => '支持哪些广告平台？',
                'a' => ':company 可即开即用，兼容 Facebook、Google、TikTok、YouTube、Snapchat、原生广告以及 100+ 流量来源。',
            ],
            [
                'q' => '需要开发能力吗？',
                'a' => '不需要。粘贴代码片段即可上线；进阶团队可通过 Webhooks 与 API 扩展。',
            ],
            [
                'q' => '能降低账号风险吗？',
                'a' => '目标是更安全地扩量：在流量触达广告前先行过滤高风险访问，应用合规规则，并在实时看板中监控一切。',
            ],
        ],
    ],
];
