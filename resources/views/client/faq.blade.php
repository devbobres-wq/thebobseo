<!DOCTYPE html>
@php
  $company  = $settings->company_name ?? config('app.name');
  $meta     = __('faq.meta');

  $title    = __($meta['title'] ?? 'FAQ — :company', ['company' => $company]);
  $desc     = __($meta['description'] ?? 'Frequently asked questions about :company.', ['company' => $company]);
  $ogTitle  = __($meta['og_title'] ?? $title, ['company' => $company]);
  $ogDesc   = __($meta['og_description'] ?? $desc);
  $ogLocale = $meta['og_locale'] ?? 'en_US';
  $twTitle  = __($meta['twitter_title'] ?? $title, ['company' => $company]);
  $twDesc   = __($meta['twitter_description'] ?? $desc);

  // RTL handling
  $rtlLangs = ['ar','he','fa','ur'];
  $isRtl    = in_array(app()->getLocale(), $rtlLangs, true);

  // Build FAQ list from controller `$faqs` or translations fallback (faq.items)
  $faqsSource = (isset($faqs) && is_array($faqs)) ? $faqs : (is_array(trans('faq.items')) ? trans('faq.items') : []);
  $faqEntities = [];
  foreach ($faqsSource as $item) {
      $q = is_array($item) ? ($item['q'] ?? null) : null;
      $a = is_array($item) ? ($item['a'] ?? null) : null;
      if (is_string($q) && is_string($a) && $q !== '' && $a !== '') {
          $faqEntities[] = [
              '@type' => 'Question',
              'name'  => strip_tags($q),
              'acceptedAnswer' => [
                  '@type' => 'Answer',
                  // text can contain basic HTML; Google renders it safely
                  'text'  => $a,
              ],
          ];
      }
  }

  // Structured data (safe via json_encode)
  $structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
      array_filter([
        '@type' => 'FAQPage',
        'name'  => $title,
        'url'   => url()->current(),
        'inLanguage' => str_replace('_','-',app()->getLocale()),
        'mainEntity' => $faqEntities ?: null, // omit if empty
      ]),
      [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
          [ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => config('app.url') ],
          [ '@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => url()->current() ],
        ]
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
  <title>FAQ – Traffic Filtering, Bot Detection & Platform Features</title>
<meta name="description" content="Find answers to common questions about traffic filtering, bot detection, account settings, features, and platform performance. Get quick help and learn how to improve campaign safety and accuracy.">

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

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml" />

  <!-- ======= CSS (same stack as other pages) ======= -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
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
    .gt-breadcrumb-sub-title h1 span { color: rgb(160,234,113); }
    .service-kicker { color: rgba(255,255,255,.9) !important; }
    .legal-doc h3{ margin-top:1.5rem; margin-bottom:.75rem; }
  </style>

  @if($isRtl)
    <style>
      body{direction:rtl;text-align:right;}
      .gt-breadcrumb-items i{transform:scaleX(-1);}
      .text-start{ text-align:right !important;}
      .text-end{ text-align:left !important;}
    </style>
  @endif

  <!-- Structured Data (FAQPage + Organization) -->
  <script type="application/ld+json">
    {!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>
</head>

<body>

  @include('client.layouts.header')

  @php
    $crumb   = __('faq.breadcrumb');
    $section = __('faq.section');
    $items   = __('faq.items');
    // Coerce to arrays to avoid "foreach must be array|object" errors
    $items   = is_array($items) ? $items : [];
  @endphp

  <!-- Breadcrumb -->
  <div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
    <div class="container">
      <div class="gt-page-heading">
        <div class="gt-breadcrumb-sub-title">
          <h1 class="wow fadeInUp" data-wow-delay=".2s">{!! $crumb['title_html'] ?? 'Cloaking <span>FAQ</span>' !!}</h1>
          <p class="service-kicker mt-2 wow fadeInUp" data-wow-delay=".3s">{{ $crumb['kicker'] ?? '' }}</p>
        </div>
        <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
          <li><a href="{{ url('/') }}">{{ $crumb['home'] ?? 'Home' }}</a></li>
          <li><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
          <li>{{ $crumb['current'] ?? 'FAQ' }}</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- FAQ Section -->
  <section class="gt-faq-section fix section-padding section-bg-4">
    <div class="container">
      <div class="gt-section-title text-center style-3">
        <h6 class="wow fadeInUp tt-capitalize">{{ $section['badge'] ?? 'faq' }}</h6>
        <h2 class="wow fadeInUp inner-font fw-700 fz-50 text-header-color" data-wow-delay=".2s">
          {!! $section['title_html'] ?? '<span>Frequently</span> Asked Questions' !!}
        </h2>
        <p class="mt-3 wow fadeInUp" data-wow-delay=".35s">
          {{ __($section['subtitle'] ?? '', ['company' => $company]) }}
        </p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="gt-faq-wrapper">
            <div class="accordion style-inner-faq" id="accordionFaq">
              @foreach($items as $index => $item)
                @php
                  $qId = 'q'.($index+1);
                  $aId = 'a'.($index+1);
                  $expanded = $index === 0 ? 'true' : 'false';
                  $show     = $index === 0 ? 'show' : '';
                @endphp

                <div class="accordion-item wow fadeInUp" data-wow-delay=".{{ 2 + $index }}s">
                  <h2 class="accordion-header" id="{{ $qId }}">
                    <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#{{ $aId }}"
                            aria-expanded="{{ $expanded }}" aria-controls="{{ $aId }}">
                      {{ __($item['q'] ?? '', ['company' => $company]) }}
                    </button>
                  </h2>
                  <div id="{{ $aId }}" class="accordion-collapse collapse {{ $show }}"
                       aria-labelledby="{{ $qId }}" data-bs-parent="#accordionFaq">
                    <div class="accordion-body">
                      {!! __($item['a'] ?? '', ['company' => $company]) !!}
                    </div>
                  </div>
                </div>
              @endforeach
            </div><!-- /accordion -->
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('client.layouts.footer')

  <!--== Main Initialization Script ==-->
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
