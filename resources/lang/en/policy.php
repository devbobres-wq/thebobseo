<?php

return [
    // ======== SEO / Meta ========
    'meta' => [
        'title'               => 'Privacy Policy — :company | Ad Cloaking & Traffic Protection',
        'description'         => 'How :company collects, uses, and protects data for our cloaking, bot/VPN filtering, and analytics services. Learn about cookies, logs, lawful bases, retention, and your rights.',
        'keywords'            => 'privacy policy, data protection, GDPR, CCPA, cookies, IP logging, analytics, ad cloaking privacy, :company_lc',
        'og_locale'           => 'en_US',
        'og_title'            => 'Privacy Policy — :company',
        'og_description'      => 'Read :company’s Privacy Policy for our cloaking & traffic filtering platform.',
        'twitter_title'       => 'Privacy Policy — :company',
        'twitter_description' => ':company privacy notice for cloaking, filtering, and analytics.',
    ],

    // ======== Breadcrumb / Header ========
    'breadcrumb' => [
        'title_html' => 'Privacy <span>Policy</span>',
        'kicker'     => 'How we collect, use & protect data',
        'home'       => 'Home',
        'current'    => 'Privacy Policy',
    ],

    // ======== Document Strings ========
    'doc' => [
        'effective_prefix' => 'Effective date:',
        'intro_html' => 'This Privacy Policy describes how :company (“we”, “us”, “our”) collects and processes information in connection with our cloaking, bot/VPN filtering, rule-based routing, and analytics services (the “Service”). By using the Service, you agree to this Privacy Policy and our <a href=":terms_url">Terms &amp; Conditions</a>.',

        'sections' => [
            [
                'id'    => 'scope',
                'title' => '1) Scope',
                'body'  => 'This Policy applies to: (i) visitors to our website and marketing pages; (ii) customers and users of our dashboard, snippets (JS/PHP), server-to-server endpoints, and APIs; and (iii) end-user traffic flowing through your configured rules. You are responsible for your own privacy notices when using our Service as a processor/sub-processor.',
            ],
            [
                'id'    => 'data-we-collect',
                'title' => '2) Data We Collect',
                'list'  => [
                    '<strong>Account &amp; Billing:</strong> name, business details, email, login credentials, payment info (processed by our payment provider), and plan history.',
                    '<strong>Service Telemetry:</strong> IP address, user-agent, device/OS metadata, referrer, timestamps, requested URLs, geolocation lookups, ASN/hosting flags, VPN/proxy signals, and decision logs (e.g., allowed/blocked/redirected + rule match).',
                    '<strong>Integrations &amp; API:</strong> keys/tokens, endpoint calls, and configuration metadata for your rules, sources, and destinations.',
                    '<strong>Support &amp; Communications:</strong> emails, chat transcripts, attachments, and form submissions.',
                    '<strong>Cookies &amp; Similar Tech:</strong> strictly necessary cookies for authentication and security; optional analytics cookies for performance insights; and, if enabled, marketing attribution pixels.',
                ],
            ],
            [
                'id'    => 'how-we-use',
                'title' => '3) How We Use Information',
                'list'  => [
                    'Provide, secure, and maintain the Service (including fraud/bot detection and abuse prevention).',
                    'Operate routing/cloaking decisions you configure and surface analytics in your dashboard.',
                    'Improve performance, accuracy, and reliability of filtering and geo/IP databases.',
                    'Respond to support requests and communicate service changes.',
                    'Meet legal, regulatory, and compliance obligations.',
                ],
            ],
            [
                'id'    => 'legal-bases',
                'title' => '4) Lawful Bases (EEA/UK/Swiss)',
                'body'  => 'We rely on: (a) <em>Contract necessity</em> to deliver the Service; (b) <em>Legitimate interests</em> such as security, fraud prevention, and product improvement; (c) <em>Consent</em> where required (e.g., non-essential cookies/marketing); and (d) <em>Legal obligations</em>.',
            ],
            [
                'id'    => 'sharing',
                'title' => '5) Sharing & Processors',
                'list'  => [
                    '<strong>Vendors/Processors:</strong> hosting/CDN, DDoS &amp; security, email/CRM, analytics, payments, support tools—each under data protection terms.',
                    '<strong>Platform Integrations:</strong> if you connect ad platforms or third-party tools, we exchange data as necessary to operate the integration.',
                    '<strong>Legal/Compliance:</strong> we may disclose if required by law or to protect rights, safety, or integrity of the Service.',
                    '<strong>Business Transfers:</strong> in mergers, acquisitions, or restructuring, data may be transferred consistent with this Policy.',
                ],
            ],
            [
                'id'    => 'transfers',
                'title' => '6) International Transfers',
                'body'  => 'Where data moves outside your region, we use appropriate safeguards such as Standard Contractual Clauses and supplementary measures, as applicable.',
            ],
            [
                'id'    => 'retention',
                'title' => '7) Retention',
                'body'  => 'We keep account data for the duration of your subscription and for a reasonable period thereafter for legal, billing, and audit purposes. Decision logs and telemetry are retained on rolling windows aligned to your plan or our default retention, after which they are deleted or anonymized.',
            ],
            [
                'id'    => 'security',
                'title' => '8) Security',
                'body'  => 'We employ administrative, technical, and physical safeguards appropriate to the risk, including encryption in transit, access controls, and monitoring. No system is 100% secure; please keep credentials and API keys confidential.',
            ],
            [
                'id'    => 'rights',
                'title' => '9) Your Rights',
                'list'  => [
                    '<strong>EEA/UK/Swiss:</strong> access, rectify, erase, restrict or object to processing, portability, and the right to lodge a complaint with your supervisory authority.',
                    '<strong>California (CCPA/CPRA):</strong> right to know, delete, correct, and opt-out of sale/share of personal information. We do not knowingly sell personal information.',
                ],
                'after' => 'To exercise rights, email <a href="mailto::email">:email</a>. We may verify your request.',
            ],
            [
                'id'    => 'cookies',
                'title' => '10) Cookies & Controls',
                'list'  => [
                    '<strong>Strictly necessary:</strong> authentication, session, and security cookies.',
                    '<strong>Analytics (optional):</strong> usage and performance insights.',
                    '<strong>Marketing (optional):</strong> attribution and conversion measurement, if enabled.',
                ],
                'after' => 'You can manage preferences via browser settings or your cookie banner controls where provided. Blocking some cookies may impact functionality.',
            ],
            [
                'id'    => 'children',
                'title' => '11) Children’s Privacy',
                'body'  => 'The Service is intended for business users and not for children. We do not knowingly collect data from children.',
            ],
            [
                'id'    => 'dnt',
                'title' => '12) “Do Not Track”',
                'body'  => 'We currently do not respond to browser DNT signals. You can use the cookie and opt-out mechanisms described above.',
            ],
            [
                'id'    => 'changes',
                'title' => '13) Changes to This Policy',
                'body'  => 'We may update this Policy from time to time. Material changes will be posted here with an updated “Effective date.” Your continued use of the Service after changes signifies acceptance.',
            ],
            [
                'id'    => 'contact',
                'title' => '14) Contact Us & DPA',
                'body_html' => 'For privacy questions or to request a Data Processing Addendum (DPA), contact:<br /><a href="mailto::email">:email</a> :address',
            ],
        ],
    ],
];
