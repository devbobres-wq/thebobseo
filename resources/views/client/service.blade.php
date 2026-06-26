{{-- resources/views/client/services.blade.php --}}

@php
  // Company / locale
  $company    = $settings->company_name ?? config('app.name');
  $company_lc = strtolower($company);
  $rtlLangs   = ['ar','he','fa','ur'];
  $isRtl      = in_array(app()->getLocale(), $rtlLangs, true);
  $ogLocale   = __('service.meta.og_locale') ?: 'en_US';

  // Ensure $grid and $what always exist (avoid "Undefined variable $grid")
  $grid = isset($grid) && is_array($grid) ? $grid : (is_array(trans('service.grid')) ? trans('service.grid') : []);
  $what = isset($what) && is_array($what) ? $what : (is_array(trans('service.what')) ? trans('service.what') : [
    'badge' => '',
    'title_html' => '',
    'text' => '',
    'bullets' => [],
    'cta' => '',
    'faq' => [],
  ]);

  // Structured data (no Blade conditionals inside JSON)
  $structured = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'CollectionPage',
        'name' => __('service.meta.title', ['company' => $company, 'company_lc' => $company_lc]),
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
            [ '@type' => 'ListItem', 'position' => 2, 'name' => __('service.breadcrumb.services') ?? 'Services', 'item' => url()->current() ],
          ]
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

<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" @if($isRtl) dir="rtl" class="rtl" @endif>
<head>
  <!-- ========== Meta & Basics ========== -->
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Indexing -->
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
  <meta name="author" content="{{ $company }}">

 <title>Advanced Traffic Filtering & Bot Protection</title>
<meta name="description" content="Improve the safety and performance of your marketing funnels with advanced traffic filtering, bot detection, and fraud prevention tools.">
  {{-- meta keywords intentionally omitted --}}

  <!-- Canonical -->
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Favicons -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/client/img/apple-touch-icon.avif') }}">
  <link rel="icon" sizes="32x32" href="{{ asset('assets/client/img/favicon-32x32.avif') }}">
  <link rel="icon" sizes="16x16" href="{{ asset('assets/client/img/favicon-16x16.avif') }}">
  <meta name="theme-color" content="#0f172a">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ $ogLocale }}">
  <meta property="og:site_name" content="{{ $company }}">
  <meta property="og:title" content="{{ __('service.meta.og_title', ['company' => $company, 'company_lc' => $company_lc]) }}">
  <meta property="og:description" content="{{ __('service.meta.og_description', ['company' => $company, 'company_lc' => $company_lc]) }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ $company }}">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ __('service.meta.twitter_title', ['company' => $company, 'company_lc' => $company_lc]) }}">
  <meta name="twitter:description" content="{{ __('service.meta.twitter_desc', ['company' => $company, 'company_lc' => $company_lc]) }}">
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  {{-- If you have a handle: <meta name="twitter:site" content="@your_handle"> --}}

  <!-- ======= CSS ======= -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="stylesheet" href="{{ asset('assets/client/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/meanmenu.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/swiper-bundle.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/nice-select.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/client/css/main.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    .service-kicker { letter-spacing:.08em; font-weight:600; text-transform:uppercase; }
    .service-single-card .content p { margin-bottom:14px; }
    .service-metrics .metric {display:flex;align-items:center;gap:10px;}
    .service-metrics .metric i {font-size:18px;}
    .pill {display:inline-block;padding:.2rem .55rem;border:1px solid #e5e7eb;border-radius:999px;font-size:.75rem;}
    h1,h2,h3,h4,h5,h6 { font-family: "Plus Jakarta Sans", sans-serif !important; font-style: normal; }
    h2 span:first-of-type { color:#56b82a; font-family:"Manrope",sans-serif; background:none!important; -webkit-background-clip:border-box!important; }
    .rtl .gt-breadcrumb-items li, .rtl .gt-breadcrumb-items a { direction: rtl; }
  </style>

  @if($isRtl)
    <style>
      body{direction:rtl;text-align:right;}
      .gt-breadcrumb-items i{transform:scaleX(-1);}
      .text-start{ text-align:right !important;}
      .text-end{ text-align:left !important;}
    </style>
  @endif

  <!-- Structured Data -->
  <script type="application/ld+json">
    {!! json_encode($structured, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>
</head>


<body>

  {{-- Header --}}
  @include('client.layouts.header')

  <div id="smooth-wrapper">
    <div id="smooth-content">

      {{-- Breadcrumb / Hero --}}
      <div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
        <div class="container">
          <div class="gt-page-heading">
            <div class="gt-breadcrumb-sub-title">
              <h1 class="wow fadeInUp" data-wow-delay=".2s">
                {!! __('service.hero.title_html', ['company' => $company, 'company_lc' => $company_lc]) !!}
              </h1>
              <p class="service-kicker text-white-50 mt-2 wow fadeInUp" data-wow-delay=".3s">
                {{ __('service.hero.kicker') }}
              </p>
            </div>
            <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
              <li><a href="{{ url('/') }}">{{ __('service.breadcrumb.home') }}</a></li>
              <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="16" height="16" fill="currentColor" aria-hidden="true">
  <path d="M96 96c-8.188 0-16.38 3.125-22.62 9.375c-12.5 12.5-12.5 32.75
           0 45.25L178.8 256L73.38 361.4c-12.5 12.5-12.5 32.75
           0 45.25S106.1 419 118.6 406.6l128-128c12.5-12.5
           12.5-32.75 0-45.25l-128-128C112.4 99.12 104.2 96 96 96z"/>
</svg>
</li>
              <li>{{ __('service.breadcrumb.services') }}</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Services Grid -->
      <section class="service-section-2 fix section-padding pb-0">
        <div class="container">
          <div class="row g-4">
            @if(is_array($grid) && count($grid))
              @foreach($grid as $svc)
                <div class="col-xl-4 col-lg-6 col-md-6">
                  <div class="service-single-card">
                    <div class="icon">
                      <img src="{{ asset($svc['icon']) }}" alt="{{ $svc['icon_alt'] }}">
                    </div>
                    <div class="content">
                      <h3><a href="{{ url($svc['url']) }}">{{ $svc['title'] }}</a></h3>
                      <p>{{ $svc['desc'] }}</p>

                      @if(!empty($svc['metrics']) && is_array($svc['metrics']))
                        <div class="service-metrics mb-2">
                          @foreach($svc['metrics'] as $m)
                            <div class="metric"><i class="{{ $m['i'] }}"></i><span>{{ $m['t'] }}</span></div>
                          @endforeach
                        </div>
                      @endif

                      @if(!empty($svc['pill']))
                        <span class="pill">{{ $svc['pill'] }}</span>
                      @endif
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-12">
                <p class="text-center text-muted">—</p>
              </div>
            @endif
          </div><!-- row -->
        </div>
      </section>

      <!-- What You Get / FAQ -->
      <section class="gt-what-get-section fix section-padding">
        <div class="container">
          <div class="gt-what-get-wrapper">
            <div class="row g-4 align-items-center">

              <div class="col-lg-6">
                <div class="gt-what-get-content">
                  <div class="gt-section-title style-3 mb-0">
                    <h6 class="wow fadeInUp tt-capitalize">{{ $what['badge'] }}</h6>
                    <h2 class="wow fadeInUp inner-font fw-700 fz-50 text-header-color" data-wow-delay=".2s">
                      {!! __('service.what.title_html', ['company' => $company, 'company_lc' => $company_lc]) !!}
                    </h2>
                  </div>

                  <p class="gt-what-text wow fadeInUp" data-wow-delay=".35s">
                    {{ $what['text'] }}
                  </p>

                  @if(!empty($what['bullets']) && is_array($what['bullets']))
                    <ul class="gt-list-area wow fadeInUp" data-wow-delay=".45s">
                      @foreach($what['bullets'] as $li)
                        <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true">
  <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369
           209L241 337c-9.4 9.4-24.6 9.4-34 0l-64-64c-9.4-9.4-9.4-24.6
           0-34s24.6-9.4 34 0l47 47l111-111c9.4-9.4 24.6-9.4
           34 0s9.4 24.6 0 34z"/>
</svg>
 {{ $li }}</li>
                      @endforeach
                    </ul>
                  @endif

                  <a  href="https://app.cloakinghouse.com/admin/signin"  target="_blank" class="gt-theme-btn style-bg mt-3 wow fadeInUp" data-wow-delay=".55s">
                    {{ $what['cta'] }}
                  </a>
                </div>
              </div>

              <div class="col-lg-6 wow fadeInUp" data-wow-delay=".2s">
                <div class="gt-what-get-faq-items bg-cover" style="background-image: url('{{ asset('assets/client/img/home-1/faq-item-bg.avif') }}');">
                  <div class="faq-items mt-0 ms-0">
                    <div class="accordion" id="accordionServices">
                      @php $faqItems = $what['faq'] ?? []; @endphp
                      @if(is_array($faqItems))
                        @foreach($faqItems as $i => $item)
                          @php
                            $open   = ($i === 2); // third open by default
                            $qid    = 's' . ($i+1);
                            $cid    = 'c' . ($i+1);
                            $answer = strtr($item['a'], [':company' => $company, ':company_lc' => $company_lc]);
                          @endphp
                          <div class="accordion-item {{ $loop->last ? 'mb-0' : '' }}">
                            <h2 class="accordion-header" id="{{ $qid }}">
                              <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button"
                                      data-bs-toggle="collapse" data-bs-target="#{{ $cid }}"
                                      aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $cid }}">
                                {{ $item['q'] }}
                              </button>
                            </h2>
                            <div id="{{ $cid }}" class="accordion-collapse collapse {{ $open ? 'show' : '' }}"
                                 aria-labelledby="{{ $qid }}" data-bs-parent="#accordionServices">
                              <div class="accordion-body">
                                {{ $answer }}
                              </div>
                            </div>
                          </div>
                        @endforeach
                      @endif
                    </div><!-- accordion -->
                  </div>
                </div>
              </div>

            </div><!-- row -->
          </div>
        </div>
      </section>

      {{-- Footer --}}
      @include('client.layouts.footer')

    </div>
  </div>

</body>
</html>
