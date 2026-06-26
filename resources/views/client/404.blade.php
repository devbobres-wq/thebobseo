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

  <!-- 404 pages should not be indexed -->
  <meta name="robots" content="noindex, nofollow">
  <meta name="author" content="{{ $settings->company_name }}">

  <!-- ======== Primary SEO ============ -->
  <title>Page Not Found (404) — {{ $settings->company_name }}</title>
  <meta name="description" content="The page you’re looking for doesn’t exist. Return home, open your dashboard, or contact {{ $settings->company_name }} support.">

  <!-- Canonical (optional for 404, safe to set to home) -->
  <link rel="canonical" href="{{ url('/') }}">

  <!-- Favicons -->
  <link rel="icon" href="{{ asset('assets/client/img/favicon.svg') }}" type="image/svg+xml">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/client/img/apple-touch-icon.avif') }}">
  <link rel="icon" sizes="32x32" href="{{ asset('assets/client/img/favicon-32x32.avif') }}">
  <link rel="icon" sizes="16x16" href="{{ asset('assets/client/img/favicon-16x16.avif') }}">
  <meta name="theme-color" content="#0b1220">

  <!-- ======= CSS (same stack as other pages) ======= -->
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
    /* High-contrast 404 styling */
    .error-wrapper { text-align:center; }
    .error-title { color:#0b1220; font-weight:800; }
    .error-text { color:#475569; }
    .error-actions .gt-theme-btn { margin: .25rem .35rem; }
    .gt-breadcrumb-wrapper h1 span{color:#22c55e;}
  </style>


</head>
<body>




  @include('client.layouts.header')
        <div id="smooth-wrapper">
            <div id="smooth-content">
                 <!-- Gt Breadcrumb Section Start -->
 <!-- Breadcrumb -->
<div class="gt-breadcrumb-wrapper bg-cover" style="background-image: url('https://www.bestcloaking.com/assets/client/img/breadcrumb-bg.jpg') !important;">
  <div class="container">
    <div class="gt-page-heading">
      <div class="gt-breadcrumb-sub-title">
        <h1 class="wow fadeInUp" data-wow-delay=".2s">Page <span>Not Found</span></h1>
        <p class="service-kicker text-white-50 mt-2 wow fadeInUp" data-wow-delay=".3s">We couldn’t find the page you requested.</p>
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
        <li>404</li>
      </ul>
    </div>
  </div>
</div>

         <!-- GT Error Section Start -->
        <section class="gt-error-section section-padding fix">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="gt-error-items">
                            <div class="gt-error-image wow fadeInUp" data-wow-delay=".3s">
                                <img src="{{ asset('assets/client/img/inner/404.avif') }}" alt="img">
                            </div>
                            <h2 class="wow fadeInUp" data-wow-delay=".5s">
                              Oops! Page Not Written Yet
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                               Looks like this page hasn’t been written yet. Our AI writers are probably drafting it now. In the meantime, return to the homepage or explore our other smart content services.
                            </p>
                            <a href="index.html" class="gt-theme-btn wow fadeInUp" data-wow-delay=".5s">
                                BACK TO HOME
                            </a>
                        </div>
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

<script>
  // Optional brand highlight (same behavior as other pages)
  document.addEventListener("DOMContentLoaded", function() {
    const el = document.getElementById("logo-text");
    if (el) {
      let name = el.textContent.trim().replace(/Ads/i, '').trim();
      name = name.replace(/cloaking/i, m => `<span style="color: rgb(34,197,94);">${m}</span>`);
      el.innerHTML = `<span style="color:#0b1220;">${name}</span>`;
    }

    // Hide preloader after page load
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
