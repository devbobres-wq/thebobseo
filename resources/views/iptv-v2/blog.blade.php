@extends('iptv-v2.main')

@section('header')
    {{-- ****************** SEO: page-unique metadata ****************** --}}
    <title>{{ config('app.name') }} — @lang('index.blog') | IPTV Tips, Setup Guides & Troubleshooting</title>
    <meta name="description" content="Read {{ config('app.name') }}’s IPTV blog: setup guides for Firestick, MAG, Android & iOS; troubleshooting buffering/black screen; and tips to get the best streaming quality." />

    {{-- Canonical ensures one authoritative URL for this page --}}
    <link rel="canonical" href="{{ url()->current() }}"/>

    {{-- Robots: index only on production --}}
    @if(app()->environment('production'))
        <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
    @else
        <meta name="robots" content="noindex,nofollow">
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ config('app.name') }} — IPTV Blog">
    <meta property="og:description" content="Setup guides, how-tos, and troubleshooting tips for a smooth IPTV experience.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('iptv-v2/images/iptv_vods_library.jpg') }}">
    <meta property="og:image:alt" content="{{ config('app.name') }} IPTV Blog">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name') }} — IPTV Blog">
    <meta name="twitter:description" content="Setup guides, how-tos, and troubleshooting tips for IPTV.">
    <meta name="twitter:image" content="{{ asset('iptv-v2/images/iptv_vods_library.jpg') }}">

    {{-- Hreflang alternates --}}
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @foreach(['en','de','fr','es','nl'] as $lang)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
    @endforeach

    {{-- ************** Structured Data (JSON-LD) ************** --}}
    {{-- Blog container --}}
    <script type="application/ld+json">
    {
      "@context":"https://schema.org",
      "@type":"Blog",
      "name":"{{ config('app.name') }} Blog",
      "url":"{{ url()->current() }}",
      "publisher":{
        "@type":"Organization",
        "name":"{{ config('app.name') }}",
        "url":"{{ config('app.url') }}",
        "logo":{"@type":"ImageObject","url":"{{ asset('iptv-v2/images/logo.png') }}"}
      },
      "inLanguage":"{{ app()->getLocale() }}"
    }
    </script>

    {{-- Blog list as ItemList (previews) --}}
    <script type="application/ld+json">
    {
      "@context":"https://schema.org",
      "@type":"ItemList",
      "itemListElement":[
        {
          "@type":"ListItem","position":1,
          "item":{"@type":"BlogPosting","headline":"Discover the Ultimate IPTV Experience with Us!","url":"{{ url('/setup-guide/why_us') }}","datePublished":"2020-11-30","image":"{{ asset('iptv-v2/images/iptv_vods_library.jpg') }}"}
        },
        {
          "@type":"ListItem","position":2,
          "item":{"@type":"BlogPosting","headline":"Troubleshooting: Buffering / Freezing — How to Fix","url":"{{ url('/troubleshooting/Buffering_Freezing_Issue') }}","datePublished":"2020-11-30","image":"{{ asset('iptv-v2/images/Troubleshooting.jpg') }}"}
        },
        {
          "@type":"ListItem","position":3,
          "item":{"@type":"BlogPosting","headline":"How to Install IPTV on Android Box / Nvidia Shield","url":"{{ url('/setup-guide/how_to_install_iptv_on_android') }}","datePublished":"2020-11-30","image":"{{ asset('iptv-v2/images/blog/nvidia-shield-family-image-1200x630.jpg') }}"}
        }
      ]
    }
    </script>

    {{-- Breadcrumbs --}}
    <script type="application/ld+json">
    {
      "@context":"https://schema.org",
      "@type":"BreadcrumbList",
      "itemListElement":[
        {"@type":"ListItem","position":1,"name":"Home","item":"{{ url('/') }}"},
        {"@type":"ListItem","position":2,"name":"Blog","item":"{{ url()->current() }}"}
      ]
    }
    </script>
@endsection

@section('content')

<style>
  header.page-header { padding:48px 0; background:#000; color:#fff; }
  header.page-header h1 { margin:0; font-size:2rem; }
  .news-box figure img{ width:100%; height:auto; border-radius:12px; }
  .news-box .content.overlap{ padding-top:12px; }
  .sidebar .badge{ margin:4px 6px 0 0; }
  @media (max-width: 991px){ main.page-main{ margin-top:24px !important; } }
</style>

{{-- ======= NAV (with simplified SVG paths to avoid "Expected number" errors) ======= --}}
<nav class="mobile-menu" aria-label="Mobile">
  <div class="inner">
    <div class="site-menu">
      <ul>
        <li><a href="/support">@lang('index.home')</a></li>
        <li><a href="/reseller">@lang('index.reseller')</a></li>
        <li><a href="/blog" aria-current="page">@lang('index.blog')</a></li>
        <li><a href="/tickets">@lang('index.tickets')</a></li>
        <li><a href="/contact">@lang('index.contact')</a></li>
        <li><a href="/about">@lang('index.about')</a></li>
      </ul>
    </div>
  </div>
</nav>

<nav class="navbar" aria-label="Primary">
  <div class="logo">
    <a href="/support" aria-label="{{ config('app.name') }} home">
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service" loading="lazy">
    </a>
  </div>
  <div class="site-menu">
    <ul>
      <li><a href="/support">@lang('index.home')</a></li>
      <li><a href="/reseller">@lang('index.reseller')</a></li>
      <li><a href="/blog" aria-current="page">@lang('index.blog')</a></li>
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about">@lang('index.about')</a></li>
    </ul>
  </div>
  <div class="hamburger-menu" aria-hidden="true">
    <button class="hamburger" aria-label="Open menu">
      <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-hidden="true">
        <path class="line line1" d="M20 29 H80"></path>
        <path class="line line2" d="M20 50 H80"></path>
        <path class="line line3" d="M20 71 H80"></path>
      </svg>
    </button>
  </div>
  <div class="user-menu"></div>
</nav>

<section class="search-box">
  <div class="container">
    <h6>@lang('index.search_placeholder', ['default' => 'Type movie or TV show name to find it'])</h6>
    <ul aria-label="Popular searches">
      <li><a href="#">Pulp Function</a></li>
      <li><a href="#">Henry Porter</a></li>
      <li><a href="#">The Racer</a></li>
    </ul>
  </div>
</section>

<header class="page-header">
  <div class="container">
    {{-- Single H1 for page --}}
    <h1>@lang('index.blog')</h1>
  </div>
</header>

<main class="page-main" style="margin-top:32px;">
  <section class="content-section" aria-labelledby="blog-listing">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">

          <div class="btn-group" role="group" aria-label="Quick links" style="width:100%; margin:0 0 25px;">
            <a style="background:#525252;" href="/support" class="btn btn-dark btn-lg">
              <i class="fas fa-home" aria-hidden="true"></i> @lang('index.home')
            </a>
            <a style="background:black;color:white;" href="/support#pricing-tab-content" class="btn btn-light btn-lg">
              <i class="fas fa-money-check" aria-hidden="true"></i> @lang('index.offers')
            </a>
          </div>

          {{-- ======= Post 1 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/iptv_vods_library.jpg') }}"
                   alt="Discover the Ultimate IPTV Experience with Us"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/why_us" itemprop="url">BLOG: Discover the Ultimate IPTV Experience with Us!</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 2 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/Troubleshooting.jpg') }}"
                   alt="Troubleshooting Buffering/Freezing Issue — How to Fix"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/troubleshooting/Buffering_Freezing_Issue" itemprop="url">Troubleshooting: Buffering Freezing Issue — How To Fix</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 3 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/nvidia-shield-family-image-1200x630.jpg') }}"
                   alt="Install IPTV on Android Box or Nvidia Shield"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_android" itemprop="url">BLOG: How to Install IPTV on Android Box/Nvidia Shield?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 4 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/cd.png') }}"
                   alt="How to Install IPTV on Smart STB"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_smart-stb" itemprop="url">BLOG: How to Install IPTV on Smart STB?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 5 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/Troubleshooting.jpg') }}"
                   alt="Troubleshooting Playback Error — How To Fix"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/troubleshooting/Playback_Error_how_to_fix" itemprop="url">Troubleshooting: Playback Error — How To Fix</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 6 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/1200x582.jpg') }}"
                   alt="How to Install IPTV on MAG Device"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_mag" itemprop="url">BLOG: How to Install IPTV on MAG DEVICE?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 7 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/51sP5JIwQiL._AC_UF1000,1000_QL80_.jpg') }}"
                   alt="How to Install IPTV on Formuler Z"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_formulerz" itemprop="url">BLOG: How to Install IPTV on FORMULERZ?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 8 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/1_BBW-lLXGQqJWyNJwQYBqnA.jpg') }}"
                   alt="How to Install IPTV on Firestick"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_firestick" itemprop="url">BLOG: How to Install IPTV on FIRESTICK?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 9 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/Troubleshooting.jpg') }}"
                   alt="List of ISPs Blocking IPTV Service"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/troubleshooting/List_of_ISPs_Blocking_IPTV_Service" itemprop="url">Troubleshooting: List of ISPs Blocking IPTV Service</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 10 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/DM920-UHD-4K-SSD-800x445.png') }}"
                   alt="Install IPTV on Enigma2 with XtreamTV plugin"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_enigma2" itemprop="url">BLOG: How to Install IPTV on ENIGMA2 using XtreamTV Plugin?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 11 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/blog/ios-vs-android-users.jpg') }}"
                   alt="Install IPTV on Android/iOS Phone & Tablet"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/setup-guide/how_to_install_iptv_on_android-ios" itemprop="url">BLOG: How to Install IPTV on PHONE (ANDROID/IOS) & TAB?</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

          {{-- ======= Post 12 ======= --}}
          <article class="news-box" itemscope itemtype="https://schema.org/BlogPosting">
            <figure>
              <img src="{{ asset('iptv-v2/images/Troubleshooting.jpg') }}"
                   alt="Troubleshooting Black Screen — How To Fix"
                   loading="lazy" itemprop="image">
            </figure>
            <div class="content overlap">
              <small><time datetime="2020-11-30" itemprop="datePublished">30 November, 2020</time></small>
              <h3 itemprop="headline">
                <a href="/troubleshooting/Blank_Screen_How_To_Fix-ios" itemprop="url">Troubleshooting: Black Screen — How To Fix</a>
              </h3>
              <div class="author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                <img src="{{ asset('iptv-v2/images/avatar.jpg') }}" alt="Author: Sami Jeoms" loading="lazy">
                <span>by <b itemprop="name">Sami Jeoms</b></span>
              </div>
            </div>
          </article>

        </div>

        {{-- ======= Sidebar ======= --}}
        <div class="col-lg-4">
          <aside class="sidebar" aria-label="Sidebar">
            <div class="widget">
              <h6 class="widget-title">Links</h6>
              <ul class="categories">
                <li><a href="/support">Home</a></li>
                <li><a href="/playlist">Full Playlist</a></li>
                <li><a href="/channels">Channels</a></li>
                <li><a href="/series">Series</a></li>
                <li><a href="/movies">Movies</a></li>
                <li><a href="/contact">Contact</a></li>
              </ul>
            </div>

            <div class="widget">
              <h6 class="widget-title">Devices & Apps</h6>
              <ul class="side-gallery">
                <a href="#" class="badge badge-primary" title="Nvidia Shield">Nvidia Shield</a>
                <a href="#" class="badge badge-light" title="Smart STB">Smart STB</a>
                <a href="#" class="badge badge-success" title="MAG">MAG</a>
                <a href="#" class="badge badge-danger" title="Formuler">Formuler</a>
                <a href="#" class="badge badge-warning" title="Firestick">Firestick</a>
                <a href="#" class="badge badge-info" title="Enigma2">Enigma2</a>
                <a href="#" class="badge badge-secondary" title="Android/iOS">Android/iOS</a>
                <a href="#" class="badge badge-dark" title="Smart TV">Smart TV</a>
                <a href="#" class="badge badge-primary" title="IPTV Smarters">IPTV Smarters</a>
                <a href="#" class="badge badge-light" title="Smart IPTV">Smart IPTV</a>
                <a href="#" class="badge badge-success" title="SS IPTV">SS IPTV</a>
                <a href="#" class="badge badge-danger" title="GSE IPTV">GSE IPTV</a>
                <a href="#" class="badge badge-warning" title="NETIPTV">NETIPTV</a>
                <a href="#" class="badge badge-info" title="Xtream">Xtream</a>
                <a href="#" class="badge badge-secondary" title="SmartOne">SmartOne</a>
                <a href="#" class="badge badge-dark" title="SETIPTV">SETIPTV</a>
              </ul>
            </div>

            <div class="widget">
              <h6 class="widget-title">Tags</h6>
              <ul class="side-gallery">
                <a href="#iptv-service" class="badge badge-light" title="IPTV service">IPTV service</a>
                <a href="#best-iptv-provider" class="badge badge-light" title="Best IPTV provider">Best IPTV provider</a>
                <a href="#IPTV-channels" class="badge badge-light" title="IPTV channels">IPTV channels</a>
                <a href="#IPTV-subscription" class="badge badge-light" title="IPTV subscription">IPTV subscription</a>
                <a href="#IPTV-streaming" class="badge badge-light" title="IPTV streaming">IPTV streaming</a>
                <a href="#IPTV-package" class="badge badge-light" title="IPTV package">IPTV package</a>
                <a href="#IPTV-setup" class="badge badge-light" title="IPTV setup">IPTV setup</a>
                <a href="#IPTV-app" class="badge badge-light" title="IPTV app">IPTV app</a>
                <a href="#IPTV-channels-list" class="badge badge-light" title="IPTV channels list">IPTV channels list</a>
                <a href="#IPTV-subscription-plans" class="badge badge-light" title="IPTV subscription plans">IPTV subscription plans</a>
                <a href="#IPTV-on-demand" class="badge badge-light" title="IPTV on-demand">IPTV on-demand</a>
                <a href="#IPTV-box" class="badge badge-light" title="IPTV box">IPTV box</a>
                <a href="#IPTV-local-channels" class="badge badge-light" title="IPTV local channels">IPTV local channels</a>
                <a href="#IPTV-24-7-support" class="badge badge-light" title="IPTV 24/7 support">IPTV 24/7 support</a>
                <a href="#IPTV-live-sports" class="badge badge-light" title="IPTV live sports">IPTV live sports</a>
                <a href="#IPTV-smart-tv" class="badge badge-light" title="IPTV smart TV">IPTV smart TV</a>
                <a href="#IPTV-firestick" class="badge badge-light" title="IPTV Firestick">IPTV Firestick</a>
              </ul>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </section>
</main>

@endsection
