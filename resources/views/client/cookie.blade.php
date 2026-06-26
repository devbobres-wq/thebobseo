<!DOCTYPE html>
@php
  $company = $settings->company_name;
  $meta    = __('contact.meta');
  $ogLoc   = $meta['og_locale'] ?? 'en_US';
  $rtlLangs = ['ar','he','fa','ur'];
  $isRtl  = in_array(app()->getLocale(), $rtlLangs, true);
@endphp
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
  <!-- ========== Meta & Basics ========== -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  @php
    $company  = $settings->company_name;
    $meta     = __('cookie.meta');
    $title    = __($meta['title'] ?? 'Cookie Policy — :company', ['company' => $company]);
    $desc     = __($meta['description'] ?? '', ['company' => $company]);
    $keywords = __($meta['keywords'] ?? '', ['company_lc' => strtolower($company)]);
    $ogTitle  = __($meta['og_title'] ?? 'Cookie Policy — :company', ['company' => $company]);
    $ogDesc   = __($meta['og_description'] ?? '', ['company' => $company]);
    $ogLocale = $meta['og_locale'] ?? 'en_US';
    $twTitle  = __($meta['twitter_title'] ?? 'Cookie Policy — :company', ['company' => $company]);
    $twDesc   = __($meta['twitter_description'] ?? '', ['company' => $company]);
  @endphp

  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
  <meta name="author" content="{{ $company }}">


  <title>Cookie Policy | How We Use Cookies & Tracking Technologies</title>
<meta name="description" content="Read our Cookie Policy to understand how we use cookies, analytics, and tracking technologies to improve functionality, performance, and user experience. Learn about your choices and control over cookie settings.">

  <meta name="keywords" content="{{ $keywords }}">
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ $ogLocale }}">
  <meta property="og:site_name" content="{{ $company }}">
  <meta property="og:title" content="{{ $ogTitle }}">
  <meta property="og:description" content="{{ $ogDesc }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $twTitle }}">
  <meta name="twitter:description" content="{{ $twDesc }}">
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml">

  <!-- CSS -->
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
    .policy-page h1,.policy-page h2,.policy-page h3{color:#0b1220;}
    .policy-page p,.policy-page li{color:#1f2937;}
    .policy-toc{position:sticky; top:96px;}
    .policy-toc a{display:block; padding:.375rem 0; color:#2563eb; text-decoration:underline; text-underline-offset:2px;}
    .policy-badge{display:inline-block; font-size:.75rem; padding:.2rem .55rem; border:1px solid #e5e7eb; border-radius:999px; color:#334155; background:#f8fafc;}
    .cookie-actions .btn{border-radius:.6rem; font-weight:600;}
    .gt-breadcrumb-wrapper h1 span{color:#22c55e;}
    .gt-breadcrumb-sub-title h1 { color: #fff; }
    .gt-breadcrumb-sub-title h1 span { color: rgb(160,234,113); }
    .service-kicker { color: rgba(255,255,255,.92) !important; }
    .gt-breadcrumb-items a, .gt-breadcrumb-items li { color: rgba(255,255,255,.88); }
    .gt-breadcrumb-items i { color: rgba(255,255,255,.7); }
  </style>

</head>
<body>

  @include('client.layouts.header')

  @php
    $crumb  = __('cookie.breadcrumb');
    $labels = __('cookie.labels');
    $heads  = __('cookie.table.head');
    $rows   = __('cookie.table.rows');
    $types  = __('cookie.types');
    $body   = __('cookie.body');

    // Coerce for safety
    $heads = is_array($heads) ? $heads : [];
    $rows  = is_array($rows) ? $rows  : [];
    $types = is_array($types) ? $types : [];
    $tp    = is_array($body['third_party_points'] ?? null) ? $body['third_party_points'] : [];
    $mp    = is_array($body['manage_points'] ?? null) ? $body['manage_points'] : [];
    $rp    = is_array($body['regions_points'] ?? null) ? $body['regions_points'] : [];
  @endphp

  <!-- Breadcrumb -->
  <div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
    <div class="container">
      <div class="gt-page-heading">
        <div class="gt-breadcrumb-sub-title">
          <h1 class="wow fadeInUp" data-wow-delay=".2s">{!! $crumb['title_html'] ?? 'Cookie <span>Policy</span>' !!}</h1>
          <p class="service-kicker mt-2 wow fadeInUp" data-wow-delay=".3s">{{ $crumb['kicker'] ?? '' }}</p>
        </div>
        <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
          <li><a href="{{ url('/') }}">{{ $crumb['home'] ?? 'Home' }}</a></li>
          <li><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
          <li>{{ $crumb['current'] ?? 'Cookie Policy' }}</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Policy Content -->
  <section class="policy-page section-padding">
    <div class="container">
      <div class="row g-5">
        <!-- Main -->
        <div class="col-lg-8">
          <p class="policy-badge mb-3">{{ __($labels['last_updated'] ?? 'Last updated: :date', ['date' => date('F j, Y')]) }}</p>

          <h2 id="overview" class="fw-700 mb-3">{{ __('cookie.h.overview') }}</h2>
          <p>{!! __($body['overview'] ?? '', ['company' => $company]) !!}</p>

          <h2 id="what-are-cookies" class="fw-700 mt-4 mb-3">{{ __('cookie.h.what_are') }}</h2>
          <p>{!! $body['what_are'] ?? '' !!}</p>

          <h2 id="types" class="fw-700 mt-4 mb-3">{{ __('cookie.h.types') }}</h2>
          @if(!empty($body['types_intro'])) <p>{!! $body['types_intro'] !!}</p> @endif
          <ul>
            @foreach($types as $t)
              <li>{!! $t !!}</li>
            @endforeach
          </ul>

          <h2 id="examples" class="fw-700 mt-4 mb-3">{{ __('cookie.h.examples') }}</h2>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  @foreach($heads as $th)
                    <th scope="col">{{ $th }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @foreach($rows as $r)
                  @php $r = is_array($r) ? $r : []; @endphp
                  <tr>
                    <td>{{ $r[0] ?? '' }}</td>
                    <td>{{ $r[1] ?? '' }}</td>
                    <td>{{ $r[2] ?? '' }}</td>
                    <td>{{ $r[3] ?? '' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <h2 id="third-party" class="fw-700 mt-4 mb-3">{{ __('cookie.h.third_party') }}</h2>
          <p>{{ $body['third_party_intro'] ?? '' }}</p>
          <ul>
            @foreach($tp as $p)
              <li>{!! $p !!}</li>
            @endforeach
          </ul>
          <p>{{ $body['third_party_note'] ?? '' }}</p>

          <h2 id="legal-bases" class="fw-700 mt-4 mb-3">{{ __('cookie.h.legal_bases') }}</h2>
          <p>{!! $body['legal_bases'] ?? '' !!}</p>

          <h2 id="manage" class="fw-700 mt-4 mb-3">{{ __('cookie.h.manage') }}</h2>
          <p>{{ $body['manage_intro'] ?? '' }}</p>
          <div class="cookie-actions d-flex gap-2 flex-wrap mb-3">
            <button class="btn btn-dark cky-btn-revisit" type="button">{{ $labels['open_settings'] ?? 'Open Cookie Settings' }}</button>
            <button class="btn btn-outline-secondary" type="button"
              onclick="document.cookie.split(';').forEach(c=>document.cookie=c.trim().split('=')[0]+'=;expires=Thu, 01 Jan 1970 00:00:00 UTC;path=/;'); alert('Non-essential cookies cleared. You may need to refresh.');">
              {{ $labels['clear_non_essential'] ?? 'Clear Non-Essential Cookies' }}
            </button>
          </div>
          <ul>
            @foreach($mp as $p)
              <li>{!! $p !!}</li>
            @endforeach
          </ul>

          <h2 id="regions" class="fw-700 mt-4 mb-3">{{ __('cookie.h.regions') }}</h2>
          <ul>
            @foreach($rp as $p)
              <li>{!! __($p, ['privacy_url' => url('/privacy'), 'dns_url' => url('/do-not-sell')]) !!}</li>
            @endforeach
          </ul>

          <h2 id="retention" class="fw-700 mt-4 mb-3">{{ __('cookie.h.retention') }}</h2>
          <p>{{ $body['retention'] ?? '' }}</p>

          <h2 id="changes" class="fw-700 mt-4 mb-3">{{ __('cookie.h.changes') }}</h2>
          <p>{{ $body['changes'] ?? '' }}</p>

          <h2 id="contact" class="fw-700 mt-4 mb-3">{{ __('cookie.h.contact') }}</h2>
          <p>{!! __($body['contact'] ?? '', [
                'email'   => $settings->contact_email,
                'company' => $company,
                'address' => $settings->company_address ?? ''
              ]) !!}</p>
        </div>

        <!-- TOC -->
        <aside class="col-lg-4">
          <div class="policy-toc p-4 rounded-3 border bg-white">
            <h5 class="mb-3">{{ $labels['on_this_page'] ?? 'On this page' }}</h5>
            <a href="#overview">Overview</a>
            <a href="#what-are-cookies">What are cookies?</a>
            <a href="#types">Types of cookies</a>
            <a href="#examples">Examples</a>
            <a href="#third-party">Third-party cookies</a>
            <a href="#legal-bases">Legal bases</a>
            <a href="#manage">Manage preferences</a>
            <a href="#regions">Regional information</a>
            <a href="#retention">Retention</a>
            <a href="#changes">Changes</a>
            <a href="#contact">Contact</a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <div class="container mb-5">
    <div class="gt-cta-wrapper-3 bg-cover" style="background-image: url('{{ asset('assets/client/img/home-3/cta-bg.jpg') }}');">
      <div class="gt-section-title style-3 mb-0">
        <h6 class="wow fadeInUp">{{ $labels['cta_badge'] ?? 'Ready to start?' }}</h6>
        <h2 class="char-animation">{{ __($labels['cta_title'] ?? 'Protect Your Ad Spend with :company', ['company' => $company]) }}</h2>
      </div>
      <p class="wow fadeInUp">{{ $labels['cta_subtitle'] ?? 'Start free. No credit card required. Cancel anytime.' }}</p>
      <div class="gt-cta-btn wow fadeInUp">
        <ahref="https://www.youtube.com/watch?v=cYyA8MzsdCc" class="gt-theme-btn style-3 bg-header">{{ $labels['btn_demo'] ?? 'Request Demo' }}</a>
        <a href="{{ url('/admin/signup') }}" class="gt-theme-btn style-3">{{ $labels['btn_trial'] ?? 'Start Free Trial' }}</a>
      </div>
    </div>
  </div>

  @include('client.layouts.footer')

  <script src="{{ asset('assets/client/js/jquery-3.7.1.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/bootstrap.bundle.min.js') }}" defer></script>
  <script src="{{ asset('assets/client/js/main.js') }}" defer></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const el = document.getElementById("logo-text");
      if (el) {
        let name = el.textContent.trim().replace(/Ads/i, '').trim();
        name = name.replace(/cloaking/i, m => `<span style="color: rgb(34,197,94);">${m}</span>`);
        el.innerHTML = `<span style="color:#0b1220;">${name}</span>`;
      }
    });
  </script>
</body>
</html>
