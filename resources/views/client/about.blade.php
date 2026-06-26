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
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Indexing -->
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
  <meta name="author" content="{{ $settings->company_name }}">

  <!-- ======== Primary SEO ============ -->
  <title>About Us | Who We Are & Our Mission</title>
<meta name="description" content="Learn more about our mission, values, and the team behind our platform. Discover what we do, how we work, and our commitment to helping users improve traffic quality, security, and performance.">


  <meta name="keywords" content="{{ __('about.meta.keywords', ['company_lc' => strtolower($settings->company_name)]) }}">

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
  <meta property="og:locale" content="{{ __('about.meta.og_locale') }}">
  <meta property="og:site_name" content="{{ $settings->company_name }}">
  <meta property="og:title" content="{{ __('about.meta.og_title', ['company' => $settings->company_name]) }}">
  <meta property="og:description" content="{{ __('about.meta.og_description', ['company' => $settings->company_name]) }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ __('about.meta.twitter_title', ['company' => $settings->company_name]) }}">
  <meta name="twitter:description" content="{{ __('about.meta.twitter_description') }}">
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png">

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

  <style>
    .service-kicker { letter-spacing:.08em; font-weight:600; text-transform:uppercase; }
    .service-single-card .content p { margin-bottom:14px; }
    .service-metrics .metric {display:flex;align-items:center;gap:10px;}
    .service-metrics .metric i {font-size:18px;}
    .pill {display:inline-block;padding:.2rem .55rem;border:1px solid #e5e7eb;border-radius:999px;font-size:.75rem;}
    .logo-textx { font-family:'Poppins',sans-serif; font-weight:600; font-size:1.5rem; display:flex; align-items:center; gap:.1em; line-height:1; }
    .logo-textx { font-size:22px; font-weight:600; letter-spacing:-0.3px; }
    .logo-textx .brand-main { color:#202124; }
    .logo-textx .brand-sub { color:#4285F4; }
  </style>

</head>

<body>

  @include('client.layouts.header')

  <div id="smooth-wrapper">
    <div id="smooth-content">

      <!-- Breadcrumb styles -->
      <style>
        .gt-breadcrumb-sub-title h1 { color:#fff; }
        .gt-breadcrumb-sub-title h1 span { color:rgb(160,234,113); }
        .kicker { color:rgba(255,255,255,.92) !important; letter-spacing:.02em; }
        .gt-breadcrumb-items a, .gt-breadcrumb-items li { color:rgba(255,255,255,.88); }
        .gt-breadcrumb-items i { color:rgba(255,255,255,.7); }
      </style>

      <div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
        <div class="container">
          <div class="gt-page-heading">
            <div class="gt-breadcrumb-sub-title">
              <h1 class="wow fadeInUp" data-wow-delay=".2s">
                {!! __('about.breadcrumb.title_html', ['company' => $settings->company_name]) !!}
              </h1>
              <p class="kicker text-white-50 mt-2 wow fadeInUp" data-wow-delay=".3s">
                {{ __('about.breadcrumb.kicker') }}
              </p>
            </div>
            <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
              <li><a href="{{ url('/') }}">{{ __('about.breadcrumb.home') }}</a></li>
              <li><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
              <li>{{ __('about.breadcrumb.current') }}</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Team -->
      <section class="team-section fix section-padding">
        <div class="container">
          <div class="team-wrapper">
            <div class="row g-4">
              <div class="col-lg-6">
                <div class="team-image rotatedscal">
                  <img src="{{ asset('assets/client/img/team/01.avif') }}" alt="img">
                  <div class="shape-image">
                    <img src="{{ asset('assets/client/img/team/shape-img.avif') }}" alt="img">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="team-content">
                  <div class="gt-section-title style-5">
                    <div class="sub-title wow fadeInUp">
                      <h6 class="tt-capitalize">{{ __('about.team.badge') }}</h6>
                    </div>
                    <h2 class="char-animation">
                      {{ __('about.team.title') }}
                    </h2>
                  </div>

                  <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                    {{ __('about.team.desc') }}
                  </p>

                  <div class="list-items wow fadeInUp" data-wow-delay=".3s">
                    <ul>
                      <li>
                        <!-- icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M7.38397 14.1797C7.34153 14.1797 7.29954 14.171 7.26066 14.1539C7.22178 14.1369 7.18683 14.1121 7.15803 14.0809L1.06612 7.49119C1.02551 7.44726 0.99859 7.39244 0.988651 7.33344C0.978712 7.27445 0.986187 7.21384 1.01016 7.15902C1.03414 7.10421 1.07357 7.05758 1.12364 7.02483C1.17371 6.99208 1.23223 6.97464 1.29206 6.97464H4.22437C4.26839 6.97464 4.31191 6.98409 4.35197 7.00234C4.39204 7.0206 4.42772 7.04723 4.45661 7.08045L6.49255 9.42273C6.71258 8.95239 7.13852 8.16925 7.88597 7.21497C8.99095 5.8042 11.0463 3.7294 14.5627 1.85642C14.6307 1.82023 14.7097 1.81083 14.7843 1.83009C14.8588 1.84936 14.9235 1.89587 14.9654 1.96046C15.0073 2.02504 15.0235 2.103 15.0108 2.17894C14.998 2.25488 14.9573 2.32328 14.8966 2.37064C14.8831 2.38113 13.5273 3.44882 11.967 5.40448C10.5309 7.20417 8.62191 10.1469 7.68255 13.946C7.66605 14.0128 7.62767 14.0721 7.57354 14.1144C7.5194 14.1568 7.45263 14.1799 7.38388 14.1799L7.38397 14.1797Z" fill="#6A47ED"></path>
                        </svg>
                        {{ __('about.team.bullets_col1.0') }}
                      </li>
                      <li>
                        <!-- icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M7.38397 14.1797C7.34153 14.1797 7.29954 14.171 7.26066 14.1539C7.22178 14.1369 7.18683 14.1121 7.15803 14.0809L1.06612 7.49119C1.02551 7.44726 0.99859 7.39244 0.988651 7.33344C0.978712 7.27445 0.986187 7.21384 1.01016 7.15902C1.03414 7.10421 1.07357 7.05758 1.12364 7.02483C1.17371 6.99208 1.23223 6.97464 1.29206 6.97464H4.22437C4.26839 6.97464 4.31191 6.98409 4.35197 7.00234C4.39204 7.0206 4.42772 7.04723 4.45661 7.08045L6.49255 9.42273C6.71258 8.95239 7.13852 8.16925 7.88597 7.21497C8.99095 5.8042 11.0463 3.7294 14.5627 1.85642C14.6307 1.82023 14.7097 1.81083 14.7843 1.83009C14.8588 1.84936 14.9235 1.89587 14.9654 1.96046C15.0073 2.02504 15.0235 2.103 15.0108 2.17894C14.998 2.25488 14.9573 2.32328 14.8966 2.37064C14.8831 2.38113 13.5273 3.44882 11.967 5.40448C10.5309 7.20417 8.62191 10.1469 7.68255 13.946C7.66605 14.0128 7.62767 14.0721 7.57354 14.1144C7.5194 14.1568 7.45263 14.1799 7.38388 14.1799L7.38397 14.1797Z" fill="#6A47ED"></path>
                        </svg>
                        {{ __('about.team.bullets_col1.1') }}
                      </li>
                    </ul>
                    <ul>
                      <li>
                        <!-- icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M7.38397 14.1797C7.34153 14.1797 7.29954 14.171 7.26066 14.1539C7.22178 14.1369 7.18683 14.1121 7.15803 14.0809L1.06612 7.49119C1.02551 7.44726 0.99859 7.39244 0.988651 7.33344C0.978712 7.27445 0.986187 7.21384 1.01016 7.15902C1.03414 7.10421 1.07357 7.05758 1.12364 7.02483C1.17371 6.99208 1.23223 6.97464 1.29206 6.97464H4.22437C4.26839 6.97464 4.31191 6.98409 4.35197 7.00234C4.39204 7.0206 4.42772 7.04723 4.45661 7.08045L6.49255 9.42273C6.71258 8.95239 7.13852 8.16925 7.88597 7.21497C8.99095 5.8042 11.0463 3.7294 14.5627 1.85642C14.6307 1.82023 14.7097 1.81083 14.7843 1.83009C14.8588 1.84936 14.9235 1.89587 14.9654 1.96046C15.0073 2.02504 15.0235 2.103 15.0108 2.17894C14.998 2.25488 14.9573 2.32328 14.8966 2.37064C14.8831 2.38113 13.5273 3.44882 11.967 5.40448C10.5309 7.20417 8.62191 10.1469 7.68255 13.946C7.66605 14.0128 7.62767 14.0721 7.57354 14.1144C7.5194 14.1568 7.45263 14.1799 7.38388 14.1799L7.38397 14.1797Z" fill="#6A47ED"></path>
                        </svg>
                        {{ __('about.team.bullets_col2.0') }}
                      </li>
                      <li>
                        <!-- icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M7.38397 14.1797C7.34153 14.1797 7.29954 14.171 7.26066 14.1539C7.22178 14.1369 7.18683 14.1121 7.15803 14.0809L1.06612 7.49119C1.02551 7.44726 0.99859 7.39244 0.988651 7.33344C0.978712 7.27445 0.986187 7.21384 1.01016 7.15902C1.03414 7.10421 1.07357 7.05758 1.12364 7.02483C1.17371 6.99208 1.23223 6.97464 1.29206 6.97464H4.22437C4.26839 6.97464 4.31191 6.98409 4.35197 7.00234C4.39204 7.0206 4.42772 7.04723 4.45661 7.08045L6.49255 9.42273C6.71258 8.95239 7.13852 8.16925 7.88597 7.21497C8.99095 5.8042 11.0463 3.7294 14.5627 1.85642C14.6307 1.82023 14.7097 1.81083 14.7843 1.83009C14.8588 1.84936 14.9235 1.89587 14.9654 1.96046C15.0073 2.02504 15.0235 2.103 15.0108 2.17894C14.998 2.25488 14.9573 2.32328 14.8966 2.37064C14.8831 2.38113 13.5273 3.44882 11.967 5.40448C10.5309 7.20417 8.62191 10.1469 7.68255 13.946C7.66605 14.0128 7.62767 14.0721 7.57354 14.1144C7.5194 14.1568 7.45263 14.1799 7.38388 14.1799L7.38397 14.1797Z" fill="#6A47ED"></path>
                        </svg>
                        {{ __('about.team.bullets_col2.1') }}
                      </li>
                    </ul>
                  </div>

                  <div class="main-button wow fadeInUp" data-wow-delay=".5s">
                    <a href="{{ __('about.team.cta_href') }}" class="gt-theme-btn style-5">{{ __('about.team.cta_label') }}</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Why -->
      <section class="gt-about-section fix section-padding pt-0">
        <div class="container">
          <div class="gt-about-wrapper-3 section-padding pb-0">
            <div class="clicp-shape">
              <img src="{{ asset('assets/client/img/new-add/clip-path.avif') }}" alt="img">
            </div>
            <div class="row g-4">
              <div class="col-xl-6">
                <div class="gt-about-content">
                  <div class="gt-section-title style-3 mb-0">
                    <h6 class="tt-capitalize wow fadeInUp">
                      {{ __('about.why.badge', ['company' => $settings->company_name]) }}
                    </h6>
                    <h2 class="char-animation">
                      {{ __('about.why.title') }}
                    </h2>
                  </div>
                  <p class="gt-text wow fadeInUp" data-wow-delay=".3s">
                    {{ __('about.why.desc', ['company' => $settings->company_name]) }}
                  </p>
                  <ul class="gt-list-items wow fadeInUp" data-wow-delay=".5s">
                    <li>
                      <span class="gt-circle-box"></span>
                      <div class="gt-content">
                        <h4>{{ __('about.why.items.0.title') }}</h4>
                        <span>{{ __('about.why.items.0.desc') }}</span>
                      </div>
                    </li>
                    <li>
                      <span class="gt-circle-box"></span>
                      <div class="gt-content">
                        <h4>{{ __('about.why.items.1.title') }}</h4>
                        <span>{{ __('about.why.items.1.desc') }}</span>
                      </div>
                    </li>
                    <li>
                      <span class="gt-circle-box"></span>
                      <div class="gt-content">
                        <h4>{{ __('about.why.items.2.title') }}</h4>
                        <span>{{ __('about.why.items.2.desc') }}</span>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="gt-about-image agn-choose-5-img">
                  <div class="crm-imagewow wow fadeInRight" data-wow-delay=".3s">
                    <img src="{{ asset('assets/client/img/new-add/crm-img.avif') }}" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Automation -->
      <section class="gt-feature-section-3 fix section-padding pt-0">
        <div class="gt-feature-focus-wrapper section-padding">
          <div class="container">
            <div class="row g-4">
              <div class="col-lg-6">
                <div class="gt-feature-image">
                  <img src="{{ asset('assets/client/img/home-3/feature-focus.avif') }}" alt="img" class="appear_left">
                  <div class="bg-shape">
                    <img src="{{ asset('assets/client/img/home-3/focus-bg.avif') }}" alt="img">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="gt-feature-content">
                  <div class="gt-section-title style-3 mb-0">
                    <h6 class="text-white tt-capitalize wow fadeInUp">{{ __('about.automation.badge') }}</h6>
                    <h2 class="text-white char-animation">
                      {{ __('about.automation.title') }}
                    </h2>
                  </div>
                  <div class="gt-counter-items">
                    <div class="gt-counter wow fadeInUp" data-wow-delay=".3s">
                      <h2>
                        <span class="gt-count">{{ __('about.automation.metric1_value') }}</span> %
                      </h2>
                      <p>{{ __('about.automation.metric1_desc') }}</p>
                    </div>
                    <div class="gt-counter wow fadeInUp" data-wow-delay=".5s">
                      <h2>
                        <span class="gt-count">{{ __('about.automation.metric2_value') }}</span> %
                      </h2>
                      <p>{{ __('about.automation.metric2_desc') }}</p>
                    </div>
                  </div>
                  <p class="text text-white wow fadeInUp" data-wow-delay=".7s">
                    {{ __('about.automation.desc') }}
                  </p>
                  <div class="gt-btn-all wow fadeInUp" data-wow-delay=".9s">

            <a  href="https://app.cloakinghouse.com/admin/signin"  target="_blank" class="gt-theme-btn style-3 bg-border" aria-label="{{ __('index.a11y.sign_in_to', ['company'=>$settings->company_name]) }}">
              {{ __('index.cta.sign_in') }}
            </a>
            <a href="https://www.youtube.com/watch?v=cYyA8MzsdCc" class="gt-theme-btn style-3 bg-theme" aria-label="{{ __('index.cta.watch_demo', ['company'=>$settings->company_name]) }}">
              {{ __('index.cta.watch_demo') }}
            </a>   </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Web App / Integrations -->
      <section class="gt-web-app-section fix section-padding section-bg-4">
        <div class="container">
          <div class="gt-web-app-wrapper">
            <div class="row g-4">
              <div class="col-lg-7">
                <div class="gt-web-app-content">
                  <div class="gt-section-title style-3 mb-0">
                    <h6 class="wow fadeInUp tt-capitalize">{{ __('about.webapp.badge') }}</h6>
                    <h2 class="char-animation">
                      {{ __('about.webapp.title') }}
                    </h2>
                  </div>
                  <p class="web-text wow fadeInUp" data-wow-delay=".3s">
                    {{ __('about.webapp.desc') }}
                  </p>
                  <div class="gt-client-box-items top_view_2 item-hover">
                    <p>{{ __('about.webapp.quote') }}</p>
                    <div class="gt-info">
                      <img src="{{ asset('assets/client/img/home-3/news/info.avif') }}" alt="img">
                      <span><b>{{ __('about.webapp.quote_by') }}</b></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-5">
                <div class="gt-web-app-image agn-choose-5-img">
                  <div class="web-app wow fadeInRight" data-wow-delay=".3s">
                    <img src="{{ asset('assets/client/img/new-add/web-app.avif') }}" alt="img">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- News / Insights -->
      <section class="gt-news-section-4 fix section-padding">
        <div class="container">
          <div class="gt-news-wrapper-4">
            <div class="row g-4">
              <div class="col-lg-5">
                <div class="gt-news-left">
                  <div class="gt-section-title style-3 mb-0">
                    <h6 class="wow fadeInUp tt-capitalize">{{ __('about.news.badge', ['company' => $settings->company_name]) }}</h6>
                    <h2>{{ __('about.news.title') }}</h2>
                  </div>
                  <p class="gt-news-text wow fadeInUp" data-wow-delay=".3s">
                    {{ __('about.news.desc', ['company' => $settings->company_name]) }}
                  </p>
                  <a href="{{ url('news') }}" class="gt-theme-btn style-4 wow fadeInUp" data-wow-delay=".5s">
                    {{ __('about.news.cta') }}
                  </a>
                </div>
              </div>
              <div class="col-lg-7">
                <!-- your existing static news cards remain -->
                <div class="row g-4">
                  <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="gt-news-box-items-3 style-3">
                      <div class="gt-thumb">
                        <img src="{{ asset('assets/client/img/home-4/news/news-01.jpg') }}" alt="Landing page speed best practices for cloaking and reviewer simulation">
                        <img src="{{ asset('assets/client/img/home-4/news/news-01.jpg') }}" alt="How load speed impacts approval rates and ROAS">
                      </div>
                      <div class="gt-content">
                        <ul>
                          <li>Jun 28, 2025</li>
                          <li>5 min read</li>
                        </ul>
                        <h4>
                          <a href="news-details.html">Landing-Page Speed: How It Impacts Cloaking Approval Rates & ROAS</a>
                        </h4>
                        <span>
                          <img src="{{ asset('assets/client/img/home-3/news/info.avif') }}" alt="Author avatar">
                          {{ $settings->company_name }} Admin
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="gt-news-box-items-3 style-3">
                      <div class="gt-thumb">
                        <img src="{{ asset('assets/client/img/home-4/news/news-02.jpg') }}" alt="Dashboard analytics for cloaking pass/fail decisions and traffic quality">
                        <img src="{{ asset('assets/client/img/home-4/news/news-02.jpg') }}" alt="Reading logs, ASN/ISP flags, and conversion trails">
                      </div>
                      <div class="gt-content">
                        <ul>
                          <li>Jun 28, 2025</li>
                          <li>6 min read</li>
                        </ul>
                        <h4>
                          <a href="news-details.html">Reading Cloaking Logs: Pass/Fail Reasons, ASN/ISP Flags & Conversion Trails</a>
                        </h4>
                        <span>
                          <img src="{{ asset('assets/client/img/home-3/news/info.avif') }}" alt="Author avatar">
                          {{ $settings->company_name }} Admin
                        </span>
                      </div>
                    </div>
                  </div>
                </div> <!-- /row -->
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /News -->

    </div>
  </div>

  @include('client.layouts.footer')

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const el = document.getElementById("logo-text");
      if (el) {
        let name = el.textContent.trim().replace(/Ads/i, '').trim();
        name = name.replace(/cloaking/i, m => `<span style="color: rgb(160,234,113);">${m}</span>`);
        el.innerHTML = `<span style="color:#202124;">${name}</span>`;
      }
      window.addEventListener("load", function() {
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
