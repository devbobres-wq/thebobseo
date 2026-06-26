<!DOCTYPE html>
@php
  $company   = $settings->company_name ?? config('app.name');
  $meta      = __('policy.meta');
  $title     = __($meta['title'] ?? 'Privacy Policy — :company', ['company' => $company]);
  $desc      = __($meta['description'] ?? 'Read the privacy policy for :company.', ['company' => $company]);
  $ogTitle   = __($meta['og_title'] ?? 'Privacy Policy — :company', ['company' => $company]);
  $ogDesc    = __($meta['og_description'] ?? $desc);
  $ogLocale  = $meta['og_locale'] ?? 'en_US';
  $twTitle   = __($meta['twitter_title'] ?? $ogTitle, ['company' => $company]);
  $twDesc    = __($meta['twitter_description'] ?? $desc);

  // RTL handling
  $rtlLangs = ['ar','he','fa','ur'];
  $isRtl    = in_array(app()->getLocale(), $rtlLangs, true);

  // Optional social links for Organization.sameAs
  $sameAs = array_values(array_filter([
    $settings->facebook ?? null,
    $settings->twitter ?? null,
    $settings->linkedin ?? null,
    $settings->instagram ?? null,
  ]));

  // Structured data (built safely, printed via json_encode)
  $structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'WebPage',
        'name' => $title,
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
            [ '@type' => 'ListItem', 'position' => 2, 'name' => 'Privacy Policy', 'item' => url()->current() ],
          ]
        ]
      ],
      [
        '@type' => 'PrivacyPolicy',
        'name' => $title,
        'url'  => url()->current(),
        'dateModified' => now()->toIso8601String()
      ],
      [
        '@type' => 'Organization',
        'name' => $company,
        'url'  => config('app.url'),
        'logo' => 'https://www.bestcloaking.com/assets/client/img/favicon-48x48.png',
        'sameAs' => $sameAs,
      ],
    ],
  ];
@endphp
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
  <!-- ========== Meta & Basics ========== -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Indexing -->
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1" />
  <meta name="author" content="{{ $company }}" />

  <!-- ======== Primary SEO ============ -->
  <title>Pricing & Plans | Traffic Filtering and Bot Protection Tools</title>
<meta name="description" content="Explore transparent pricing for traffic filtering, bot detection, and performance protection tools. Choose the plan that fits your needs and improve your campaign security.">

  {{-- meta keywords intentionally omitted --}}
  <link rel="canonical" href="{{ url()->current() }}" />

  <!-- Open Graph -->
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="{{ $ogLocale }}" />
  <meta property="og:site_name" content="{{ $company }}" />
  <meta property="og:title" content="{{ $ogTitle }}" />
  <meta property="og:description" content="{{ $ogDesc }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="{{ $company }} hero image" />
  <meta property="og:updated_time" content="{{ now()->toIso8601String() }}" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $twTitle }}" />
  <meta name="twitter:description" content="{{ $twDesc }}" />
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png" />
  {{-- If you have a handle: <meta name="twitter:site" content="@your_handle"> --}}

  <!-- Theme / Icons -->
  <meta name="theme-color" content="#0f172a" />
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml" />
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/client/img/apple-touch-icon.avif') }}">
  <link rel="icon" sizes="32x32" href="{{ asset('assets/client/img/favicon-32x32.avif') }}">
  <link rel="icon" sizes="16x16" href="{{ asset('assets/client/img/favicon-16x16.avif') }}">

  <!-- Preconnects -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>

  <!-- ======= CSS (same stack as other pages) ======= -->
  <link rel="stylesheet" href="{{ asset('assets/client/css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/all.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/animate.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/magnific-popup.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/meanmenu.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/swiper-bundle.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/nice-select.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/flaticon.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/client/css/main.css') }}" />

  <style>
    :root{
      --c-heading:#0b1220;
      --c-text:#0f172a;
      --c-muted:#475569;
    }
    body{ color:var(--c-text); }
    h1,h2,h3,h4,h5,h6{ color:var(--c-heading); line-height:1.2; }
    .text-header-color{ color:var(--c-heading)!important; }
    .small,.text-muted{ color:var(--c-muted)!important; }

    .gt-breadcrumb-wrapper{ position:relative; color:#fff; }
    .gt-breadcrumb-wrapper::before{
      content:""; position:absolute; inset:0;
      background:linear-gradient(180deg, rgba(2,6,23,.55) 0%, rgba(2,6,23,.65) 100%), rgba(2,6,23,.35);
      z-index:0;
    }
    .gt-breadcrumb-wrapper .gt-page-heading{ position:relative; z-index:1; }
    .gt-breadcrumb-wrapper h1,
    .gt-breadcrumb-wrapper p,
    .gt-breadcrumb-wrapper .gt-breadcrumb-items li,
    .gt-breadcrumb-wrapper .gt-breadcrumb-items a{ color:#fff!important; }
    .gt-breadcrumb-sub-title h1 span { color: rgb(160,234,113); }

    .legal-doc h3{ margin-top:1.5rem; margin-bottom:.75rem; }
    .legal-doc p, .legal-doc li{ line-height:1.75; }
  </style>

  @if($isRtl)
    <style>
      body{direction:rtl;text-align:right;}
      .gt-breadcrumb-items i{transform:scaleX(-1);}
      .text-start{ text-align:right !important;}
      .text-end{ text-align:left !important;}
    </style>
  @endif

  <!-- Structured Data (single, safe JSON-LD) -->
  <script type="application/ld+json">
    {!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>
</head>


<body>

  @include('client.layouts.header')

  <!-- Breadcrumb -->
  <div class="gt-breadcrumb-wrapper bg-cover" style="background-image:url('{{ asset('assets/client/img/breadcrumb-bg.jpg') }}');">
    <div class="container">
      <div class="gt-page-heading">
        <div class="gt-breadcrumb-sub-title">
          <h1>{!! __('pricing.breadcrumb.title_html') !!}</h1>
          <p class="service-kicker mt-2">
            {{ __('pricing.breadcrumb.kicker') }}
            <span class="save-pill">{{ __('pricing.breadcrumb.save_pill') }}</span>
          </p>
        </div>
        <ul class="gt-breadcrumb-items">
          <li><a href="{{ url('/') }}">{{ __('pricing.breadcrumb.home') }}</a></li>
          <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="16" fill="currentColor" aria-hidden="true">
  <path d="M96 96c-8.188 0-16.38 3.125-22.62 9.375c-12.5 12.5-12.5 32.75
           0 45.25L178.8 256L73.38 361.4c-12.5 12.5-12.5 32.75
           0 45.25S106.1 419 118.6 406.6l128-128c12.5-12.5
           12.5-32.75 0-45.25l-128-128C112.4 99.12 104.2 96 96 96z"/>
</svg>
</li>
          <li>{{ __('pricing.breadcrumb.current') }}</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Pricing Section -->
  <section class="gt-pricing-section fix section-padding section-bg-4">
    <div class="container">
      <div class="gt-section-title text-center style-3">
        <h6>{{ __('pricing.section.badge') }}</h6>
        <h2>{!! __('pricing.section.title_html', ['company' => $settings->company_name]) !!}</h2>
        <p>{{ __('pricing.section.subtitle', ['company' => $settings->company_name]) }}</p>
      </div>

      <!-- Tabs -->
      <div class="d-flex justify-content-center">
        <div class="pricing-two__tab">
          <nav>
            <div class="nav nav-tabs">
              <button class="nav-link active" id="pt-1-tab" data-bs-toggle="tab" data-bs-target="#pt-1" type="button">
                {{ __('pricing.section.tabs.monthly') }}
              </button>
              <button class="nav-link" id="pt-2-tab" data-bs-toggle="tab" data-bs-target="#pt-2" type="button">
                {{ __('pricing.section.tabs.yearly') }}
                <span class="save-pill">{{ __('pricing.section.tabs.yearly_save') }}</span>
              </button>
            </div>
          </nav>
        </div>
      </div>

      <!-- Plans -->
      <div class="pricing__tab-content mt-4">
        <div class="tab-content">
          <div class="tab-pane fade show active" id="pt-1">
            <div class="row g-4" id="pricing-monthly-row"></div>
          </div>
          <div class="tab-pane fade" id="pt-2">
            <div class="row g-4" id="pricing-yearly-row"></div>
          </div>
        </div>
      </div>

      <!-- Trust mini-row -->
      <div class="trust-row">
        <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M256 512C397.4 512 512 397.4 512 256C512 136.7 429.1 32.57 318.6 6.709C304.8 3.246 288.3 13.16
           284.9 26.99C281.5 40.83 291.4 57.34 305.3 60.94C394.5 82.88 464 162.2 464 256C464 379.7 379.7
           464 256 464C132.3 464 48 379.7 48 256C48 192.9 76.88 136.4 121.5 99.12L128 152C129.8 165.5
           142.1 175.2 155.6 173.4C169.1 171.6 178.8 159.3 177 145.8L165 49.79C163.2 36.27 150.9 26.55
           137.4 28.38L41.39 40.38C27.87 42.2 18.14 54.49 19.97 68.01C21.79 81.53 34.09 91.25 47.61
           89.43L99.01 82.38C45.1 131.1 16 194.5 16 256C16 397.4 130.6 512 256 512z"/>
</svg>
30-day money-back</div>
        <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM345 167c9.4 9.4 9.4
           24.6 0 34L290 256l55 55c9.4 9.4 9.4 24.6 0 34s-24.6 9.4-34
           0L256 290l-55 55c-9.4 9.4-24.6 9.4-34 0s-9.4-24.6
           0-34l55-55l-55-55c-9.4-9.4-9.4-24.6
           0-34s24.6-9.4 34 0l55 55l55-55c9.4-9.4 24.6-9.4
           34 0z"/>
</svg>
Cancel anytime</div>
        <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M400 224h-24V144C376 64.6 311.4 0 232 0S88 64.6 88 144v80H64c-35.3 0-64 28.7-64
           64v160c0 35.3 28.7 64 64 64h336c35.3 0 64-28.7 64-64V288c0-35.3-28.7-64-64-64zM136
           144c0-53 43-96 96-96s96 43 96 96v80H136v-80zm240 304H72c-8.8 0-16-7.2-16-16V288c0-8.8
           7.2-16 16-16h304c8.8 0 16 7.2 16 16v144c0 8.8-7.2 16-16 16z"/>
</svg>
Secure checkout</div>
        <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M256 0C123.5 0 16 107.5 16 240v48c0 13.3 10.7 24 24 24h8c13.3 0
           24-10.7 24-24v-48c0-101.5 82.5-184 184-184s184 82.5 184 184v48c0 13.3
           10.7 24 24 24h8c13.3 0 24-10.7 24-24v-48C496 107.5 388.5 0 256 0zM96
           272c-26.5 0-48 21.5-48 48v64c0 26.5 21.5 48 48 48h16c26.5 0 48-21.5
           48-48v-64c0-26.5-21.5-48-48-48H96zm304 0h-16c-26.5 0-48 21.5-48
           48v64c0 26.5 21.5 48 48 48h16c26.5 0 48-21.5 48-48v-64c0-26.5-21.5-48-48-48z"/>
</svg>
24/7 live support</div>
        <div class="trust-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M358.6 3.4c4.3 2.7 6.6 7.4 6.6 12.3V496c0 8.8-7.2 16-16 16c-2.9 0-5.7-.8-8.2-2.3L304
           480l-36.3 29.1c-2.9 2.3-6.4 3.4-9.7 3.4s-6.8-1.1-9.7-3.4L212
           480l-35.3 29.1c-5.7 4.7-13.8 4.7-19.5 0L122 480l-36.3
           29.1c-2.9 2.3-6.4 3.4-9.7 3.4s-6.8-1.1-9.7-3.4L32
           480l-36.3 29.1C-7 512-16 506.9-16 496V16.97C-16 12.31-13.69
           8 10.46 3.43s9.4-1.09 14.36 2.31L64 32l36.3-29.1c5.7-4.7
           13.8-4.7 19.5 0L156 32l35.3-29.1c5.7-4.7 13.8-4.7 19.5
           0L228 32l35.3-29.1c5.7-4.7 13.8-4.7 19.5 0L304 32l36.3-29.1c5.4-4.3 13.4-4.6 18.3.5zM96
           128c0 8.8 7.2 16 16 16h160c8.8 0 16-7.2 16-16s-7.2-16-16-16H112c-8.8
           0-16 7.2-16 16zm0 64c0 8.8 7.2 16 16 16h160c8.8 0 16-7.2
           16-16s-7.2-16-16-16H112c-8.8 0-16 7.2-16 16zm0 64c0 8.8
           7.2 16 16 16h96c8.8 0 16-7.2 16-16s-7.2-16-16-16h-96c-8.8
           0-16 7.2-16 16z"/>
</svg>
No hidden fees</div>
      </div>
    </div>

    <!-- CTA -->
    <div class="container mt-5">
      <div class="gt-cta-wrapper-3 bg-cover" style="background-image: url('{{ asset('assets/client/img/home-3/cta-bg.jpg') }}');">
        <div class="gt-section-title style-3 mb-0">
          <h6>{{ __('pricing.cta.badge') }}</h6>
          <h2>{{ __('pricing.cta.title') }}</h2>
        </div>
        <p>{{ __('pricing.cta.subtitle') }}</p>
        <div class="gt-cta-btn">
          <a href="/demo-video" class="gt-theme-btn style-3 bg-header">{{ __('pricing.cta.buttons.watch_demo') }}</a>
          <a href="/admin/signup" class="gt-theme-btn style-3">{{ __('pricing.cta.buttons.start_trial') }}</a>
        </div>
    <ul>
  @forelse(($bullets ?? []) as $bullet)
    <li><i class="fa-regular fa-circle-check"></i> {{ $bullet }}</li>
  @empty
    {{-- Optional default bullets --}}
    {{-- <li><i class="fa-regular fa-circle-check"></i> 30-day money-back guarantee</li> --}}
  @endforelse
</ul>
      </div>
    </div>
  </section>

  @include('client.layouts.footer')


</body>
</html>
