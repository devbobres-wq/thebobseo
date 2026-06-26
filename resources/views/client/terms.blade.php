<!DOCTYPE html>
@php
  $company   = $settings->company_name;
  $ogLocale  = __('contact.meta.og_locale') ?? 'en_US';
  $rtlLangs  = ['ar','he','fa','ur'];
  $isRtl     = in_array(app()->getLocale(), $rtlLangs, true);

  // JSON-LD (no Blade conditionals inside JSON)
  $structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'WebPage',
        'name' => "Terms & Conditions — {$company}",
        'url'  => url()->current(),
        'inLanguage' => str_replace('_','-',app()->getLocale()),
        'isPartOf' => [
          '@type' => 'WebSite',
          'name'  => $company,
          'url'   => config('app.url'),
        ],
        'breadcrumb' => [
          '@type' => 'BreadcrumbList',
          'itemListElement' => [
            [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => config('app.url') ],
            [ '@type' => 'ListItem', 'position' => 2, 'name' => 'Terms & Conditions', 'item' => url()->current() ],
          ]
        ],
        'hasPart' => [
          '@type' => 'TermsOfService',
          'name'  => 'Terms & Conditions',
          'url'   => url()->current(),
          'dateModified' => now()->toIso8601String(),
        ]
      ],
      [
        '@type' => 'Organization',
        'name'  => $company,
        'url'   => config('app.url'),
        'logo'  => 'https://www.bestcloaking.com/assets/client/img/favicon-48x48.png'
      ]
    ],
  ];
@endphp
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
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
 <title>Terms & Conditions | {{ $company }} Legal Agreement</title>
<meta name="description" content="{{ $company }} Terms & Conditions. Review our legal agreement, acceptable use policies, billing rules, refund terms, data handling, and compliance requirements.">
  {{-- Removed meta keywords (unused by modern search engines) --}}
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ $ogLocale }}">
  <meta property="og:site_name" content="{{ $company }}">
  <meta property="og:title" content="Terms & Conditions — {{ $company }}">
  <meta property="og:description" content="Service terms for {{ $company }} cloaking & traffic protection platform.">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ $company }} hero image">
  <meta property="og:updated_time" content="{{ now()->toIso8601String() }}">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Terms & Conditions — {{ $company }}">
  <meta name="twitter:description" content="Service terms for {{ $company }} cloaking & traffic filtering.">
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  {{-- If you have a handle: <meta name="twitter:site" content="@your_handle"> --}}

  <!-- Theme / Icons -->
  <meta name="theme-color" content="#0f172a">
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/client/img/apple-touch-icon.avif') }}">
  <link rel="icon" sizes="32x32" href="{{ asset('assets/client/img/favicon-32x32.avif') }}">
  <link rel="icon" sizes="16x16" href="{{ asset('assets/client/img/favicon-16x16.avif') }}">
  {{-- Optional: <link rel="manifest" href="{{ asset('site.webmanifest') }}"> --}}

  <!-- Preconnects -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://ex-coders.com">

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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Structured Data (single, safe JSON-LD) -->
  <script type="application/ld+json">
    {!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>
</head>

<body>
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
  </style>
  <style>
    /* ---------- Accessible theme colors ---------- */
:root{
  --c-heading:#0b1220;     /* deep slate for titles */
  --c-text:#0f172a;        /* body text */
  --c-muted:#475569;       /* secondary text */
  --c-link:#2563eb;        /* links */
  --c-link-hover:#1e40af;  /* link hover */
  --c-accent:#22c55e;      /* brand accent (green) */
}

/* Global text & headings */
body{ color:var(--c-text); }
h1,h2,h3,h4,h5,h6{ color:var(--c-heading); line-height:1.2; }
.text-header-color{ color:var(--c-heading)!important; }
p, .gt-text, .web-text{ color:var(--c-text); }
.small, .text-muted{ color:var(--c-muted)!important; }



/* ---------- Breadcrumb: ensure readable over image ---------- */
.gt-breadcrumb-wrapper{ position:relative; color:#fff; }
.gt-breadcrumb-wrapper::before{
  content:"";
  position:absolute; inset:0;
  background:
    linear-gradient(180deg, rgba(2,6,23,.55) 0%, rgba(2,6,23,.65) 100%),
    rgba(2,6,23,.35);
  z-index:0;
}
.gt-breadcrumb-wrapper .gt-page-heading{ position:relative; z-index:1; }
.gt-breadcrumb-wrapper h1,
.gt-breadcrumb-wrapper p,
.gt-breadcrumb-wrapper .gt-breadcrumb-items li,
.gt-breadcrumb-wrapper .gt-breadcrumb-items a{ color:#fff!important; }
.gt-breadcrumb-items a:hover{ color:#e5e7eb!important; }

/* ---------- Dark feature sections with imagery ---------- */
.gt-feature-section-3 .gt-feature-focus-wrapper{ position:relative; }
.gt-feature-section-3 .gt-feature-focus-wrapper::before{
  content:""; position:absolute; inset:0; z-index:0;
  background:linear-gradient(180deg, rgba(2,6,23,.55), rgba(2,6,23,.75));
}
.gt-feature-section-3 .gt-feature-content,
.gt-feature-section-3 .gt-feature-content *{
  color:#fff!important;
}
.gt-feature-section-3 .gt-section-title h2,
.gt-feature-section-3 .gt-section-title h6{ color:#fff!important; }
.gt-feature-section-3 .gt-counter p{ color:#e5e7eb!important; }

/* ---------- Legal / long-form pages (Privacy/Terms) ---------- */
.legal-doc{ color:var(--c-text); }
.legal-doc h3{ color:var(--c-heading); margin-top:1.5rem; margin-bottom:.75rem; }
.legal-doc p, .legal-doc li{ line-height:1.75; }
.legal-doc a{ color:var(--c-link); }
.legal-doc a:hover{ color:var(--c-link-hover); }

/* ---------- Footer readability ---------- */
.footer-section-5, .footer-3, .footer-bg{
  color:#e5e7eb;
}
.footer-section-5 h3,
.footer-3 h3{ color:#fff; }
.footer-section-5 a,
.footer-3 a{ color:#cbd5e1; text-decoration:none; }
.footer-section-5 a:hover,
.footer-3 a:hover{ color:#fff; }

/* Buttons (optional subtle tweak for clarity on dark) */
.gt-theme-btn.style-3, .gt-theme-btn.style-4{
  text-decoration:none;
}

/* Ensure WOW-animated text doesn’t start too transparent on dark bgs */
.wow{ will-change:transform,opacity; }


</style>

  @include('client.layouts.header')

<!-- Breadcrumb -->
<!-- Breadcrumb -->
<div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
  <div class="container">
    <div class="gt-page-heading">
      <div class="gt-breadcrumb-sub-title">
        <h1 class="wow fadeInUp" data-wow-delay=".2s">Terms & <span>Conditions</span></h1>
        <p class="service-kicker text-white-50 mt-2 wow fadeInUp" data-wow-delay=".3s">
          Acceptable use • Billing & refunds • Compliance for {{ $settings->company_name }}
        </p>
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
        <li>Terms & Conditions</li>
      </ul>
    </div>
  </div>
</div>



  <!-- Terms Section -->
  <section class="gt-faq-section fix section-padding section-bg-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <article class="legal-doc">
            <p class="mb-2"><strong>Effective date:</strong> {{ date('F j, Y') }}</p>
            <p class="mb-4">
              These Terms & Conditions (“Terms”) govern your access to and use of {{ $settings->company_name }} (the “Service”), including our cloaking, traffic filtering, and analytics features. By using the Service, you agree to these Terms and to our <a href="{{ url('/privacy') }}">Privacy Policy</a>.
            </p>

            <h3 id="1">1. Eligibility & Accounts</h3>
            <p>
              You must be legally able to form a contract and use the Service for lawful business purposes. You are responsible for the confidentiality of your credentials and all activity under your account.
            </p>

            <h3 id="2">2. Platform Compliance & Responsibility</h3>
            <p>
              The Service filters traffic and routes users based on rules you configure. You are solely responsible for complying with advertising platform policies (e.g., Meta, Google, TikTok) and applicable laws. You must not use the Service to mislead platform reviewers, conduct fraud, or violate policy.
            </p>

            <h3 id="3">3. Acceptable Use</h3>
            <ul class="mb-4">
              <li>No illegal content or unlawful targeting.</li>
              <li>No attempts to bypass platform enforcement or security controls.</li>
              <li>No exploitation of vulnerabilities or interference with our infrastructure.</li>
              <li>No collection of personal data beyond what your privacy disclosures allow.</li>
            </ul>

            <h3 id="4">4. Integrations & Data</h3>
            <p>
              We provide JS/PHP snippets, server-to-server endpoints, and APIs. You must implement them responsibly and keep keys secure. We may process limited telemetry (e.g., IP, user-agent, decision logs) to operate and improve the Service. A DPA is available on request.
            </p>

            <h3 id="5">5. Pricing, Billing & Taxes</h3>
            <p>
              Fees are posted on our <a href="{{ url('/pricing') }}">Pricing</a> page and may change prospectively. Plans auto-renew unless cancelled in your dashboard before the renewal date. You authorize us to charge the payment method on file. Taxes may apply.
            </p>

            <h3 id="6">6. Trials, Cancellations & Refunds</h3>
            <p>
              Trials are for evaluation and may be limited. You can cancel anytime in the dashboard. Refunds are governed by our <a href="{{ url('/refund') }}">Refund Policy</a>. Where required by law, statutory rights apply.
            </p>

            <h3 id="7">7. Uptime & Support</h3>
            <p>
              We aim for high availability and timely support, but the Service is provided on a commercially reasonable basis without guarantees of uninterrupted operation. Scheduled or emergency maintenance may occur.
            </p>

            <h3 id="8">8. Intellectual Property</h3>
            <p>
              We retain all rights to the Service, software, and trademarks. You receive a limited, revocable, non-transferable license to use the Service during your subscription, subject to these Terms.
            </p>

            <h3 id="9">9. Confidentiality</h3>
            <p>
              Non-public information disclosed by either party must be kept confidential and used only for the purpose of providing or receiving the Service.
            </p>

            <h3 id="10">10. Disclaimers</h3>
            <p>
              The Service is provided “as is.” We do not guarantee specific ad approvals, performance, or outcomes. To the maximum extent permitted by law, we disclaim all warranties, express or implied.
            </p>

            <h3 id="11">11. Limitation of Liability</h3>
            <p>
              To the extent permitted by law, {{ $settings->company_name }} will not be liable for indirect, incidental, or consequential damages. Our total liability for any claim is limited to fees paid by you to us in the twelve (12) months preceding the event giving rise to the claim.
            </p>

            <h3 id="12">12. Indemnification</h3>
            <p>
              You will defend, indemnify, and hold harmless {{ $settings->company_name }} from claims arising out of your content, your configuration of rules, your misuse of the Service, or your violation of laws or platform policies.
            </p>

            <h3 id="13">13. Suspension & Termination</h3>
            <p>
              We may suspend or terminate access for violations of these Terms, risk to the platform, or non-payment. Upon termination, your license ends and we may delete or anonymize your data per our retention schedule.
            </p>

            <h3 id="14">14. Changes to the Service or Terms</h3>
            <p>
              We may update the Service and these Terms from time to time. Material changes will be posted here with an updated “Effective date.” Continued use after changes constitutes acceptance.
            </p>

            <h3 id="15">15. Governing Law & Disputes</h3>
            <p>
              These Terms are governed by the laws of the jurisdiction where {{ $settings->company_name }} is established, without regard to conflict of law rules. Courts in that venue will have exclusive jurisdiction, unless otherwise required by law.
            </p>

            <h3 id="16">16. Contact</h3>
            <p class="mb-0">
              Questions about these Terms? Email <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
              @if(!empty($settings->company_address))
              or write to: {{ $settings->company_address }}.
              @endif
            </p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  @include('client.layouts.footer')

  <!--== Core JS Libraries ==-->
  <script src="{{ asset('assets/client/js/jquery-3.7.1.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/bootstrap.bundle.min.js') }}" defer></script>

  <!--== UI Enhancements & Plugins ==-->
  <script src="{{ asset('assets/client/js/viewport.jquery.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/jquery.nice-select.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/jquery.waypoints.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/jquery.counterup.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/swiper-bundle.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/jquery.meanmenu.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/parallaxie.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/jquery.magnific-popup.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/wow.min.js') }}" defer></script>

  <!--== Main Initialization Script ==-->
  <script src="{{ asset('assets/client/js/main.js') }}" defer></script>

  <!-- Small helpers (logo highlight + preloader hide) -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const logoSpan = document.getElementById("logo-text");
      if (logoSpan) {
        let name = logoSpan.textContent.trim().replace(/Ads/i, '').trim();
        name = name.replace(/cloaking/i, m => `<span style="color: rgb(160,234,113);">${m}</span>`);
        logoSpan.innerHTML = `<span style="color:#202124;">${name}</span>`;
      }
      window.addEventListener("load", function () {
        const preloader = document.getElementById("preloader");
        if (preloader) {
          preloader.style.opacity = "0";
          preloader.style.transition = "opacity 0.5s ease";
          setTimeout(() => preloader.style.display = "none", 500);
        }
      });
    });
  </script>

</body>
</html>
