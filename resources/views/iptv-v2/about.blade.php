@extends('iptv-v2.main')

@section('header')
    {{-- ************** SEO: Unique title & description for About page ************** --}}
    <title>About {{ config('app.name') }} — Premium IPTV Provider (2025/2026)</title>
    <meta name="description" content="Learn about {{ config('app.name') }}, a reliable IPTV provider with 210K+ live TV channels & VOD, fast support, and global coverage. Meet the team, our mission, and what makes our IPTV service different." />

    {{-- Canonical enforces a single URL for this page --}}
    <link rel="canonical" href="{{ url()->current() }}"/>

    {{-- Robots: allow indexing only in production --}}
    @if(app()->environment('production'))
        <meta name="robots" content="index,follow">
    @else
        <meta name="robots" content="noindex,nofollow">
    @endif

    {{-- Open Graph (Facebook/WhatsApp/LinkedIn) --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="About {{ config('app.name') }} — Premium IPTV Provider">
    <meta property="og:description" content="Reliable IPTV with 210K+ channels & VOD, 24/7 support, and global availability.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('iptv-v2/images/who_we_are.jpg') }}">
    <meta property="og:image:alt" content="About {{ config('app.name') }} IPTV Service">
    <meta property="og:locale" content="{{ app()->getLocale() }}">

    {{-- Twitter Card (use only one card type) --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="About {{ config('app.name') }} — Premium IPTV Provider">
    <meta name="twitter:description" content="Learn about our IPTV mission, features, and support.">
    <meta name="twitter:image" content="{{ asset('iptv-v2/images/who_we_are.jpg') }}">

    {{-- Hreflang alternates (help Google serve language-specific version) --}}
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @foreach(['en','de','fr','es','nl'] as $lang)
        <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
    @endforeach

    {{-- ************** Structured Data (JSON-LD) ************** --}}
    {{-- AboutPage + Organization + Breadcrumbs. No comments, no trailing commas. --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AboutPage",
      "name": "About {{ config('app.name') }}",
      "url": "{{ url()->current() }}",
      "description": "About {{ config('app.name') }}, a premium IPTV provider with global channels and VOD.",
      "isPartOf": {
        "@type": "WebSite",
        "name": "{{ config('app.name') }}",
        "url": "{{ config('app.url') }}"
      },
      "primaryImageOfPage": {
        "@type": "ImageObject",
        "url": "{{ asset('iptv-v2/images/who_we_are.jpg') }}"
      }
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "{{ config('app.name') }}",
      "url": "{{ config('app.url') }}",
      "logo": "{{ asset('iptv-v2/images/logo.png') }}",
      "areaServed": "Global",
      "sameAs": [
        "{{ config('app.url') }}"
      ],
      "contactPoint": [{
        "@type": "ContactPoint",
        "contactType": "customer support",
        "availableLanguage": ["en","de","fr","es","nl"]
      }]
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ url('/') }}"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "About",
          "item": "{{ url()->current() }}"
        }
      ]
    }
    </script>
@endsection

@section('content')

<style>
  /* Minor a11y/spacing polish; safe to keep local to this page */
  header.page-header { padding: 48px 0; background:#000; color:#fff; }
  header.page-header h1 { margin:0; font-size: 2rem; }
  .icon-box figure img { height:48px; width:48px; object-fit:contain; }
  .member-box .image { width:100%; height:auto; border-radius:12px; }
  .category-image img{ width:100%; height:auto; border-radius:12px; }
  /* Ensure main content starts without huge offset on small screens */
  @media (max-width: 991px){ main.page-main { margin-top: 24px !important; } }
</style>

{{-- ========= NAV & HEADER remain as in your theme ========= --}}
<nav class="mobile-menu" aria-label="Mobile">
  <div class="inner">
    <div class="site-menu">
      <ul>
        <li><a href="/support">@lang('index.home')</a></li>
        <li><a href="/reseller">@lang('index.reseller')</a></li>
        <li><a href="/blog">@lang('index.blog')</a></li>
        <li><a href="/tickets">@lang('index.tickets')</a></li>
        <li><a href="/contact">@lang('index.contact')</a></li>
        <li><a href="/about" aria-current="page">@lang('index.about')</a></li>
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
      <li><a href="/blog">@lang('index.blog')</a></li>
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about" aria-current="page">@lang('index.about')</a></li>
    </ul>
  </div>
  <div class="hamburger-menu" aria-hidden="true">
    <button class="hamburger" aria-label="Open menu">
      <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-hidden="true">
        <path class="line line1" d="M20,29 H80"></path>
        <path class="line line2" d="M20,50 H80"></path>
        <path class="line line3" d="M20,71 H80"></path>
      </svg>
    </button>
  </div>
</nav>

<header class="page-header">
  <div class="container">
    {{-- Use a single H1 for the page (SEO best practice) --}}
    <h1>@lang('index.about')</h1>
  </div>
</header>

{{-- ========= MAIN CONTENT (SEO-optimized) ========= --}}
<main class="page-main" style="margin-top: 32px;">
  {{-- Intro / CTA bread-crumb like buttons help internal linking --}}
  <section class="content-section" aria-labelledby="about-intro">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="section-title text-center">
            <div class="btn-group" role="group" aria-label="Quick links" style="width:100%; margin:0 0 24px;">
              <a style="background:#525252;" href="/support" class="btn btn-dark btn-lg">
                <i class="fas fa-home" aria-hidden="true"></i> @lang('index.home')
              </a>
              <a style="background:black;color:white;" href="/support#pricing-tab-content" class="btn btn-light btn-lg">
                <i class="fas fa-money-check" aria-hidden="true"></i> @lang('index.offers')
              </a>
            </div>
            <h2 id="about-intro">@lang('index.about_who_we_are')</h2>
            <p>{{ config('app.name') }} @lang('index.about_who_we_are_desc')</p>
          </div>
        </div>

        {{-- Differentiators / Value props --}}
        <div class="col-md-6">
          <div class="icon-box">
            <figure>
              <img src="{{ asset('iptv-v2/images/icon01.png') }}" alt="@lang('index.about_m1')" loading="lazy">
            </figure>
            <h5>@lang('index.about_m1')</h5>
            <p>@lang('index.about_m1_desc')</p>
          </div>
        </div>

        <div class="col-md-6">
          <div class="icon-box">
            <figure>
              <img src="{{ asset('iptv-v2/images/icon02.png') }}" alt="@lang('index.about_m2')" loading="lazy">
            </figure>
            <h5>@lang('index.about_m2')</h5>
            <p>@lang('index.about_m2_desc')</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Features + explainer video (kept; SEO: add descriptive alt and caption text) --}}
  <section class="content-section" aria-labelledby="about-features">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="section-title">
            <h2 id="about-features">@lang('index.about_features')</h2>
          </div>
        </div>

        <div class="col-lg-12 col-sm-12">
          <div class="category-thumb">
            <figure class="category-image">
              <img
                src="{{ asset('iptv-v2/images/who_we_are.jpg') }}"
                alt="IPTV features overview: global live TV, VOD library, 4K/FHD streaming"
                loading="lazy">
            </figure>
            <div class="category-content">
              <div class="play-btn">
                {{-- data-url can be local MP4; main layout JS sets iframe src on click --}}
                <a id="play-video"
                   class="play-button"
                   data-url="{{ asset('iptv-v2/videos/who_we_are.mp4') }}"
                   data-toggle="modal"
                   data-target="#myModal"
                   title="Play overview video"
                   aria-label="Play overview video">+</a>
              </div>
              <small class="details">
                @lang('index.about_features_desc') <span>-</span> FHD/4K
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- VIDEO MODAL (unchanged logic; clean labels) --}}
    <div class="modal fade youtube-video" id="myModal" tabindex="-1" role="dialog" aria-labelledby="videoTitle" aria-hidden="true">
      <div class="modal-dialog" role="document" aria-describedby="videoTitle">
        <div class="modal-content">
          <div class="modal-body">
            <h2 id="videoTitle" class="sr-only">Overview video</h2>
            <div id="video-container" class="video-container">
              <iframe id="youtubevideo" src="" width="640" height="360" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen title="Overview video"></iframe>
            </div>
          </div>
          <div class="modal-footer" style="border:none;">
            <button type="button" id="close-video" class="btn btn-primary btn-sm btn-lg" data-dismiss="modal" aria-label="Close video">Close</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Team / Trust section: use names/roles; good for E-E-A-T --}}
  <section class="content-section" aria-labelledby="about-team">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="section-title text-center">
            <h6>@lang('index.about_team')</h6>
            <h2 id="about-team">@lang('index.about_team_desc')</h2>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="member-box">
            <figure>
              <img src="{{ asset('iptv-v2/images/owner2.jpg') }}" alt="Team member: Jesse O'neil — @lang('index.about_team_1')" class="image" loading="lazy">
              <figcaption><img src="{{ asset('iptv-v2/images/brand01.jpg') }}" alt="Company brand mark" loading="lazy"></figcaption>
            </figure>
            <h5>Jesse O'neil</h5>
            <small>@lang('index.about_team_1')</small>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="member-box">
            <figure>
              <img src="{{ asset('iptv-v2/images/owner0.jpg') }}" alt="Team member: Mary Goowes — @lang('index.about_team_2')" class="image" loading="lazy">
              <figcaption><img src="{{ asset('iptv-v2/images/brand01.jpg') }}" alt="Company brand mark" loading="lazy"></figcaption>
            </figure>
            <h5>Mary Goowes</h5>
            <small>@lang('index.about_team_2')</small>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="member-box">
            <figure>
              <img src="{{ asset('iptv-v2/images/owner3.jpg') }}" alt="Team member: Mark Klovska — @lang('index.about_team_3')" class="image" loading="lazy">
              <figcaption><img src="{{ asset('iptv-v2/images/brand01.jpg') }}" alt="Company brand mark" loading="lazy"></figcaption>
            </figure>
            <h5>Mark Klovska</h5>
            <small>@lang('index.about_team_3')</small>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Helpful internal links for crawlers & users --}}
  <section class="content-section" aria-label="Helpful links">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <p style="margin-bottom:0.75rem;">
            <a href="/setup-guide/how_to_install_iptv_on_firestick">@lang('index.intro_title_2')</a> •
            <a href="/faq">@lang('index.faq')</a> •
            <a href="/contact">@lang('index.contact')</a> •
            <a href="support/#pricing-tab-content">@lang('index.pricing_header')</a>
          </p>
        </div>
      </div>
    </div>
  </section>
</main>

@endsection
