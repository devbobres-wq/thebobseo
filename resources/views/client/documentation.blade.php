<!DOCTYPE html>
@php
  $company   = $settings->company_name ?? config('app.name');
  $title     = "Documentation — {$company} | Traffic Protection API & SDKs";
  $desc      = "Developer docs for {$company}: secure traffic filtering, bot/VPN detection, rule-based routing, webhooks, and dashboards. Quickstart, API, SDKs, and best practices.";
  $ogLocale  = 'en_US';

  // JSON-LD (safe)
  $structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'CollectionPage',
        'name'  => $title,
        'description' => $desc,
        'url'   => url()->current(),
        'inLanguage' => str_replace('_','-', app()->getLocale()),
        'isPartOf' => [
          '@type' => 'WebSite',
          'name'  => $company,
          'url'   => config('app.url'),
        ],
        'breadcrumb' => [
          '@type' => 'BreadcrumbList',
          'itemListElement' => [
            ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>config('app.url')],
            ['@type'=>'ListItem','position'=>2,'name'=>'Documentation','item'=>url()->current()],
          ],
        ],
      ],
      [
        '@type' => 'WebSite',
        'name'  => $company,
        'url'   => config('app.url'),
        'potentialAction' => [
          '@type' => 'SearchAction',
          'target' => url('/docs/search').'?q={search_term_string}',
          'query-input' => 'required name=search_term_string',
        ],
      ],
      [
        '@type' => 'Organization',
        'name'  => $company,
        'url'   => config('app.url'),
        'logo'  => 'https://www.bestcloaking.com/assets/client/img/favicon-48x48.png',
      ],
    ],
  ];
@endphp
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <!-- ========== Meta & Basics ========== -->
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Indexing -->
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
  <meta name="author" content="{{ $company }}">

  <!-- ======== Primary SEO ============ -->
  <title>Documentation – Setup Guides, Integrations & Platform Features</title>
<meta name="description" content="Explore detailed documentation covering setup guides, integrations, platform features, account settings, and best practices. Learn how to configure tools and improve performance with step-by-step instructions.">



  {{-- meta keywords intentionally omitted --}}
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Favicons -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/client/img/apple-touch-icon.avif') }}">
  <link rel="icon" sizes="32x32" href="{{ asset('assets/client/img/favicon-32x32.avif') }}">
  <link rel="icon" sizes="16x16" href="{{ asset('assets/client/img/favicon-16x16.avif') }}">
  <meta name="theme-color" content="#0b1220">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ $ogLocale }}">
  <meta property="og:site_name" content="{{ $company }}">
  <meta property="og:title" content="Documentation — {{ $company }}">
  <meta property="og:description" content="Quickstart, API reference, SDKs, and webhooks for {{ $company }}.">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ $company }} documentation">
  <meta property="og:updated_time" content="{{ now()->toIso8601String() }}">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Documentation — {{ $company }}">
  <meta name="twitter:description" content="Developer docs for secure traffic protection and analytics.">
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  {{-- Optional: <meta name="twitter:site" content="@your_handle"> --}}

  <!-- ======= CSS ======= -->
  <link rel="stylesheet" href="{{ asset('assets/client/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/meanmenu.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/swiper-bundle.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/nice-select.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/main.css') }}">

  <style>
    /* High-contrast, readable docs */
    .docs h1,.docs h2,.docs h3{color:#0b1220;}
    .docs p,.docs li,.docs code,.docs pre{color:#1f2937;}
    .docs .lead{color:#334155;}
    .docs pre{background:#0f172a; color:#e5e7eb; padding:1rem 1.25rem; border-radius:.6rem; overflow:auto;}
    .docs code{background:#f1f5f9; border-radius:.3rem; padding:.1rem .33rem;}
    .toc{position:sticky; top:96px;}
    .toc a{display:block; padding:.375rem 0; color:#2563eb; text-decoration:underline; text-underline-offset:2px;}
    .badge-soft{display:inline-block; font-size:.75rem; padding:.2rem .55rem; border:1px solid #e5e7eb; border-radius:999px; color:#334155; background:#f8fafc;}
    .callout{border-left:4px solid #22c55e; background:#f0fdf4; color:#0b1220; padding:12px 14px; border-radius:.4rem;}
    .gt-breadcrumb-wrapper h1 span{color:#22c55e;}
    .doc-figure{margin:1.25rem 0;}
    .doc-figure img{border-radius:12px; box-shadow:0 8px 22px rgba(2,6,23,.08);}
    .figure-caption{font-size:.875rem; color:#64748b;}
    .doc-grid{display:grid; grid-template-columns:repeat(2,1fr); gap:16px;}
    @media (max-width: 992px){ .doc-grid{grid-template-columns:1fr;} }
    .step-card{border:1px solid #e5e7eb; border-radius:14px; padding:18px; background:#fff;}
    .step-card h4{margin-bottom:.5rem;}
    .tip{border-left:4px solid #3b82f6;background:#eff6ff;color:#0b1220;padding:10px 12px;border-radius:.4rem;}
    .warn{border-left:4px solid #f59e0b;background:#fffbeb;color:#0b1220;padding:10px 12px;border-radius:.4rem;}
    .ok{border-left:4px solid #22c55e;background:#ecfdf5;color:#065f46;padding:10px 12px;border-radius:.4rem;}
    .xsmall{font-size:.9rem;}
    .kbd{background:#0b1220;color:#fff;border-radius:6px;padding:.15rem .4rem;font-size:.8rem;}
  </style>

  <!-- Structured Data (single, safe JSON-LD) -->
  <script type="application/ld+json">
    {!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>
</head>

<body>

  @include('client.layouts.header')

<!-- Breadcrumb -->
<div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
  <div class="container">
    <div class="gt-page-heading">
      <div class="gt-breadcrumb-sub-title">
        <h1 class="wow fadeInUp" data-wow-delay=".2s">Developer <span>Documentation</span></h1>
        <p class="service-kicker text-white-50 mt-2 wow fadeInUp" data-wow-delay=".3s">Secure traffic protection • Rule engine • Analytics</p>
      </div>
      <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="16" fill="currentColor" aria-hidden="true">
  <path d="M96 96c-8.188 0-16.38 3.125-22.62 9.375c-12.5 12.5-12.5 32.75
           0 45.25L178.8 256L73.38 361.4c-12.5 12.5-12.5 32.75
           0 45.25S106.1 419 118.6 406.6l128-128c12.5-12.5
           12.5-32.75 0-45.25l-128-128C112.4 99.12 104.2 96 96 96z"/>
</svg>
</li>
        <li>Docs</li>
      </ul>
    </div>
  </div>
</div>

<!-- Docs -->
<section class="docs section-padding">
  <div class="container">
    <div class="row g-5">
      <!-- Main -->
      <div class="col-lg-8">

        <p class="badge-soft mb-3">Last updated: {{ date('F j, Y') }}</p>
        <p class="lead mb-3">
          {{ $settings->company_name }} helps advertisers and agencies protect campaigns with traffic filtering,
          bot/VPN detection, and rule-based routing — while complying with applicable platform policies and laws.
          This documentation covers quickstart, API, SDKs, dashboard setup, and best practices.
        </p>

        <div class="callout mb-4">
          <strong>Compliance first:</strong> Use {{ $settings->company_name }} only for legitimate security, analytics, and
          quality-control purposes. Do not use our service to deceive platforms, commit fraud, or violate any policy.
        </div>

        <!-- ================== CLIENT SETUP (VERY DETAILED) ================== -->
        <h2 id="client-setup" class="fw-700 mt-4 mb-3">A) Client Setup — End-to-End</h2>

        <!-- Step 1 -->
        <div class="step-card mb-4" id="step-signup">
          <h4>Step 1 — Sign up</h4>
          <p>Open the dashboard and create your account.</p>
          <ol>
            <li>Enter <strong>First/Last name</strong> and <strong>Email</strong> (or choose <b>Sign up with Google</b> / <b>X</b>).</li>
            <li>Create a strong password. We recommend a password manager and enabling 2FA if available.</li>
            <li>Click <b>Sign Up</b>.</li>
          </ol>
          <div class="doc-figure">
            <a href="{{ asset('assets/client/doc/signup.avif') }}" class="doc-gallery" title="Sign Up">
              <img src="{{ asset('assets/client/doc/signup.avif') }}" class="img-fluid" alt="Sign up form" />
            </a>
            <div class="figure-caption mt-2">Create your account with email or SSO.</div>
          </div>
          <div class="tip xsmall mt-2">Use a work email so your team can be added to the same workspace later.</div>
        </div>

        <!-- Step 2 -->
        <div class="step-card mb-4" id="step-verify">
          <h4>Step 2 — Confirm your email</h4>
          <p>Check your inbox for our verification message and click the link to activate your account.</p>
          <ul class="mb-2">
            <li>If you don’t see it, check <b>Spam</b> / <b>Promotions</b>.</li>
            <li>Links expire for security; request a new one if needed.</li>
          </ul>

        </div>

        <!-- Step 3 -->
        <div class="step-card mb-4" id="step-trial">
          <h4>Step 3 — Trial (7 days)</h4>
          <p>New accounts start with a <b>7-day trial</b> that includes <b>1 Flow</b>. This lets you build and test a complete setup.</p>
          <ul>
            <li>Trial banner shows remaining days.</li>
            <li>When you reach your Flow limit (1/1), you can <b>upgrade</b> to add more.</li>
          </ul>
          <a href="{{ asset('assets/client/doc/subscription-trial.avif') }}" class="doc-gallery">
            <img src="{{ asset('assets/client/doc/subscription-trial.avif') }}" class="img-fluid" alt="Trial status / 7 days left">
          </a>
        </div>

        <!-- Step 4 -->
        <div class="step-card mb-4" id="step-subscription">
          <h4>Step 4 — Subscription & Payment</h4>
          <p>When you’re ready (or the trial ends), choose a plan and activate billing.</p>

          <h6 class="mt-3">4.1 Choose a plan</h6>
          <p>Go to <b>Subscription</b> and compare plans. Starter includes 1 Flow / 10k visits/month.</p>


          <h6 class="mt-3">4.2 Review & Subscribe</h6>
          <p>Confirm billing cycle and proceed to payment.</p>
          <a href="{{ asset('assets/client/doc/review-syb.avif') }}" class="doc-gallery">
            <img src="{{ asset('assets/client/doc/review-syb.avif') }}" class="img-fluid" alt="Review & Subscribe">
          </a>

          <h6 class="mt-3">4.3 Payment</h6>
          <p>Send the <b>exact amount</b> to the address shown. We match automatically when the network confirms.</p>
          <div class="doc-grid">
            <a href="{{ asset('assets/client/doc/payment-pending.avif') }}" class="doc-gallery" title="Payment — Pending">
              <img src="{{ asset('assets/client/doc/payment-pending.avif') }}" class="img-fluid" alt="Payment pending">
            </a>
            <a href="{{ asset('assets/client/doc/payment-paid.avif') }}" class="doc-gallery" title="Payment — Paid">
              <img src="{{ asset('assets/client/doc/payment-paid.avif') }}" class="img-fluid" alt="Payment paid">
            </a>
          </div>
          <div class="ok mt-2">Once paid, your subscription activates automatically.</div>

          <h6 class="mt-3">4.4 Payment history</h6>
          <a href="{{ asset('assets/client/doc/payment-history.avif') }}" class="doc-gallery">
            <img src="{{ asset('assets/client/doc/payment-history.avif') }}" class="img-fluid" alt="Payment history">
          </a>
        </div>

        <!-- Step 5 -->
        <div class="step-card mb-4" id="step-create-flow">
          <h4>Step 5 — Create your Flow</h4>
          <p>Go to <b>Flows → New Flow</b> and fill the form:</p>
          <ul>
            <li><b>Flow name</b> &amp; <b>Purpose</b> — internal labels for your team.</li>
            <li><b>Domain</b> — hostname only (e.g., <code>promo.example.com</code>).</li>
            <li><b>White URL</b> — where filtered/QA users go.</li>
            <li><b>Offer URL</b> — where qualified visitors land.</li>
            <li><b>Default action</b> — <b>White</b> is safest during testing.</li>
            <li><b>Integration</b> — pick tech stack and platform (informational at creation).</li>
          </ul>
          <div class="doc-grid">
            <a href="{{ asset('assets/client/doc/create-flow.avif') }}" class="doc-gallery" title="Create Flow — empty">
              <img src="{{ asset('assets/client/doc/create-flow.avif') }}" class="img-fluid" alt="Create Flow empty">
            </a>
            <a href="{{ asset('assets/client/doc/create-flow-details.avif') }}" class="doc-gallery" title="Create Flow — example filled">
              <img src="{{ asset('assets/client/doc/create-flow-details.avif') }}" class="img-fluid" alt="Create Flow filled">
            </a>
          </div>
          <div class="tip mt-2">Verify both URLs load and tracking pixels fire before moving on.</div>
        </div>

        <!-- Step 6 -->
        <div class="step-card mb-4" id="step-rules">
          <h4>Step 6 — Add Rules (Targeting & Protection)</h4>
          <p>Rules decide who reaches the <b>Offer</b> vs who goes to the <b>White</b> page (or gets blocked). Start conservative, then tighten.</p>

          <h6 class="mt-3">6.1 Filtration toggles</h6>
          <ul>
            <li><b>Cloaking</b> — master smart-filtering switch; suspicious traffic goes to White (or blocked if you set Block elsewhere).</li>
            <li><b>Block IP</b> — denylist single IPs or ranges.</li>
            <li><b>Block VPN/Proxy</b> — filter known VPN/proxy IP space (reduces fraud; can affect some legit users).</li>
            <li><b>Block IPv6</b> — rarely needed; use only if your stack lacks IPv6 support.</li>
            <li><b>Block without ISP</b> — blocks requests where ISP/ASN is missing (catches some bots).</li>
            <li><b>Block without Referrer</b> — blocks direct/blank referrers; useful when traffic should only come from ads or partners.</li>
            <li><b>Clicks from one IP/day</b> — rate limit repeated clicks per IP (e.g., <span class="kbd">3</span>).</li>
            <li><b>Clicks before filtering</b> — grace clicks before strict filtering (handy during warm-up).</li>
          </ul>

          <h6 class="mt-3">6.2 Audience targeting</h6>
          <ul>
            <li><b>Countries</b> — allowlist only markets you target (e.g., FR for France-only).</li>
            <li><b>Devices</b> — Mobile / Desktop / Tablet. For app installs, select Mobile and match OS.</li>
            <li><b>Operating Systems</b> — Android, iOS, Windows, etc.</li>
            <li><b>Browsers</b> — Chrome, Safari, Firefox; optionally exclude fringe browsers seen in abuse.</li>
            <li><b>Languages</b> — browser language (e.g., fr-FR).</li>
            <li><b>Time Zones</b> — useful for day-parting or regional promos (e.g., Europe/Paris).</li>
            <li><b>Connection Type</b> — Cellular/Corporate/Satellite. Cellular narrows to mobile networks only.</li>
          </ul>

          <h6 class="mt-3">6.3 Advanced</h6>
          <ul>
            <li><b>Referrer Filter</b> — <b>Allow only</b> specific domains (safelist) or <b>Block listed</b>. Option to <b>Block empty referrers</b>. Example allowlist: <code>google.com, facebook.com</code>.</li>
            <li><b>UTM Filter</b> — require parameters like <code>gclid, utm_source</code>; missing values send users to White/Block (per your default/other toggles).</li>
          </ul>

          <a href="{{ asset('assets/client/doc/flow-rules.avif') }}" class="doc-gallery">
            <img src="{{ asset('assets/client/doc/flow-rules.avif') }}" class="img-fluid" alt="Rules screen">
          </a>

          <div class="warn mt-2">If qualified visitors are being filtered, gradually loosen rules and retest each layer (VPN/Proxy, Referrer/UTM, Geo/Device).</div>
          <div class="ok mt-2">Click <b>Save Rules</b> when done.</div>
        </div>

        <!-- Step 7 -->
        <div class="step-card mb-4" id="step-activate">
          <h4>Step 7 — Activate & Monitor</h4>
          <p>New flows start <b>Paused</b>. Toggle to <b>Active</b>, then watch <b>Hits</b>, <b>Filtered</b>, and <b>Ratio</b> in the flows list.</p>
          <div class="doc-grid">
            <a href="{{ asset('assets/client/doc/flows-empty.avif') }}" class="doc-gallery" title="Flows — empty">
              <img src="{{ asset('assets/client/doc/flows-empty.avif') }}" class="img-fluid" alt="Flows empty">
            </a>
            <a href="{{ asset('assets/client/doc/create-flow.avif') }}" class="doc-gallery" title="Flows — active">
              <img src="{{ asset('assets/client/doc/create-flow.avif') }}" class="img-fluid" alt="Flows active">
            </a>
          </div>
          <ul class="mt-2">
            <li><b>Stats</b> icon → insights/logs; validate routing and suspicious patterns.</li>
            <li><b>Edit</b> rules anytime; use <b>Pause</b> to test safely.</li>
            <li>Bar shows plan <b>Flow limit</b> (e.g., 1/1). Upgrade to add more flows.</li>
          </ul>
        </div>

        <!-- Step 8 -->
        <div class="step-card mb-4" id="step-integration">
          <h4>Step 8 — Integration (API / SDK)</h4>
          <p>Protect pages by checking visitors before rendering your offer. Typical order:</p>
          <ol>
            <li>Server receives request to a protected route.</li>
            <li>Server calls <code>/api/v1/check-visitor</code> with IP, UA, headers, and path.</li>
            <li>Act on the decision: <b>allow</b> (render offer), <b>challenge</b> (light gate), or <b>block/white</b>.</li>
          </ol>

<pre><code class="language-php">&lt;?php
// Laravel example (Server-side)
$resp = Http::withToken(env('CM_API_KEY'))
  -&gt;post('https://api.example.com/api/v1/check-visitor', [
    'ip' =&gt; request()-&gt;ip(),
    'user_agent' =&gt; request()-&gt;userAgent(),
    'headers' =&gt; [
      'accept-language' =&gt; request()-&gt;header('accept-language'),
      'x-forwarded-for' =&gt; request()-&gt;header('x-forwarded-for'),
    ],
    'path' =&gt; request()-&gt;path(),
    'referrer' =&gt; request()-&gt;headers-&gt;get('referer'),
  ]);

$data = $resp-&gt;json();
switch ($data['decision'] ?? 'allow') {
  case 'allow':
    // render offer
    break;
  case 'challenge':
    // lightweight challenge page or fallback
    break;
  default:
    // route to White URL
}
</code></pre>

<pre><code class="language-js">// Client hint (optional, never rely on client-only)
(function(){
  window.cm = window.cm || {};
  cm.hints = {
    tz: Intl.DateTimeFormat().resolvedOptions().timeZone,
    lang: navigator.language,
    dpr: window.devicePixelRatio || 1
  };
})();
</code></pre>

          <div class="tip">Wire post-conversion <code>POST /api/v1/events</code> to improve quality scoring and reporting.</div>
        </div>

        <!-- QA / Troubleshooting -->
        <div class="step-card mb-4" id="step-qa">
          <h4>QA & Troubleshooting</h4>
          <ul>
            <li><b>No traffic recorded</b> → DNS not pointed yet, caching delay, or Flow still Paused.</li>
            <li><b>Everyone goes to White</b> → rules too strict; relax VPN/Proxy, Referrer/UTM, or Geo/Device.</li>
            <li><b>High false positives</b> → lower strictness; safelist known IPs/ASNs/referrers.</li>
            <li><b>Blank/403</b> → Default is <b>Block</b> with no matching rules; use <b>White</b> until finalized.</li>
          </ul>
        </div>
        <!-- ================== /CLIENT SETUP ================== -->

        <!-- ========== Developer Reference (kept from your original page) ========== -->
        <h2 id="quickstart" class="fw-700 mt-4 mb-3">B) API Quickstart</h2>
        <ol>
          <li><b>Create an API key:</b> Dashboard → <i>Settings → API Keys</i>.</li>
          <li><b>Choose integration:</b> Server (PHP/Laravel), Node, or via our JS snippet.</li>
          <li><b>Send a check:</b> Pass IP, UA, and headers to <code>/api/v1/check-visitor</code> before rendering.</li>
          <li><b>Act on decision:</b> Allow, challenge, or redirect using your own business logic.</li>
        </ol>

<pre><code class="language-bash"># Example curl
curl -X POST https://api.example.com/api/v1/check-visitor \
  -H "Authorization: Bearer &lt;API_KEY&gt;" \
  -H "Content-Type: application/json" \
  -d '{
    "ip":"203.0.113.12",
    "user_agent":"Mozilla/5.0 ...",
    "headers":{"accept-language":"en-US,en;q=0.9"},
    "path":"/landing",
    "referrer":"https://example.com/ad"
  }'
</code></pre>

<pre><code class="language-json">{
  "request_id": "req_9R7k1...",
  "decision": "allow",
  "signals": {"vpn": false,"proxy": false,"automation": false,"risk_score": 7},
  "ttl": 300
}
</code></pre>

        <h2 id="auth" class="fw-700 mt-4 mb-3">Authentication</h2>
        <p>Authenticate using a <b>Bearer</b> token in the <code>Authorization</code> header. Rotate keys regularly and store in server-side secrets.</p>

        <h2 id="endpoints" class="fw-700 mt-4 mb-3">Core API Endpoints</h2>
        <ul>
          <li><code>POST /api/v1/check-visitor</code> — real-time decision.</li>
          <li><code>POST /api/v1/bulk-check</code> — batch (≤100).</li>
          <li><code>GET /api/v1/decisions/{request_id}</code> — retrieve decision.</li>
          <li><code>POST /api/v1/events</code> — post-conversion/quality events.</li>
        </ul>

        <h2 id="webhooks" class="fw-700 mt-4 mb-3">Webhooks</h2>
<pre><code class="language-json">POST /webhooks/traffic
{
  "type":"decision.created",
  "id":"wh_abc123",
  "created":1738531200,
  "data":{"request_id":"req_9R7k1","decision":"challenge","signals":{"vpn":true,"risk_score":82}},
  "signature":"t=...,v1=..."
}
</code></pre>

        <h2 id="sdks" class="fw-700 mt-4 mb-3">SDKs</h2>
        <ul>
          <li>PHP / Laravel middleware</li>
          <li>Node / Express middleware</li>
          <li>Client JS snippet for non-sensitive hints</li>
        </ul>

        <h2 id="testing" class="fw-700 mt-4 mb-3">Testing & Sandbox</h2>
        <ul>
          <li>Use <code>CM-SANDBOX: true</code> header to avoid skewing production.</li>
          <li>Test IP overrides & UA simulators in <i>Tools → Test Console</i>.</li>
          <li>Replay by <code>request_id</code> to debug.</li>
        </ul>

        <h2 id="limits" class="fw-700 mt-4 mb-3">Rate Limits & Errors</h2>
        <ul>
          <li>Default: <code>600</code> req/min/project (burst 1200).</li>
          <li>HTTP 429: backoff with jitter; honor <code>Retry-After</code>.</li>
          <li>Common: <code>401</code> invalid key, <code>400</code> malformed body, <code>422</code> missing fields.</li>
        </ul>

        <h2 id="security" class="fw-700 mt-4 mb-3">Security</h2>
        <ul>
          <li>HTTPS only. Rotate keys quarterly.</li>
          <li>Admin IP allowlisting available.</li>
          <li>Decisions are hashed & signed server-side.</li>
        </ul>

        <h2 id="privacy" class="fw-700 mt-4 mb-3">Privacy & Consent</h2>
        <p>Some jurisdictions require consent for non-essential identifiers. See our
          <a href="{{ url('/privacy') }}">Privacy Policy</a> and
          <a href="{{ url('/cookies') }}">Cookie Policy</a>. Configure consent mode to restrict analytics until consent.</p>

        <h2 id="support" class="fw-700 mt-4 mb-3">Support</h2>
        <p>Email <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a> or use dashboard chat (24/7). For SLA, see your plan.</p>
      </div>

      <!-- TOC -->
      <aside class="col-lg-4">
        <div class="toc p-4 rounded-3 border bg-white">
          <h5 class="mb-3">On this page</h5>
          <a href="#client-setup">A) Client Setup</a>
          <a href="#step-signup">• Step 1: Sign up</a>
          <a href="#step-verify">• Step 2: Confirm email</a>
          <a href="#step-trial">• Step 3: Trial (7 days)</a>
          <a href="#step-subscription">• Step 4: Subscription & Payment</a>
          <a href="#step-create-flow">• Step 5: Create Flow</a>
          <a href="#step-rules">• Step 6: Add Rules</a>
          <a href="#step-activate">• Step 7: Activate & Monitor</a>
          <a href="#step-integration">• Step 8: Integration</a>
          <hr>
          <a href="#quickstart">B) API Quickstart</a>
          <a href="#auth">Authentication</a>
          <a href="#endpoints">Core API Endpoints</a>
          <a href="#webhooks">Webhooks</a>
          <a href="#sdks">SDKs</a>
          <a href="#testing">Testing & Sandbox</a>
          <a href="#limits">Rate Limits & Errors</a>
          <a href="#security">Security</a>
          <a href="#privacy">Privacy & Consent</a>
          <a href="#support">Support</a>
        </div>
      </aside>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="container mb-5">
  <div class="gt-cta-wrapper-3 bg-cover" style="background-image: url('{{ asset('assets/client/img/home-3/cta-bg.jpg') }}');">
    <div class="gt-section-title style-3 mb-0">
      <h6 class="wow fadeInUp">Need a hand?</h6>
      <h2 class="char-animation">Talk to a Solutions Engineer</h2>
    </div>
    <p class="wow fadeInUp">We’ll help you integrate {{ $settings->company_name }} in minutes.</p>
    <div class="gt-cta-btn wow fadeInUp">
      <ahref="https://www.youtube.com/watch?v=cYyA8MzsdCc" class="gt-theme-btn style-3 bg-header">Request Demo</a>
      <a href="{{ url('/contact') }}" class="gt-theme-btn style-3">Contact Support</a>
    </div>
  </div>
</div>

<!-- Footer -->
@include('client.layouts.footer')

<!-- JS -->
<script src="{{ asset('assets/client/js/jquery-3.7.1.min.js') }}" defer></script>
<script src="{{ asset('assets/client/js/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('assets/client/js/jquery.magnific-popup.min.js') }}" defer></script>
<script src="{{ asset('assets/client/js/main.js') }}" defer></script>

<script>
  // Branding highlight
  document.addEventListener("DOMContentLoaded", function() {
    const el = document.getElementById("logo-text");
    if (el) {
      let name = el.textContent.trim().replace(/Ads/i, '').trim();
      name = name.replace(/cloaking/i, m => `<span style="color: rgb(34,197,94);">${m}</span>`);
      el.innerHTML = `<span style="color:#0b1220;">${name}</span>`;
    }

    // Lightbox for screenshots
    const $ = window.jQuery;
    if ($ && $.fn.magnificPopup) {
      $('.doc-gallery').magnificPopup({
        type: 'image',
        gallery: { enabled: true },
        image: { titleSrc: 'title' }
      });
    }
  });
</script>
</body>
</html>
