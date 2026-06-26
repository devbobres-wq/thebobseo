<?php
return [
    'meta' => [
        'title_suffix' => '高级隐藏与流量过滤，助力安全扩展',
        'description' => '使用 :company 的AI驱动隐藏技术、机器人与VPN/代理过滤，以及实时分析，保护您的Facebook、Google、TikTok等广告活动。',
        'keywords' => '隐藏, 广告隐藏, 流量过滤, 机器人过滤, VPN代理过滤, 联盟隐藏, 活动保护, :company',
        'og_locale' => 'zh_CN',
        'og_title_suffix' => '高级隐藏与流量过滤',
        'og_description' => '阻止审核员、机器人和监测工具。通过合规隐藏和实时分析，将真实用户引导至转化页面。',
        'twitter_description' => 'AI驱动的隐藏、VPN/代理与机器人过滤，以及实时分析，保障您的广告安全。',
    ],

    'a11y' => [
        'back_to_top' => '返回顶部',
        'close_menu' => '关闭菜单',
        'homepage' => '首页',
        'main_nav' => '主导航',
        'sign_in_to' => '登录 :company',
        'request_demo_from' => '向 :company 请求演示',
        'toggle_nav' => '切换导航菜单',
    ],

    'nav' => [
        'home' => '首页',
        'solutions' => '解决方案',
        'pricing' => '价格',
        'contact' => '联系我们',
        'about' => '关于我们',
    ],

    'cta' => [
        'sign_in' => '登录',
        'request_demo' => '请求演示',
        'watch_demo' => '🎥 观看演示视频',
        'watch_demo_aria' => '观看产品演示视频',
        'get_started' => '🚀 开始使用',
        'get_started_today' => '今天开始',
        'get_started_protect' => '开始使用 — 保护您的广告活动',
    ],

    'offcanvas' => [
        'description' => ':company 帮助您阻止机器人、广告审核员、VPN/代理流量和监测工具，让真实用户看到能转化的优惠。快速设置、实时过滤和企业级分析，保护Facebook、Google、TikTok等平台的ROI。24/7支持：:email · :phone。',
    ],

    'hero' => [
        'badge_html' => '流量过滤与广告 <span class="keyword">隐藏</span>',
        'badge' => '流量过滤与广告隐藏',
        'title_html' => '更聪明地扩展，<span class="keyword">保护</span>每个活动',
        'description' => '在机器人、审核员和无效点击进入您的优惠前将其拦截。:company 将真实用户引导至高转化页面，确保ROI最大化并保障广告活动安全。',
        'alt_shield' => '盾牌插图',
        'alt_protection' => '保护插图',
        'alt_performance' => '性能插图',
        'alt_security' => '安全插图',
        'alt_marketing' => '营销增长插图',
    ],

    'marquee' => [
        'row1' => [
            'AI驱动的隐藏',
            '仅限真实流量',
            '高级反机器人',
            '基于风险的路由',
            '合规控制',
        ],
        'row2' => [
            '设备与地理过滤',
            'IP信誉检查',
            '实时分析',
            '减少欺诈',
            '快速可靠的路由',
        ],
    ],

    'service' => [
        'alt_decor' => '服务部分装饰',
        'badge' => '为什么选择 :company',
        'title' => '高级 <span class="keyword">保护</span> 功能',
        'title_html' => '高级 <span class="keyword">保护</span> 功能',
        'items' => [
            [
                'icon' => asset('assets/client/img/service/icon-1.avif') ,
                'alt'  => '流量隐藏图标',
                'title'=> '流量隐藏',
                'title_html'=> '流量 <span class="keyword">隐藏</span>',
                'desc' => '隐藏money页面不被机器人和审核员发现，让真实用户看到能转化的漏斗。',
                'url'  => '/solutions/traffic-cloaking',
            ],
            [
                'icon' => asset('assets/client/img/service/icon-2.avif') ,
                'alt'  => '轻松集成图标',
                'title'=> '轻松集成',
                'title_html'=> '轻松 <span class="keyword">集成</span>',
                'desc' => '无需编码。添加JS或PHP代码片段即可立即上线。',
                'url'  => '/solutions/easy-integration',
            ],
            [
                'icon' => asset('assets/client/img/service/icon-3.avif') ,
                'alt'  => '规则路由图标',
                'title'=> '规则路由',
                'title_html'=> '规则 <span class="keyword">路由</span>',
                'desc' => '按地理位置、设备、来源、语言或IP信誉进行路由，保护KPI并最大化ROI。',
                'url'  => '/solutions/rule-based-routing',
            ],
            [
                'icon' => asset('assets/client/img/service/icon-4.avif') ,
                'alt'  => '实时分析图标',
                'title'=> '实时分析',
                'title_html'=> '实时 <span class="keyword">分析</span>',
                'desc' => '实时查看点击、标记和转化影响，并可导出日志以更快优化。',
                'url'  => '/solutions/real-time-analytics',
            ],
            [
                'icon' => asset('assets/client/img/service/icon-5.avif') ,
                'alt'  => '合规守护图标',
                'title'=> '合规守护',
                'title_html'=> '合规 <span class="keyword">守护</span>',
                'desc' => '为Facebook、Google、TikTok等平台提供合规控制，减少封禁和审核。',
                'url'  => '/solutions/compliance-guard',
            ],
            [
                'icon' => asset('assets/client/img/service/icon-6.avif') ,
                'alt'  => '防欺诈图标',
                'title'=> '防欺诈',
                'title_html'=> '防 <span class="keyword">欺诈</span>',
                'desc' => '阻止点击农场、模拟器和VPN/代理滥用，通过自动阻止和智能白名单进行防护。',
                'url'  => '/solutions/fraud-prevention',
            ],
        ],
    ],

    'about' => [
        'trusted_by' => '全球1000+广告主的信赖之选',
        'trusted_by_html' => '全球 <span class="keyword">1000+</span> 广告主的信赖之选',
        'image_alt'  => '关于 :company',
        'badge'      => '关于 :company',
        'title'      => '兼容所有主要广告平台',
        'title_html' => '兼容所有主要 <span class="keyword">广告平台</span>',
        'p1'         => ':company 可无缝集成Facebook Ads、Google Ads、TikTok、YouTube等，保护您在各渠道的营销漏斗。',
        'p2'         => '获得1000+广告主信赖。兼容100+流量来源。',
        'kpi1'       => "平台 \n 兼容性",
        'kpi2'       => "广告活动 \n 保护",
    ],

    'pricing' => [
        'badge' => '价格',
        'title' => '更安全、更快速地扩展 <span class="keyword">与 :company</span>',
        'subtitle' => '获得高级隐藏、机器人过滤和实时分析，保护广告安全并在主要平台实现ROI最大化。',
        'aria_billing' => '计费周期',
        'monthly' => '月付',
        'yearly'  => '年付',
    ],

    'app' => [
        'badge' => '实时控制',
        'title_html' => '一个仪表盘<br>满足所有 <span class="keyword">隐藏</span> 需求',
        'text' => '在一个地方管理广告活动、规则和流量过滤。跟踪访客，阻止机器人，并通过实时洞察保护营销漏斗。',
        'kpi1' => '减少广告浪费',
        'kpi2' => '更多广告活动获批',
    ],

    'faq' => [
        'badge' => '常见问题',
        'title_html' => '<span class="keyword">常见</span>问题解答',
        'subtitle' => '关于我们的隐藏技术、集成和合规的一切。',
        'items' => [
            [
                'q' => '什么是隐藏，为什么广告主使用它？',
                'a' => '隐藏确保广告审核员、机器人和无效流量看到安全页面，而您的目标受众看到真实优惠。这有助于保护广告账户，提高合规性并最大化ROI。',
            ],
            [
                'q' => '你们的平台兼容所有广告网络吗？',
                'a' => '是的。我们的隐藏解决方案可直接兼容Facebook、Google、TikTok、YouTube、Snapchat、原生广告以及100+流量来源。',
            ],
            [
                'q' => '需要技术技能才能设置吗？',
                'a' => '完全不需要。通过一个简单的JS或PHP代码片段即可在5分钟内集成，无需服务器或DNS更改。适合初学者和高级媒体买家。',
            ],
            [
                'q' => '使用隐藏会导致账户被封禁吗？',
                'a' => '不会。我们的系统持续更新检测规则，并使用先进的指纹识别避免封禁。实际上，它通过在风险流量到达广告之前进行过滤来保护账户。',
            ],
            [
                'q' => '是否提供免费试用或演示？',
                'a' => '是的。我们提供免费试用，您可以在升级前在广告活动中测试我们的隐藏系统。预订演示即可现场体验。',
            ],
        ],
    ],

    'testimonials' => [
        'badge' => '客户评价',
        'title_html' => '增长团队<br>如何评价我们的 <span class="keyword">隐藏</span>',
        'subtitle_html' => '受到全球效果营销人员信赖，提供安全的链接投放、精准过滤和可靠扩展。',
    ],

    'contact' => [
        'badge' => '联系我们',
        'title' => '今天就保障您的广告活动',
        'title_html' => '今天就 <span class="keyword">保障</span> 您的广告活动',
        'subtitle' => '对隐藏、机器人过滤或实时流量保护有疑问吗？我们的专家团队全天候在线，帮助媒体买家和代理商在Facebook、Google、TikTok等平台运行更安全、更盈利的广告活动。',
        'form_title' => '联系我们',
        'full_name' => '姓名',
        'email' => '邮箱',
        'phone' => '电话号码',
        'select_subject_aria' => '选择主题',
        'subject' => '主题',
        'subject_support' => '技术支持',
        'subject_integration' => '集成帮助',
        'subject_billing' => '账单与价格',
        'subject_sales' => '销售咨询',
        'message_placeholder' => '我们能如何帮助您？',
        'privacy_ack' => '我同意隐私政策，并理解我的数据将用于回复我的请求。',
        'submit' => '提交请求',
        'info_title' => '联系信息',
    ],
];
