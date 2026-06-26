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
    $company   = $settings->company_name;
    $meta      = __('policy.meta');
    $title     = __($meta['title'] ?? 'Privacy Policy — :company', ['company' => $company]);
    $desc      = __($meta['description'] ?? '', ['company' => $company]);
    $keywords  = __($meta['keywords'] ?? '', ['company_lc' => strtolower($company)]);
    $ogTitle   = __($meta['og_title'] ?? 'Privacy Policy — :company', ['company' => $company]);
    $ogDesc    = __($meta['og_description'] ?? '', []);
    $ogLocale  = $meta['og_locale'] ?? 'en_US';
    $twTitle   = __($meta['twitter_title'] ?? 'Privacy Policy — :company', ['company' => $company]);
    $twDesc    = __($meta['twitter_description'] ?? '', []);
  @endphp

  <!-- Indexing -->
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1" />
  <meta name="author" content="{{ $company }}" />

  <!-- ======== Primary SEO ============ -->

  <title>Privacy Policy | Data Protection & User Information Practices</title>
<meta name="description" content="Read our Privacy Policy to learn how we collect, use, and protect your data. Understand your rights, security measures, and how we handle cookies, analytics, and account information.">

  <meta name="keywords" content="{{ $keywords }}" />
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


  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $twTitle }}" />
  <meta name="twitter:description" content="{{ $twDesc }}" />
  <meta name="twitter:image" content="https://www.bestcloaking.com/assets/client/img/favicon-48x48.png" />

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml" />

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
    {{-- Optional lightweight RTL fixes --}}
    <style>
      body{direction:rtl;text-align:right;}
      .gt-breadcrumb-items i{transform:scaleX(-1);}
      .text-start{ text-align:right !important;}
      .text-end{ text-align:left !important;}
    </style>
  @endif


</head>
<body>

  @include('client.layouts.header')

  @php
    $crumb = __('policy.breadcrumb');
  @endphp

  <!-- Breadcrumb -->
  <div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
    <div class="container">
      <div class="gt-page-heading">
        <div class="gt-breadcrumb-sub-title">
          <h1 class="wow fadeInUp" data-wow-delay=".2s">{!! $crumb['title_html'] ?? 'Privacy <span>Policy</span>' !!}</h1>
          <p class="service-kicker mt-2 wow fadeInUp" data-wow-delay=".3s">{{ $crumb['kicker'] ?? '' }}</p>
        </div>
        <ul class="gt-breadcrumb-items wow fadeInUp" data-wow-delay=".4s">
          <li><a href="{{ url('/') }}">{{ $crumb['home'] ?? 'Home' }}</a></li>
          <li><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></li>
          <li>{{ $crumb['current'] ?? 'Privacy Policy' }}</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Privacy Policy -->
  @php
    $doc = __('policy.doc');
    $sections = $doc['sections'] ?? [];
    // safe coercion to prevent foreach on non-array
    $sections = is_array($sections) ? $sections : [];
  @endphp

  <section class="gt-faq-section fix section-padding section-bg-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <article class="legal-doc">
            <p class="mb-2"><strong>{{ $doc['effective_prefix'] ?? 'Effective date:' }}</strong> {{ date('F j, Y') }}</p>
            <p class="mb-4">
              {!! __($doc['intro_html'] ?? '', [
                'company'   => $company,
                'terms_url' => url('/terms'),
              ]) !!}
            </p>

            @foreach($sections as $s)
              <h3 id="{{ $s['id'] ?? '' }}">{{ $s['title'] ?? '' }}</h3>

              @if(!empty($s['body']))
                <p class="mb-4">{!! $s['body'] !!}</p>
              @endif

              @if(!empty($s['body_html']))
                <p class="mb-4">{!! __($s['body_html'], [
                  'email'   => $settings->contact_email,
                  'address' => !empty($settings->company_address) ? '&nbsp;|&nbsp; '.e($settings->company_address) : ''
                ]) !!}</p>
              @endif

              @php
                $list = $s['list'] ?? [];
                $list = is_array($list) ? $list : [];
              @endphp
              @if(!empty($list))
                <ul class="mb-4">
                  @foreach($list as $item)
                    <li>{!! $item !!}</li>
                  @endforeach
                </ul>
              @endif

              @if(!empty($s['after']))
                <p class="mb-4">{!! __($s['after'], ['email' => $settings->contact_email]) !!}</p>
              @endif
            @endforeach
          </article>
        </div>
      </div>
    </div>
  </section>

  @include('client.layouts.footer')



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
