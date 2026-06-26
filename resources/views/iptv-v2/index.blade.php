@extends('iptv-v2.main')

@section('header')
@php
  // Page-level SEO variables
  $pageTitle = config('app.name') . ' | Best IPTV Subscription Service Provider 2026 | +210k Live & VOD';
  $pageDesc  = 'Get access to +210k Live TV channels & VOD with fast, reliable IPTV. Secure checkout, 24/7 support, and easy setup on Smart TV, Firestick, Android, iOS, and more.';
  $pageImage = asset('iptv-v2/images/logo.png'); // replace with your 1200x630 OG image if you have one
  $canonical = url()->current();
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDesc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $pageImage }}">

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDesc }}">
<meta name="twitter:image" content="{{ $pageImage }}">

{{-- Optional: page-specific hreflang (leave global hreflang in layout if you added it) --}}
@push('rel-links')
  {{-- Example: prev/next could be pushed here if paginated --}}
@endpush

{{-- JSON-LD: WebSite with SearchAction --}}
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"WebSite",
  "name":"{{ config('app.name') }}",
  "url":"{{ config('app.url') ?? $canonical }}",
  "potentialAction":{
    "@type":"SearchAction",
    "target":"{{ url('/') }}?q={search_term_string}",
    "query-input":"required name=search_term_string"
  }
}
</script>

{{-- JSON-LD: Organization --}}
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Organization",
  "name":"{{ config('app.name') }}",
  "url":"{{ config('app.url') ?? $canonical }}",
  "logo":"{{ asset('iptv-v2/images/logo.png') }}"
}
</script>

{{-- JSON-LD: Product with three Offers (keep prices in sync with the pricing cards below) --}}
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Product",
  "name":"{{ config('app.name') }} IPTV Subscription",
  "image":["{{ $pageImage }}"],
  "description":"{{ $pageDesc }}",
  "brand":{"@type":"Brand","name":"{{ config('app.name') }}"},
  "offers":[
    {
      "@type":"Offer",
      "name":"12 Months Subscription",
      "price":"59.90",
      "priceCurrency":"EUR",
      "availability":"https://schema.org/InStock",
      "url":"{{ url('/product-details') }}?x=&name=Premuim%20Service%20-%2012%20Months%20Subscription&price=59.90&devices_item=1&duration_item_months=12"
    },
    {
      "@type":"Offer",
      "name":"6 Months Subscription",
      "price":"49.00",
      "priceCurrency":"EUR",
      "availability":"https://schema.org/InStock",
      "url":"{{ url('/product-details') }}?x=&name=Premuim%20Service%20-%206%20Months%20Subscription&price=49.00&devices_item=1&duration_item_months=6"
    },
    {
      "@type":"Offer",
      "name":"3 Months Subscription",
      "price":"48.99",
      "priceCurrency":"EUR",
      "availability":"https://schema.org/InStock",
      "url":"{{ url('/product-details') }}?x=&name=Premuim%20Service%20-%203%20Months%20Subscription&price=29.00&devices_item=1&duration_item_months=3"
    }
  ]
}
</script>

{{-- JSON-LD: FAQPage (built from your on-page FAQs) --}}
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"FAQPage",
  "mainEntity":[
    {"@type":"Question","name":"@lang('index.queston1')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse1')"}},
    {"@type":"Question","name":"@lang('index.queston2')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse2')"}},
    {"@type":"Question","name":"@lang('index.queston3')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse3')"}},
    {"@type":"Question","name":"@lang('index.queston4')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse4')"}},
    {"@type":"Question","name":"@lang('index.queston5')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse5')"}},
    {"@type":"Question","name":"@lang('index.queston6')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse6')"}},
    {"@type":"Question","name":"@lang('index.queston7')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.reponse7')"}}
  ]
}
</script>

{{-- Security & author (kept) --}}
<meta name="author" content="Degitalhub">
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">


<style>
  /* base look (you can style/animate as you like) */
  .spinner{
    position: fixed; inset: 0; background: rgba(0,0,0,.6);
    z-index: 9999; display: flex; align-items: center; justify-content: center;
    transition: opacity .25s ease, visibility .25s ease;
  }
  /* hide when body gets the loaded class */
  body.loaded .spinner{ opacity: 0; visibility: hidden; pointer-events: none; }
  /* No-JS fallback: if JS is blocked, hide spinner after 3s using CSS animation (optional) */
  @keyframes hideSpinnerFallback { to { opacity:0; visibility:hidden; } }
  .spinner.js-fallback { animation: hideSpinnerFallback .001s ease 3s forwards; }
</style>


@endsection

@section('content')
 

<nav class="mobile-menu" aria-label="Mobile">
  <div class="inner">
    <div class="site-menu">
      <ul>
        <li><a href="/support">@lang('index.home')</a></li>
        <li><a href="/playlist">@lang('index.playlist')</a></li>
        <li><a href="/reseller">@lang('index.reseller')</a></li> 
        <li><a href="/tickets">@lang('index.tickets')</a></li>
        <li><a href="/contact">@lang('index.contact')</a></li>
        <li><a href="/about">@lang('index.about')</a></li>
      </ul>
    </div>
  </div>
</nav>

<nav class="navbar" aria-label="Main">
  <div class="logo">
    <a href="/support">
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service"  loading="eager">
    </a>
  </div>
  <div class="site-menu">
    <ul>
      <li><a href="/support">@lang('index.home')</a></li>
        <li><a href="/playlist">@lang('index.playlist')</a></li>
      <li><a href="/reseller">@lang('index.reseller')</a></li> 
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about">@lang('index.about')</a></li>
    </ul>
  </div>
  <div class="hamburger-menu">
<button class="hamburger" aria-label="Menu">
  <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-hidden="true">
    <path d="M20 30H80" stroke="currentColor" stroke-width="6" stroke-linecap="round" fill="none"></path>
    <path d="M20 50H80" stroke="currentColor" stroke-width="6" stroke-linecap="round" fill="none"></path>
    <path d="M20 70H80" stroke="currentColor" stroke-width="6" stroke-linecap="round" fill="none"></path>
  </svg>
</button>
  </div>
</nav>

<section class="search-box">
  <div class="container">
    <h6>@lang('index.search_hint')</h6>
    <ul>
      <li><a href="#">Pulp Function</a></li>
      <li><a href="#">Henry Porter</a></li>
      <li><a href="#">The Racer</a></li>
    </ul>
  </div>
</section>

<header class="slider">
  <div class="main-slider">
    <div class="swiper-wrapper">
      {{-- Slide 1 (Primary H1 for SEO) --}}

    <div class="swiper-slide">
    <div class="slide-inner" data-background="https://media.gettyimages.com/id/2239196001/photo/valparaiso-chile-kosei-ogura-of-japan-takes-a-corner-kick-during-the-fifa-u-20-world-cup.jpg?s=612x612&w=0&k=20&c=37ztNJFrFCv7JEVDPRbWiK74Ns1xkZgDDG64_6cf_sA=" data-category="{{ config('app.name') }} @lang('index.world_cup_title')">
      <div class="container" data-swiper-parallax="200">
        <h6 class="tagline" title="@lang('index.live_wc_tagline')">@lang('index.live_wc_tagline')</h6>
        <h1 class="name" id="world-cup-heading" title="@lang('index.watch_match_title')">@lang('index.watch_match_title')</h1>
        
        <ul class="features" aria-label="@lang('index.features_label')">
          <li>
            <div class="rate">
              <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                <circle class="circle-chart__circle" stroke="#e91e63" stroke-width="2" stroke-dasharray="100,100" cx="15" cy="15" r="14"></circle>
              </svg>
              <b>100%</b> @lang('index.stable_server')
            </div>
          </li>
          <li><div class="hd" style="background: #e91e63; border-color: #e91e63;"><b>4K</b>@lang('index.sports')</div></li>
          <li><div class="tags">@lang('index.no_buffering')</div></li>
        </ul>
        
        <p class="description">@lang('index.wc_description')</p>
        <a href="#pricing-tab-content" class="play-btn" style="background: #e91e63;">@lang('index.purchase_now')</a>
      </div>
    </div>
</div>
      <div class="swiper-slide">
        <div class="slide-inner" data-background="{{ asset('iptv-v2/images/Summer_iptv_provider.jpg') }}" data-category="{{ config('app.name') }} Summer IPTV Provider - Enjoy Your Favorite Shows and Channels">
          <div class="container" data-swiper-parallax="200">
            <h6 class="tagline" title="@lang('index.intro_header_1')">@lang('index.intro_header_1')</h6>
            <h1 class="name" id="main-heading" title="@lang('index.intro_title_1')">@lang('index.intro_title_1')</h1>
            <ul class="features" aria-label="Key features">
              <li>
                <div class="rate">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>Free</b> @lang('index.intro_desc_1_a')
                </div>
              </li>
              <li><div class="hd"><b>4K</b>FHD</div></li>
              <li><div class="tags">@lang('index.intro_desc_1_b')</div></li>
            </ul>
            <p class="description">@lang('index.intro_desc_long_1')</p>
            <a href="#pricing-tab-content" class="play-btn">@lang('index.purchase_now')</a>
          </div>
        </div>
      </div>

      {{-- Slide 2 (use H2 to avoid multiple H1s) --}}
      <div class="swiper-slide">
        <div class="slide-inner bg-image" data-background="{{ asset('iptv-v2/images/sport_iptv_premium.jpg') }}" data-category="{{ config('app.name') }} Sport IPTV Provider - Enjoy Your Favorite Sport Channels">
          <div class="container" data-swiper-parallax="200">
            <h6 class="tagline" title="@lang('index.intro_header_2')">@lang('index.intro_header_2')</h6>
            <h2 class="name" title="@lang('index.intro_title_2')">@lang('index.intro_title_2')</h2>
            <ul class="features" aria-label="Key features">
              <li>
                <div class="rate">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>Free</b> @lang('index.intro_desc_2_a')
                </div>
              </li>
              <li><div class="hd"><b>4K</b>FHD</div></li>
              <li><div class="tags">@lang('index.intro_desc_2_b')</div></li>
            </ul>
            <p class="description">@lang('index.intro_desc_long_2')</p>
            <a href="#pricing-tab-content" class="play-btn">@lang('index.purchase_now')</a>
          </div>
        </div>
      </div>

      {{-- Slide 3 --}}
      <div class="swiper-slide">
        <div class="slide-inner bg-image" data-background="{{ asset('iptv-v2/images/IPTV_WITH_VODS.jpg') }}" data-category="{{ config('app.name') }} IPTV Provider - Enjoy Your Favorite Shows">
          <div class="container" data-swiper-parallax="200">
            <h6 class="tagline" title="@lang('index.intro_header_3')">@lang('index.intro_header_3')</h6>
            <h2 class="name" title="@lang('index.intro_title_3')">@lang('index.intro_title_3')</h2>
            <ul class="features" aria-label="Key features">
              <li>
                <div class="rate">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>Free</b> @lang('index.intro_desc_3_a')
                </div>
              </li>
              <li><div class="hd"><b>4K</b>FHD</div></li>
              <li><div class="tags">@lang('index.intro_desc_3_b')</div></li>
            </ul>
            <p class="description">@lang('index.intro_desc_long_3')</p>
            <a href="#pricing-tab-content" class="play-btn">@lang('index.purchase_now')</a>
          </div>
        </div>
      </div>

      {{-- Slide 4 --}}
      <div class="swiper-slide">
        <div class="slide-inner bg-image" data-background="{{ asset('iptv-v2/images/iptv_vods_library.jpg') }}" data-category="{{ config('app.name') }} IPTV Provider - Enjoy Your Favorite library channels and vods">
          <div class="container" data-swiper-parallax="200">
            <h6 class="tagline">@lang('index.intro_header_4')</h6>
            <h2 class="name">@lang('index.intro_title_4')</h2>
            <ul class="features" aria-label="Key features">
              <li>
                <div class="rate">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>Free</b> @lang('index.intro_desc_4_a')
                </div>
              </li>
              <li><div class="hd"><b>4K</b>FHD</div></li>
              <li><div class="tags">@lang('index.intro_desc_4_b')</div></li>
            </ul>
            <p class="description">@lang('index.intro_desc_long_4')</p>
            <a href="#pricing-tab-content" class="play-btn">@lang('index.purchase_now')</a>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-pagination" aria-hidden="true"></div>
  </div>
</header>

<main>
     
 

  <!-- Online streaming header -->
  <section class="content-section" style="padding:50px 0 0; background:black;">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="section-title text-center" style="color:white;">
            <h2 title="@lang('index.online_streamming_header')">@lang('index.online_streamming_header')</h2>
          </div>
        </div>
      </div>
    </div>
  </section>
     <!-----------------Second Strat-------------------->
     <div class="show-slider" style=";background:black;">
        <div class="show-active">
        <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/1.jpg') }}" title="ESPN"  alt="ESPN" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/2.jpg') }}" title="APPLE TV+"  alt="APPLE TV+" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/3.jpg') }}" title="ARD"  alt="ARD" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/4.jpg') }}" title="BBC"   alt="BBC" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/5.jpg') }}" title="BIEN SPORTS"  alt="BIEN SPORTS" />
            <div class="extra">
            </div>
          </div>
           <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/6.jpg') }}" title="CANAL +"   alt="CANAL +"  />
            <div class="extra">
            </div>
          </div>    <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/7.jpg') }}" title="CRUNCHYROLL"  alt="CRUNCHYROLL"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/8.jpg') }}" title="DAZN"  alt="DAZN"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/9.jpg') }}" title="DISNEY +"  alt="DISNEY +" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/10.jpg') }}" title="FORMULA 1"  alt="FORMULA 1" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/11.jpg') }}" title="FOX"  alt="FOX" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/12.jpg') }}" title="HBO"  alt="HBO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/13.jpg') }}" title="SKY SPORTS"  alt="SKY SPORTS"  />
            <div class="extra">
            </div>
          </div>
          <!-- dp -->
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/14.jpg') }}" title="ZDF"   alt="ZDF"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/15.jpg') }}" title="3SAT"   alt="3SAT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/16.jpg') }}" title="JOYUN"   alt="JOYUN"  />
            <div class="extra">
            </div>
          </div>
         <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/17.jpg') }}"  alt=""  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/18.jpg') }}" title="MAGENTA"  alt="MAGENTA"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/19.jpg') }}" title="MOTOGP"  alt="MOTOGP"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"  alt="MUBI"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"  alt="NBA"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"   alt="NATIONAL GEOGRAPHIC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"  alt="RTL"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"   alt="BT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}" title="SQT"  alt="SQT" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"  alt="TV NOW PREMIUM"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"  alt="TNT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"   alt="UFC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/bloomberg.png') }}" title="bloomberg"  alt="bloomberg"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/cnbc.jpeg') }}" title="cnbc"   alt="cnbc"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/cnn.png') }}" title="cnn"   alt="cnn"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/duetsche_welle.jpg') }}" title="duetsche welle"  alt="duetsche welle"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/euro_news.jpg') }}" title="euro news"  alt="euro news"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/mtv.jpeg') }}" title="mtv"   alt="mtv"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/Nova_International.png') }}" title="Nova International"  alt="Nova International"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/TF1.jpg') }}" title="TF1"   alt="TF1"  />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"   alt="MUBI"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"   alt="NBA"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"  alt="NATIONAL GEOGRAPHIC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"   alt="RTL"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"  alt="BT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}" title="SQT"  alt="SQT" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"   alt="TV NOW PREMIUM"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"   alt="TNT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"   alt="UFC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />
            <div class="extra">
            </div>
          </div>    <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/20.jpg') }}" title="MUBI"   alt="MUBI"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/21.jpg') }}" title="NBA"   alt="NBA"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" title="NETFLIX"  alt="NETFLIX"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/23.jpg') }}" title="NATIONAL GEOGRAPHIC"  alt="NATIONAL GEOGRAPHIC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/24.jpg') }}" title="PRIME VIDEO"  alt="PRIME VIDEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/25.jpg') }}" title="ROKUTEN"  alt="ROKUTEN"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/26.jpg') }}" title="RTL"  alt="RTL"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/27.jpg') }}" title="BT"  alt="BT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/28.jpg') }}"  alt="SQT" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/29.jpg') }}" title="TV NOW PREMIUM"  alt="TV NOW PREMIUM"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/30.jpg') }}" title="TNT"  alt="TNT"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/31.jpg') }}" title="VIMEO"  alt="VIMEO"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/32.jpg') }}" title="UFC"  alt="UFC"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/33.jpg') }}" title="WAIPU TV"  alt="WAIPU TV"  />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide" style="width: 150px  !important; height: 106px !important;" >
            <img src="{{ asset('iptv-v2/images/new_2/34.jpg') }}" title="ZATTOD"  alt="ZATTOD"  />
            <div class="extra">
            </div>
          </div>



        </div>
        </div>
    <!-----------------------------------------SHOW-ONLINE-START--------------------------->
    <div class="show-slider-parent mb-5" style=";background:black;">
      <div class="show-slider" >
        <div class="slide-track" id="posters" style="    margin: 0 0 9px;">

        <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/3 Days in Quiberon (2018).jpg') }}" title="3 Days in Quiberon (2018)"  alt="3 Days in Quiberon (2018)" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Aguirre, the Wrath of God (1972).jpg') }}" title="Aguirre, the Wrath of God"   alt="Aguirre, the Wrath of God" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Avengers Endgame _(2019).jpg') }}" title="Avengers Endgame"  alt="Avengers Endgame" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Balloon (2018).jpg') }}" title="Balloon"  alt="Balloon" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Black Panther (2018).jpg') }}" title="Black Panther"  alt="Black Panther" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Bohemian Rhapsody (2018).jpg') }}" title="Bohemian Rhapsody"  alt="Bohemian Rhapsody" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Captain America  Civil War (2016).jpg') }}" title="Captain America  Civil War"  alt="Captain America  Civil War" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Downfall (2004).jpg') }}" title="Downfall"  alt="Downfall" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Dunkirk (2017).jpg') }}" title="Dunkirk"  alt="Dunkirk" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Frozen 2 (2019).jpg') }}" title="Frozen 2"  alt="Frozen 2" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Good Bye, Lenin! (2003).jpg') }}" title="Good Bye, Lenin!"  alt="Good Bye, Lenin!" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/In the Aisles (2018).jpg') }}" title="In the Aisles"  alt="In the Aisles" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Interstellar (2014).jpg') }}" title="Interstellar"  alt="Interstellar" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Joker (2019).jpg') }}" title="Joker"   alt="Joker" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/fritz long (1931).jpg') }}" title="fritz long"  alt="fritz long" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Metropolis (1927).jpg') }}" title="Metropolis (1927).jpg"  alt="Metropolis (1927).jpg" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Once Upon a Time in Hollywood.jpg') }}" title="Once Upon a Time in Hollywood"  alt="Once Upon a Time in Hollywood" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/run lola run .jpg') }}" title="Run Lola Run"  alt="Run Lola Run" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Spider-Man   Homecoming (2017).jpg') }}" title="Spider-Man  Homecoming"  alt="Spider-Man  Homecoming" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Star Wars The Rise of Skywalker (2019).jpg') }}" title="Star Wars The Rise of Skywalker"  alt="Star Wars The Rise of Skywalker" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Systemsprenger (2019).jpg') }}" title="Systemsprenger"  alt="Systemsprenger" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Cabinet of Dr. Caligari (1920).jpg') }}" title="The Cabinet of Dr. Caligari"  alt="The Cabinet of Dr. Caligari" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/the captain.jpg') }}" title="The Captain"  alt="The Captain" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Lion King (2019).jpg') }}" title="The Lion King"  alt="The Lion King" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Martian (2015).jpg') }}" title="The Martian"  alt="The Martian" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Revenant (2015).jpg') }}" title="The Revenant"  alt="The Revenant" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Shape of Water (2017).jpg') }}" title="The Shape of Water"  alt="The Shape of Water" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Silent Revolution (2018).jpg') }}" title="The Silent Revolution"  alt="The Silent Revolution" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Tin Drum (1979).jpg') }}" title="The Tin Drum"   alt="The Tin Drum" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/The Tobacconist (2018).jpg') }}" title="The Tobacconist"  alt="The Tobacconist" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/the_lives_of_others.jpg') }}" title="the lives of Others"  alt="the lives of Others" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Toni Erdmann (2016).jpg') }}" title="Toni Erdmann"  alt="Toni Erdmann" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Transit (2018).jpg') }}" title="Transit"  alt="Transit" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Victoria (2015).jpg') }}" title="Victoria"  alt="Victoria" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide"  style="width: 150px  !important;" >
            <img src="{{ asset('iptv-v2/images/poster/Wings of Desire (1987).jpg') }}" title="Wings of Desire"  alt="Wings of Desire" />
            <div class="extra">
            </div>
          </div>


      </div>
      <!-----------------Second Strat-------------------->
      <div class="show-slider" style=";background:black;" >
        <div class="show-active" id="series_slider">
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Alarm für Cobra 11.jpg') }}" title="Alarm für Cobra 11.jpg"  alt="Alarm für Cobra 11.jpg" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Babylon Berlin.jpg') }}" title="Babylon Berlin"  alt="Babylon Berlin" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Bad Banks (2018-2020).jpg') }}" title="Bad Banks"   alt="Bad Banks" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Better Call Saul.jpg') }}" title="Better Call Saul"  alt="Better Call Saul" />
            <div class="extra">
            </div>
          </div>



          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Big Little Lies.jpg') }}" title="Big Little Lies"  alt="Big Little Lies" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Black Mirror.jpg') }}" title="Black Mirror"   alt="Black Mirror" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/breaking-bad-wallpaper-preview.jpg') }}" title="breaking bad"   alt="breaking bad" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Charité (2017-present).jpg') }}" title="Charité"  alt="Charité" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Chernobyl.jpg') }}" title="Chernobyl"  alt="Chernobyl" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Dark (2017-2020).png') }}" title="Dark"  alt="Dark" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/das bootsss.jpg') }}" title="das boot"  alt="das boot" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Der Alte (1977-present).jpg') }}" title="Der Alte"  alt="Der Alte" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Der Tatortreiniger (2011-2018).jpg') }}" title="Der Tatortreiniger"  alt="Der Tatortreiniger" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Derrick (1974-1998).jpg') }}" title="Derrick"  alt="Derrick" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Dogs of Berlin (2018).jpg') }}" title="Dogs of Berlin"  alt="Dogs of Berlin" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Fargo.jpg') }}" title="Fargo"  alt="Fargo" />
            <div class="extra">
            </div>
          </div>



          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Forsthaus Falkenau (1989-2013).jpg') }}" title="Forsthaus Falkenau"   alt="Forsthaus Falkenau" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Game of Thrones.jpg') }}" title="Game of Thrones"  alt="Game of Thrones" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/House of Cards.jpg') }}" title="House of Cards"  alt="House of Cards" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/House of the Dragon.jpg') }}" title="House of the Dragon"  alt="House of the Dragon" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/How to Sell Drugs Online (Fast) (2019-present).jpg') }}" title="How to Sell Drugs"  alt="How to Sell Drugs" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/In aller Freundschaft.jpg') }}" title="In aller Freundschaft"  alt="In aller Freundschaft" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Killing Eve.jpg') }}" title="Killing Eve"   alt="Killing Eve" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Mindhunter.JPG') }}" title="Mindhunter"  alt="Mindhunter" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Narcos .jpg') }}" title="Narcos"  alt="Narcos" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Peaky Blinders.jpg') }}" title="Peaky Blinders"  alt="Peaky Blinders" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Polizeiruf 110.jpg') }}" title="Polizeiruf 110"  alt="Polizeiruf 110" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/SOKO Leipzig.jpg') }}" title="SOKO Leipzig"  alt="SOKO Leipzig" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Stranger Things.jpg') }}" title="Stranger Things"  alt="Stranger Things" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/succession.webp') }}" title="Succession"  alt="Succession" />
            <div class="extra">
            </div>
          </div>


          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Tatort.jpg') }}" title="Tatort"  alt="Tatort" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Big Bang Theory.jpg') }}" title="The Big Bang Theory"  alt="The Big Bang Theory" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Crown.jpg') }}" title="The Crown"  alt="The Crown" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Handmaid Tale.jpg') }}" title="The Handmaid's Tale"  alt="The Handmaid's Tale" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/The Haunting of Hill House.jpg') }}" title="The Haunting of Hill House"  alt="The Haunting of Hill House" />
            <div class="extra">
            </div>
          </div>
          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Unsere Mütter, unsere Väter.jpg') }}" title="Unsere Mütter, unsere Väter"  alt="Unsere Mütter, unsere Väter" />
            <div class="extra">
            </div>
          </div>

          <div class="show-slide">
            <img src="{{ asset('iptv-v2/images/series/Weissensee.jpg') }}" title="Weissensee"  alt="Weissensee" />
            <div class="extra">
            </div>
          </div>


        </div>




     <div class="col-12 text-center btn-apple-div" style="margin:80px 0 2.3%;">
        <a href="/playlist" class="btn-apple" style="background:white;color:black;">
          @lang('index.browse_playlist')
        </a>
      </div>
      </div>
    </div>
    <!------------------------------------------SHOW-ONLINE-END------------------------------>


      
 
       
    <!------------------------------------------SHOW-ONLINE-END------------------------------>

 
  <!-- Features Section -->
  <section class="content-section no-top-spacing" style="background:white;">
    <div class="container">
      <div class="row align-items-center no-gutters">
        <div class="col-lg-6">
          <figure class="side-image full-left">
            <img src="{{ asset('iptv-v2/images/devices_compatble.png') }}" 
                 alt="Most smart devices supported: phone, TV, Laptop, Tablet" 
                 title="Most smart devices are supported" 
                 loading="lazy">
          </figure>
        </div>
        <div class="col-lg-6" style="margin-top:65px;">
          <div class="side-content right">
            <h2>@lang('index.fac_header')</h2>
            <ul class="icon-list" style="color:black !important;">

                <li>
                  <figure> <img src="{{ asset('iptv-v2/images/icon01.png') }}" alt="@lang('index.fac1')" title="@lang('index.fac1_desc')"> </figure>
                  <div class="content">
                    <h4 title="@lang('index.fac1')">@lang('index.fac1')</h4>
                    <p>@lang('index.fac1_desc')</p>
                  </div>
                </li>
                <li>
                  <figure> <img src="{{ asset('iptv-v2/images/icon02.png') }}" alt="@lang('index.fac2')" > </figure>
                  <div class="content">
                    <h4 title="@lang('index.fac2')">@lang('index.fac2')</h4>
                    <p>@lang('index.fac2_desc')</p>
                  </div>
                </li>
                <li>
                  <figure> <img src="{{ asset('iptv-v2/images/icon03.png') }}" alt="@lang('index.fac3')"  > </figure>
                  <div class="content">
                    <h4 title="@lang('index.fac3')">@lang('index.fac3')</h4>
                    <p>@lang('index.fac3_desc')</p>
                  </div>
                </li>

                <li>
                  <figure> <img src="{{ asset('iptv-v2/images/icon04.png') }}" alt="@lang('index.fac4')" title="@lang('index.fac4_desc')"> </figure>
                  <div class="content">
                    <h4 title="@lang('index.fac4')">@lang('index.fac4')</h4>
                    <p>@lang('index.fac4_desc')</p>
                  </div>
                </li>


                
                <li>
                  <figure> <img src="{{ asset('iptv-v2/images/icon05.png') }}" alt="@lang('index.fac5')" title="@lang('index.fac5_desc')"> </figure>
                  <div class="content">
                    <h4 title="@lang('index.fac5')">@lang('index.fac5')</h4>
                    <p>@lang('index.fac5_desc')</p>
                  </div>
                </li>

         
         </ul>
          </div>
        </div>
      </div>
    </div>
  </section>






 
<div id="myDiv" style="display:block;z-index:999;"></div>



<!-- end content-section -->
<section class="content-section" data-background="#111111" style="background: #111111; padding: 100px 0;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-title text-center light" style="margin-bottom: 60px;">
          <h2 style="color: #ffffff; font-size: 40px; font-weight: 700; letter-spacing: -0.02em;">@lang('index.pricing_header')</h2>
        </div>
      </div>
    </div>

    <div class="tab-content pricing-tab-content" id="pricing-tab-content">
      <div class="tab-pane active" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
        <div class="row align-items-center">

     

          <!-- 6 Months Card -->
          <div class="col-md-4 mb-4 order-md-1">
            <div class="card pricing-card" style="background: #141416; border: 1px solid #27272a; border-radius: 18px; transition: transform 0.3s ease; opacity: 0.85;">
              <div class="card-body d-flex flex-column" style="padding: 45px 30px;">
                <h3 class="pricing-plan-title d-flex align-items-center" style="color: #ffffff; font-size: 21px; font-weight: 600; margin-bottom: 20px;">
                  6 @lang('index.months') 
                  <span class="badge badge-pill offer-badge ml-auto" style="background: rgba(255,255,255,0.08); color: #a1a1aa; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 100px;">35% off</span>
                </h3> 
                <p class="h1 pricing-plan-cost" style="color: #ffffff; font-size: 46px; font-weight: 700; margin-bottom: 25px; letter-spacing: -0.02em;">
                  49<span class="price_after_comma" style="font-size: 24px; vertical-align: super;">.98</span> <span class="currency" style="font-size: 17px; color: #71717a; font-weight: 400; margin-left: 4px;">EUR</span>
                </p>
                <ul class="pricing-plan-features" style="list-style: none; padding: 0; margin: 0 0 40px 0; color: #a1a1aa; font-size: 15px; line-height: 2.2;">
                  @lang('index.pricing_feacture_list_1')  
                </ul>
                
                <div class="text-center mt-auto" style="margin: 0 0 3%;">
        
                    <a href="/product-details?x=&name=Premuim Service - 6 Months Subscription&price=49.00&devices_item=1&duration_item_months=6" class="pricing-plan-link target-btn-standard" id="btn-apple-dark" style="display: block; background: transparent; color: #ffffff; border: 1px solid #3f3f46; padding: 16px; border-radius: 12px; font-weight: 600; text-decoration: none; transition: all 0.25s ease;">@lang('index.purchase_now')</a>
               
                </div>
              </div>
            </div>
          </div>
   

               <!-- 12 Months Card (ULTIMATE CONVERSION VALUE DRIVER) -->
          <div class="col-md-4 mb-4">
            <div class="card pricing-card pricing-card-highlighted" 
                 style="
                   background: #1c1c1e; 
                   border: 2px solid #e91e63; 
                   border-radius: 20px; 
                   position: relative;
                   box-shadow: 0 25px 50px rgba(233, 30, 99, 0.15); 
                   transform: scale(1.05);
                   z-index: 5;
                 ">
              
              <!-- Psychological Conversion Banner Tag -->
              <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: #e91e63; color: #ffffff; font-size: 11px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; padding: 6px 20px; border-radius: 100px; box-shadow: 0 4px 12px rgba(233, 30, 99, 0.4); white-space: nowrap;">
                Best Value • Most Popular
              </div>

              <div class="card-body d-flex flex-column" style="padding: 55px 30px 45px 30px;">
                <h3 class="pricing-plan-title d-flex align-items-center" style="color: #ffffff; font-size: 24px; font-weight: 700; margin-bottom: 20px;">
                  12 @lang('index.months') 
                  <span class="badge badge-pill offer-badge ml-auto" style="background: rgba(233, 30, 99, 0.2); color: #e91e63; border: 1px solid rgba(233, 30, 99, 0.3); font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 100px;">Save 50%</span>
                </h3> 
                <p class="h1 pricing-plan-cost" style="color: #ffffff; font-size: 56px; font-weight: 800; margin-bottom: 25px; letter-spacing: -0.03em;">
                  59<span class="price_after_comma" style="font-size: 28px; vertical-align: super;">.98</span> <span class="currency" style="font-size: 18px; color: #a1a1aa; font-weight: 400; margin-left: 4px;">EUR</span>
                </p>
                <ul class="pricing-plan-features" style="list-style: none; padding: 0; margin: 0 0 40px 0; color: #ffffff; font-size: 15px; line-height: 2.3; font-weight: 500;">
                  @lang('index.pricing_feacture_list_1')  
                  @lang('index.pricing_feacture_list_2')   
                </ul> 
                
                <div class="text-center mt-auto" style="margin: 0;"> 
                    <a href="/product-details?x=&name=Premuim Service - 12 Months Subscription&price=59.90&devices_item=1&duration_item_months=12" class="pricing-plan-link target-btn-premium" id="btn-apple-dark" style="display: block; background: #e91e63; color: #ffffff; padding: 16px; border-radius: 12px; font-weight: 700; text-decoration: none; box-shadow: 0 10px 25px rgba(233, 30, 99, 0.3); transition: all 0.25s ease;">@lang('index.purchase_now')</a>
                
                </div>
              </div>
            </div>
          </div>

          
          <!-- 3 Months Card -->
          <div class="col-md-4 mb-4 order-md-3">
            <div class="card pricing-card" style="background: #141416; border: 1px solid #27272a; border-radius: 18px; transition: transform 0.3s ease; opacity: 0.85;">
              <div class="card-body d-flex flex-column" style="padding: 45px 30px;">
                <h3 class="pricing-plan-title d-flex align-items-center" style="color: #ffffff; font-size: 21px; font-weight: 600; margin-bottom: 20px;">
                  3 @lang('index.months') 
                  <span class="badge badge-pill offer-badge ml-auto" style="background: rgba(255,255,255,0.08); color: #a1a1aa; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 100px;">25% off</span>
                </h3> 
                <p class="h1 pricing-plan-cost" style="color: #ffffff; font-size: 46px; font-weight: 700; margin-bottom: 25px; letter-spacing: -0.02em;">
                  29<span class="price_after_comma" style="font-size: 24px; vertical-align: super;">.99</span> <span class="currency" style="font-size: 17px; color: #71717a; font-weight: 400; margin-left: 4px;">EUR</span>
                </p>
                <ul class="pricing-plan-features" style="list-style: none; padding: 0; margin: 0 0 40px 0; color: #a1a1aa; font-size: 15px; line-height: 2.2;">
                  @lang('index.pricing_feacture_list_1')         
                </ul> 
                
                <div class="text-center mt-auto" style="margin: 0 0 3%;"> 
                    <a href="/product-details?x=&name=Premuim Service - 3 Months Subscription&price=29.00&devices_item=1&duration_item_months=3" class="pricing-plan-link target-btn-standard" id="btn-apple-dark" style="display: block; background: transparent; color: #ffffff; border: 1px solid #3f3f46; padding: 16px; border-radius: 12px; font-weight: 600; text-decoration: none; transition: all 0.25s ease;">@lang('index.purchase_now')</a>
                 
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Hardcoded English Trust Blueprint Matrix -->
    <div class="row justify-content-center" style="margin-top: 70px;">
      <div class="col-xl-12 col-12">
        <div style="background: #141416; border: 1px solid #27272a; padding: 35px 30px; border-radius: 18px;">
          <div class="row text-center text-md-left">
            
            <!-- Guarantee Feature -->
            <div class="col-md-4 mb-4 mb-md-0 d-md-flex align-items-center">
              <div style="margin-right: 18px; color: #e91e63;" class="mx-auto mx-md-0 mb-3 mb-md-0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><polyline points="3 3 3 8 8 8"></polyline></svg>
              </div>
              <div>
                <h4 style="color: #ffffff; font-size: 16px; font-weight: 700; margin: 0 0 4px 0;">Full Money-Back Guarantee</h4>
                <p style="color: #a1a1aa; font-size: 13px; margin: 0; line-height: 1.4;">100% risk-free. Get a full refund within 7 days if you change your mind.</p>
              </div>
            </div>

            <!-- Encryption Feature -->
            <div class="col-md-4 mb-4 mb-md-0 d-md-flex align-items-center pricing-divider-y">
              <div style="margin-right: 18px; color: #e91e63;" class="mx-auto mx-md-0 mb-3 mb-md-0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
              </div>
              <div>
                <h4 style="color: #ffffff; font-size: 16px; font-weight: 700; margin: 0 0 4px 0;">100% Secure Checkout</h4>
                <p style="color: #a1a1aa; font-size: 13px; margin: 0; line-height: 1.4;">Your payment data is fully encrypted via 256-bit SSL security.</p>
              </div>
            </div>

            <!-- Support Feature -->
            <div class="col-md-4 d-md-flex align-items-center">
              <div style="margin-right: 18px; color: #e91e63;" class="mx-auto mx-md-0 mb-3 mb-md-0">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
              </div>
              <div>
                <h4 style="color: #ffffff; font-size: 16px; font-weight: 700; margin: 0 0 4px 0;">Instant Setup & Fast Support</h4>
                <p style="color: #a1a1aa; font-size: 13px; margin: 0; line-height: 1.4;">Access credentials are delivered instantly. 24/7 technical support team available.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Advanced Layout Interaction Layers -->
<style>
  .target-btn-premium:hover {
    background: #f02e75 !important;
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(233, 30, 99, 0.5) !important;
  }
  .target-btn-standard:hover {
    background: rgba(255, 255, 255, 0.04) !important;
    border-color: #e91e63 !important;
    color: #e91e63 !important;
    transform: translateY(-2px);
  }
  .pricing-card:hover {
    transform: translateY(-4px);
    opacity: 1 !important;
  }
  .pricing-card-highlighted:hover {
    transform: scale(1.06) translateY(-4px) !important;
  }
  .pricing-divider-y {
    border-left: 1px solid rgba(255, 255, 255, 0.08); 
    border-right: 1px solid rgba(255, 255, 255, 0.08);
  }
  
  @media(max-width: 991px) {
    .pricing-card-highlighted {
      transform: scale(1) !important;
      margin-top: 20px;
      margin-bottom: 20px;
    }
    .pricing-card-highlighted:hover {
      transform: translateY(-4px) !important;
    }
  }
  @media(max-width: 767px) {
    .pricing-divider-y {
      border-left: none !important;
      border-right: none !important;
      padding: 25px 0;
      margin: 25px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
  }
</style>



    <!-- FAQ Section -->
  <section class="content-section" data-background="#f5f5f7">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="section-title text-center">
            <h2 title="@lang('index.faq')">@lang('index.faq')</h2>
          </div>
        </div>
        <!-- end col-12 -->
        <div class="container"> 
            <div class="row">
                <div class="col-md-12">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"  title="@lang('index.queston1')">
                                       @lang('index.queston1')                                 </a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in show"  role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                  
                                <p>       @lang('index.reponse1')       </p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingTwo">
                                <h4 class="panel-title" >
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"  title="@lang('index.queston2')">
                                    @lang('index.queston2')                                  </a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="panel-body">
                                    <p>       @lang('index.reponse2')       </p>
                                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingThree">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree"  title="@lang('index.queston3')">
                                    @lang('index.queston3')                                   </a>
                                </h4>
                            </div>
                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="panel-body">
                                    <p>       @lang('index.reponse3')       </p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFour">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour"  title="@lang('index.queston4')">
                                    @lang('index.queston4')                                    </a>
                                </h4>
                            </div>
                            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                                <div class="panel-body">
                                  
                                <p>       @lang('index.reponse4')       </p>
                               </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFive">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive"  title="@lang('index.queston5')">
                                    @lang('index.queston5')                                  </a>
                                </h4>
                            </div>
                            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
                                <div class="panel-body">
                                    <p>       @lang('index.reponse5')       </p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingSex">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSex" aria-expanded="false" aria-controls="collapseSex"  title="@lang('index.queston6')">
                                    @lang('index.queston6')                              </a>
                                </h4>
                            </div>
                            <div id="collapseSex" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSex">
                                <div class="panel-body">
                                    <p>       @lang('index.reponse6')       </p>

                                </div>
                            </div>
                        </div>


                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingsiven">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsesiven" aria-expanded="false" aria-controls="collapsesiven"  title="@lang('index.queston6')">
                                    @lang('index.queston7')                              </a>
                                </h4>
                            </div>
                            <div id="collapsesiven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingsiven">
                                <div class="panel-body">
                                          @lang('index.reponse7')        

                                </div>
                            </div>
                        </div>


                    </div>
                </div><!--- END COL -->
            </div><!--- END ROW -->


    </div>
		  <!-- end col-8 -->
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>

  <!-- Pre activation CTA -->
  <section class="content-section" style="background:black" id="pre-activation">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="cta-box text-center">
            <h2>@lang('index.pre_acti')</h2>
            <p>@lang('index.pre_acti_desc')</p>
            <a href="/contact" class="btn-apple" style="width:200%;background:white;color:black;margin:0;">
              @lang('index.contact_us_now')
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

<!--
  <section class="content-section" data-background="white ">
  <div class="container">
  <div class="col-12">
          <div class="section-title text-center dark">
          
            <h2 title="@lang('index.offers_desc')" >@lang('index.offers_desc')</h2>
          </div>
 
        </div>

   



        <div class="section">
          
            <div class="child-2"> 
                <p class="paragraph">@lang('index.special_offer_1')</p>
 


          </div>
            <div class="child-1">
                <img class="img" src="{{ asset('iptv-v2/images/xxx.jpg') }}" alt="Sports Package IPTV - Watch Live Sports Channels and Events" title="Sports Package IPTV - Live Sports Channels and Events for Ultimate Entertainment">

            </div>
        </div>

        <div class="section section2">

<div class="child-2"> 
   <p class="paragraph"> @lang('index.special_offer_2') 


</p>
 

 </div>

<div class="child-1">
   <img class="img" src="{{ asset('iptv-v2/images/xxx.jpg') }}" alt="30-Day Trial Package IPTV - Try our IPTV Service for 30 Days for free" title="30-Day Trial Package IPTV - Experience our IPTV Service Free for 30 Days">
</div>

</div>

 
<!-- 

  <div class="section">
            <div class="child-1">
                <img class="img" src="https://images.ctfassets.net/3cqlnin176yn/3UCJygr2c8WjGpEVmj1575/acdaeed12e64cde723d58db535cb1ddb/world-junior-hero-2.jpg?w=1200&q=80" alt="">
            </div>
            <div class="child-2">
                 <p class="paragraph">Get 1 Year Special Package optimized with 4k

<br>
with also PPV sports events.</p>
                <button class="btn-1">@lang('index.purchase_now')<small><sup>€</sup></small></button> 
            </div>
        </div>


 

        <div class="section">
        <div class="child-2">
                 <p class="paragraph">You can get 30 day full access to 

<br>
try our services now !</p>
                <button class="btn-1">@lang('index.purchase_now')<small><sup>19€</sup></small></button> 
            </div>
            <div class="child-1">
                <img class="img" src="https://images.ctfassets.net/3cqlnin176yn/2AL5QGzaqiqJVycDxQ8ILm/befee0b722bebe35829d4f01e221c37b/streaming_for_asking_936_2x.jpg?w=1200&q=80" alt="">
            </div>
          
        </div>



 
 
r 

 

<br>
<br>
<br>
<br>

<div class="row multidevice" id="multidevice-section" style="background:#f5f5f7; 
    width: 95%;
    margin-left: 2%;">
<div class="col-md-12 text-center" style="padding: 4%;">
<p class="paragraph" style="
    width: 100%;!important;">@lang('index.special_offer_3') 
</p>
<br>
<div class="form-row text-center">
<div class="col-md-4" style="display:none;">
<select id="package" class="form-control" name="package" style="font-weight: 800">
<option disabled="">Choose Package Type</option>
<option selected="" value="59">Premium</option>
</select>
</div>
<div class="col-md-6">
<select id="multidevicex" class="form-control" name="multidevicex" style="font-weight: 800">
<option disabled="">@lang('index.devices_count')</option> 
<option value="3">2 @lang('index.devices')</option>
<option value="4">3 @lang('index.devices')</option>
<option value="5">4 @lang('index.devices')</option>
<option value="6">5 @lang('index.devices')</option>
</select>
</div>
<div class="col-md-6">
<select id="periods" class="form-control" name="periods" style="font-weight: 800;">
<option disabled="">@lang('index.sub_period')</option>
<option value="3">3 @lang('index.months')</option>
<option value="6">6 @lang('index.months')</option>
<option selected="" value="12">12 @lang('index.months')</option>
</select>
</div>
</div> 
<br>


 



</div>
</div>


      
        </div>
    </div>
   
  </section>



    end container

 
  <section class="content-section" data-background="white" style="    margin-top: -2%;">
      <div class="col-12">
          <div class="section-title text-center dark">
            <h6>START SECURE BROWSING</h6>
            <h2>Ready to Grab the deal?</h2>
          </div>
    
        </div>

 
    <div class="container">
      <div class="row">
  
>
        <div class="container">
 
		<div class="row text-center">
	        <div class="col">
	        <div class="counter">
      <i class="fa fa-code fa-2x"></i>
      <h2 class="timer count-title count-number" data-to="100" data-speed="1500"></h2>
       <p class="count-text ">Our Customer</p>
    </div>
	        </div>
              <div class="col">
               <div class="counter">
      <i class="fa fa-coffee fa-2x"></i>
      <h2 class="timer count-title count-number" data-to="1700" data-speed="1500"></h2>
      <p class="count-text ">Happy Clients</p>
    </div>
              </div>
              <div class="col">
                  <div class="counter">
      <i class="fa fa-user fa-2x"></i>
      <h2 class="timer count-title count-number" data-to="11900" data-speed="1500"></h2>
      <p class="count-text ">Project Complete</p>
    </div></div>
             
         </div>
</div>
      
      </div>
     
      <div class="row">
        
      </div>
 
    </div>
   
  </section>
 --> 
<style>
.card-columns  .card{

    position: relative;
    transition: background-color 0.1s ease 0s;
    box-sizing: border-box;
    -webkit-box-flex: 1;
    flex-grow: 1;
    padding: 24px;
    border-radius: 8px;
    background-color: rgb(37, 42, 49);
    color:white !important;

  }

  
  </style>

 




  </section>
  <!-- end content-section -->
  <section class="content-section" data-background="#f5f5f7 ">
    <div class="container">
      <div class="row align-items-center">
      <div class="col-12">
          <div class="section-title text-center"> 
            <h2>@lang('index.customers_reviews_header') </h2>
          </div>
          <!-- end section-title --> 
        </div>
      <!---------------------HEADER-------------------------------->

  

    <!------------------------SECTION---------------------------->

    <div class="container mt-5 mb-4">
        <div class="container-sec" bis_skin_checked="1" id="target-div"></div>
              
         
        
        <div class="abba">
                <button class="left-btn" onclick="left()"><i class="fas fa-chevron-left"></i></button>
                <div class="mover" id="target-div-mobile">  </div> 
                <button class="right-btn" onclick="right()"><i class="fas fa-chevron-right"></i></button>
        </div>
                
               </div>
          </div>
      </div>      
      
      
            <div class="col-12 text-center btn-apple-div-2"   >
           <a href="/reviews" class="btn-apple" style="background:black;color:white; " bis_skin_checked="1">@lang('index.more_reviews')</a>
           </div>
 

      <!-- end col-5 --> 
      </div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>


 

 

   



  <section class="content-section no-spacing" data-background="#111111" style="background: rgb(17, 17, 17);">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="get-started-box">
            <h2>@lang('index.blog_header')</h2>
            <p>@lang('index.blog_desc')</p>
             
              
              <a style="
    width: 71%;background:white;color:black;margin: 0;
" class="btn-apple " href="/blog">@lang('index.blog_btn')</a>
          
          </div>
          <!-- end get-started-box --> 
        </div>
        <!-- end col-4 --> 
      </div>
      <!-- end row --> 
    </div>
   
  </section>

 <!-- 


  <section class="content-section no-spacing" data-background="#111111" style="background: rgb(17, 17, 17);">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="get-started-box">
            <h2>@lang('index.contact_us_now_header')</h2>
            <p></p>
             
              
              <a style="
    width: 71%;background:white;color:black;margin: 0;
" class="btn-apple " href="/contact">@lang('index.contact_us_now')</a>
          
          </div>
      
        </div>
   
      </div>
  
    </div>
     
  </section>

  end container --> 
  
<script>

function getRandomItem(arr) { 
    const randomIndex = Math.floor(Math.random() * arr.length); 
    const item = arr[randomIndex]; 
    return item;
}

var leftbtn = document.querySelector('.left-btn');
var rightbtn = document.querySelector('.right-btn');
let count = 0;

function left() {
    // Select elements dynamically on action to ensure elements appended by the loop are detected
    var content = document.getElementsByClassName('contentx');
    if (content.length === 0) return;

    count++;

    for (let i = 0; i < content.length; i++) {
        content[i].classList.remove('active');
    }

    if (count >= content.length) {
        count = 0;
    }

    content[count].classList.add('active');
    console.log(count);
}

function right() {
    var content = document.getElementsByClassName('contentx');
    if (content.length === 0) return;

    count--;

    for (let i = 0; i < content.length; i++) {
        content[i].classList.remove('active');
    }

    if (count < 0) {
        count = content.length - 1;
    }

    content[count].classList.add('active');
    console.log(count);
}

const targetDiv = document.getElementById('target-div');
const targetDiv_mobile = document.getElementById('target-div-mobile');

const reviews = [
  // -------- ENGLISH REVIEWS --------
  {name:"John Miller",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-01-12",img:"https://randomuser.me/api/portraits/men/10.jpg",review:"Best IPTV I've tried. Clean interface, zero buffering, and perfect sports streams."},
  {name:"Emily Davis",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-02-03",img:"https://randomuser.me/api/portraits/women/11.jpg",review:"Very impressed! Affordable, reliable, and works flawlessly on my smart TV."},
  {name:"Daniel Lee",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-03-15",img:"https://randomuser.me/api/portraits/men/12.jpg",review:"Finally an IPTV with no freezes during Premier League matches."},
  {name:"Sarah Johnson",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-04-22",img:"https://randomuser.me/api/portraits/women/13.jpg",review:"Quick setup and excellent support, highly recommended."},
  {name:"Michael Clark",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-05-10",img:"https://randomuser.me/api/portraits/men/14.jpg",review:"Smooth streaming on all devices, worth every cent."},
  {name:"Emma Wilson",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-06-05",img:"https://randomuser.me/api/portraits/women/15.jpg",review:"Great quality and customer support. Perfect for families."},
  {name:"James Parker",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-07-21",img:"https://randomuser.me/api/portraits/men/16.jpg",review:"Super fast zapping, better than my old cable provider."},
  {name:"Olivia Brown",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-08-30",img:"https://randomuser.me/api/portraits/women/17.jpg",review:"Affordable IPTV with excellent variety of international channels."},
  {name:"David King",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-09-17",img:"https://randomuser.me/api/portraits/men/18.jpg",review:"Excellent reliability, I've never missed a match."},
  {name:"Sophia Harris",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-10-11",img:"https://randomuser.me/api/portraits/women/19.jpg",review:"The best IPTV app on Firestick. Easy and smooth."},

  // -------- SPANISH REVIEWS --------
  {name:"María López",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-01-25",img:"https://randomuser.me/api/portraits/women/20.jpg",review:"Excelente servicio IPTV, canales muy estables y soporte rápido."},
  {name:"Carlos García",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-02-18",img:"https://randomuser.me/api/portraits/men/21.jpg",review:"Muy buen precio y calidad. Lo recomiendo sin dudas."},
  {name:"Juan Gómez",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-03-30",img:"https://randomuser.me/api/portraits/men/22.jpg",review:"Fútbol en 4K estable, mejor que mi TV satélite."},
  {name:"Lucía Martínez",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-04-19",img:"https://randomuser.me/api/portraits/women/23.jpg",review:"Muy fácil de instalar y excelente atención al cliente."},
  {name:"Pedro Sánchez",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-05-27",img:"https://randomuser.me/api/portraits/men/24.jpg",review:"Una gran variedad de canales internacionales, muy recomendable."},
  {name:"Ana Torres",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-06-14",img:"https://randomuser.me/api/portraits/women/25.jpg",review:"La calidad de imagen es fantástica, todo en HD/4K."},
  {name:"Diego Fernández",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-07-25",img:"https://randomuser.me/api/portraits/men/26.jpg",review:"Muy estable, ideal para deportes y películas."},
  {name:"Laura Rodríguez",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-08-09",img:"https://randomuser.me/api/portraits/women/27.jpg",review:"Estoy encantada con este IPTV, lo uso todos los días."},
  {name:"Javier Morales",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-09-02",img:"https://randomuser.me/api/portraits/men/28.jpg",review:"El mejor servicio que he probado, sin cortes."},
  {name:"Isabel Ruiz",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-10-29",img:"https://randomuser.me/api/portraits/women/29.jpg",review:"Excelente variedad de canales y soporte amable."},

  // -------- DUTCH REVIEWS --------
  {name:"Jan de Vries",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-11-05",img:"https://randomuser.me/api/portraits/men/30.jpg",review:"Top IPTV, goede kwaliteit en stabiel zonder buffering."},
  {name:"Lotte van Dijk",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2024-11-12",img:"https://randomuser.me/api/portraits/women/31.jpg",review:"Geweldig aanbod van zenders, zeer tevreden."},
  {name:"Pieter Jansen",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2024-11-18",img:"https://randomuser.me/api/portraits/men/32.jpg",review:"Super snelle klantenservice en haarscherp beeld."},
  {name:"Eva Bakker",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2024-12-01",img:"https://randomuser.me/api/portraits/women/33.jpg",review:"Eenvoudig te gebruiken app, zeer stabiel."},
  {name:"Tom Smit",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2024-12-15",img:"https://randomuser.me/api/portraits/men/34.jpg",review:"Veel beter dan kabel, ik kijk nu alles via IPTV."},
  {name:"Sanne de Jong",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2026-01-08",img:"https://randomuser.me/api/portraits/women/35.jpg",review:"Ik ben erg blij met deze service, aanrader!"},
  {name:"Koen Visser",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2026-01-20",img:"https://randomuser.me/api/portraits/men/36.jpg",review:"Snelle zenderwissel en perfecte beeldkwaliteit."},
  {name:"Nina Vos",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2026-01-28",img:"https://randomuser.me/api/portraits/women/37.jpg",review:"Altijd stabiel, gebruik het dagelijks voor films."},

  // -------- FRENCH REVIEWS --------
  {name:"Jean Dupont",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2026-02-05",img:"https://randomuser.me/api/portraits/men/38.jpg",review:"Excellent service IPTV, image en 4K sans coupures."},
  {name:"Claire Martin",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2026-02-12",img:"https://randomuser.me/api/portraits/women/39.jpg",review:"Très satisfaite, configuration facile et assistance rapide."},
  {name:"Marc Petit",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2026-02-20",img:"https://randomuser.me/api/portraits/men/40.jpg",review:"Fiable et parfait pour le sport en direct."},
  {name:"Julie Laurent",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2026-02-28",img:"https://randomuser.me/api/portraits/women/41.jpg",review:"Service impeccable, je le recommande à mes amis."},
  {name:"Antoine Dubois",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2026-03-06",img:"https://randomuser.me/api/portraits/men/42.jpg",review:"Meilleur rapport qualité-prix, beaucoup de chaînes internationales."},
  {name:"Sophie Bernard",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2026-03-15",img:"https://randomuser.me/api/portraits/women/43.jpg",review:"Parfait pour toute la famille, enfants et adultes."},
  {name:"Lucas Moreau",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2026-03-22",img:"https://randomuser.me/api/portraits/men/44.jpg",review:"Stable, fluide et sans publicité gênante."},
  {name:"Camille Richard",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2026-03-29",img:"https://randomuser.me/api/portraits/women/45.jpg",review:"Très contente de mon abonnement, je recommande vivement."},

  // -------- EXTRA TO REACH 50 --------
  {name:"Alexander Smith",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2026-04-05",img:"https://randomuser.me/api/portraits/men/46.jpg",review:"Streaming quality is crystal clear, better than cable."},
  {name:"Laura Evans",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2026-04-12",img:"https://randomuser.me/api/portraits/women/47.jpg",review:"Excellent IPTV, easy to install on my smart TV."},
  {name:"Roberto Silva",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2026-04-18",img:"https://randomuser.me/api/portraits/men/48.jpg",review:"Gran servicio IPTV, estable y rápido en cualquier dispositivo."},
  {name:"Clara Fontaine",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2026-04-22",img:"https://randomuser.me/api/portraits/women/49.jpg",review:"Très bonne expérience IPTV, je suis satisfaite du service."},
  {name:"William Jones",platform:"Trustpilot",color:"#00b67a",logo:"https://upload.wikimedia.org/wikipedia/commons/5/5c/Trustpilot_logo.png",date:"2026-04-28",img:"https://randomuser.me/api/portraits/men/50.jpg",review:"Top class IPTV provider, I use it daily without issues."},
  {name:"Sofia Hernandez",platform:"Facebook",color:"#4267B2",logo:"https://www.freepnglogos.com/uploads/facebook-logo-icon/facebook-logo-clipart-flat-facebook-logo-png-icon-circle-22.png",date:"2026-05-05",img:"https://randomuser.me/api/portraits/women/51.jpg",review:"Increíble calidad de imagen y soporte técnico rápido."},
  {name:"Thomas Becker",platform:"X",color:"#000000",logo:"https://upload.wikimedia.org/wikipedia/commons/5/53/X_logo_2023_original.svg",date:"2026-05-12",img:"https://randomuser.me/api/portraits/men/52.jpg",review:"Sehr stabiles IPTV, ich bin sehr zufrieden."},
  {name:"Alice Lambert",platform:"WhatsApp",color:"#25D366",logo:"https://www.freepnglogos.com/uploads/whatsapp-logo-app-png-4.png",date:"2026-05-19",img:"https://randomuser.me/api/portraits/women/53.jpg",review:"Fantastic IPTV, great for movies and live sports."}
];
        
var ratings = ["rating-color","","rating-color","rating-color","","rating-color","rating-color","","rating-color","rating-color","rating-color"];
      
const shuffled = reviews.sort(() => 0.5 - Math.random());
const selected = shuffled.slice(0, 6);

for (let i = 0; i < selected.length; i++) {
    // create a new div
    const newDiv = document.createElement('div');
    const newDiv_mobile = document.createElement('div');
    
    newDiv.innerHTML = `
      <div class="reviewcard" bis_skin_checked="1">
          <div class="propicbox" bis_skin_checked="1"><img src="${selected[i].img}" style="margin-top: -17px;" class="propic" alt="Customer ${i+1} - ${selected[i].name}" title="Customer ${i+1} - ${selected[i].name}"></div>
          
          <div class="reviewerbox" bis_skin_checked="1">
              <h1><a class="reviewername" style="color:${selected[i].color} !important;" bis_skin_checked="1">${selected[i].name}</a> <img src="${selected[i].logo}" width="20px"> 
               </h1>
                     
               <p class="reviewdate">${selected[i].date}</p>
          </div>
     
          <div class="small-ratings">
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star ${getRandomItem(ratings)}"></i> 
              </div>

          <p class="review">${selected[i].review}</p>

          <p class="bottomText">@lang('index.show_the_review') <a style="color:${selected[i].color} !important;">${selected[i].platform}</a></p>
      </div>
    `;
    
    var active = '';
    if(i == 0) active = 'active';
    
    // Fixed closing HTML tag markup at the end of the template string
    newDiv_mobile.innerHTML = `
    <div class="contentx s-1 ${active}">
            <div class="propicbox" bis_skin_checked="1"><img src="${selected[i].img}" class="propic"></div>

            <div class="reviewerbox" bis_skin_checked="1">
                <h1 style="font-size: 20px;"><a style="color:${selected[i].color} !important;" class="reviewername" target="_blank" bis_skin_checked="1">${selected[i].name}</a> <img src="${selected[i].logo}" width="20px"><a target="_blank" bis_skin_checked="1"></a></h1>
                <p class="reviewdate">${selected[i].date}</p>
            </div>
     
            <div class="small-ratings">
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star rating-color"></i>
                  <i class="fa fa-star ${getRandomItem(ratings)}"></i> 
              </div>

            <p class="review">${selected[i].review}</p>

            <p class="bottomText">@lang('index.show_the_review') <a style="color:${selected[i].color} !important;" target="_blank">${selected[i].platform}</a></p>
    </div>
    `;

    // append the new div to the target div
    targetDiv.appendChild(newDiv);
    targetDiv_mobile.appendChild(newDiv_mobile);
}
    
$('#myDiv').floatingWhatsApp({
    phone: '+{{$number}}',
    headerTitle: '{{ config('app.name') }} IPTV', //Popup Title
    popupMessage: "@lang('index.whatsapp_msg')",
    message: "@lang('index.pre_acti')",
    autoOpen: false,
    showPopup: true,
    position:'left',
    autoOpenTimeout:0
});
            </script>
  
@endsection