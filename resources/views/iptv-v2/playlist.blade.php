@extends('iptv-v2.main')

@section('header')
    {{-- ===== SEO-only header for Playlist page (no layout/CSS changes) ===== --}}
    <title>{{ config('app.name') }} - @lang('index.playlist') | Best IPTV Subscription Service Provider 2026 | 210K+ Live & VOD</title>
    <meta name="description" content="@lang('index.playlist_desc') {{ config('app.name') }} — @lang('index.channels'), @lang('index.series'), @lang('index.movies'), Netflix, Apple TV, Disney+, HBO and more in 4K/FHD/HD." />
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Robots: index on production only --}}
    @if(app()->environment('production'))
      <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
    @else
      <meta name="robots" content="noindex,nofollow">
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ config('app.name') }} - @lang('index.playlist')">
    <meta property="og:description" content="@lang('index.playlist_desc') @lang('index.channels') · @lang('index.series') · @lang('index.movies') · Netflix · Apple TV · Disney+ · HBO.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('iptv-v2/images/logo.png') }}">
    <meta property="og:image:alt" content="{{ config('app.name') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name') }} - @lang('index.playlist')">
    <meta name="twitter:description" content="@lang('index.playlist_desc')">
    <meta name="twitter:image" content="{{ asset('iptv-v2/images/logo.png') }}">

    {{-- Hreflang alternates (match your supported locales) --}}
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @foreach(['en','de','fr','es','nl'] as $lang)
      <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
    @endforeach

    {{-- JSON-LD: CollectionPage with an ItemList of key sections --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "{{ config('app.name') }} - @lang('index.playlist')",
      "description": "@lang('index.playlist_desc')",
      "url": "{{ url()->current() }}",
      "isPartOf": { "@type": "WebSite", "name": "{{ config('app.name') }}", "url": "{{ config('app.url') }}" },
      "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "@lang('index.channels')", "url": "{{ url('/channels') }}" },
          { "@type": "ListItem", "position": 2, "name": "@lang('index.series')",   "url": "{{ url('/series') }}" },
          { "@type": "ListItem", "position": 3, "name": "@lang('index.movies')",   "url": "{{ url('/movies') }}" },
          { "@type": "ListItem", "position": 4, "name": "Netflix",                 "url": "{{ url('/vods/netflix') }}" },
          { "@type": "ListItem", "position": 5, "name": "Apple TV",                "url": "{{ url('/vods/apple-tv') }}" },
          { "@type": "ListItem", "position": 6, "name": "Disney+",                 "url": "{{ url('/vods/disney') }}" },
          { "@type": "ListItem", "position": 7, "name": "HBO",                     "url": "{{ url('/vods/hbo') }}" }
        ]
      }
    }
    </script>
@endsection

@section('content')

 <style>
/* keep your original CSS exactly as-is */
#dtHorizontalExample th, td { white-space: nowrap; }
table.dataTable thead .sorting:after,
table.dataTable thead .sorting:before,
table.dataTable thead .sorting_asc:after,
table.dataTable thead .sorting_asc:before,
table.dataTable thead .sorting_asc_disabled:after,
table.dataTable thead .sorting_asc_disabled:before,
table.dataTable thead .sorting_desc:after,
table.dataTable thead .sorting_desc:before,
table.dataTable thead .sorting_desc_disabled:after,
table.dataTable thead .sorting_desc_disabled:before { bottom: .5em; }
 </style>
 
	<nav class="mobile-menu" aria-label="Mobile">
		<div class="inner">
		<div class="mobile-search">
		<h6>Type movie or tv show name to find it</h6>
    <form role="search" aria-label="Mobile search">
      <input type="search" placeholder="Search here" aria-label="Search">
      <input type="submit" value="FIND" aria-label="Submit search">
    </form>
		</div>
    <!-- end button-account --> 
	<div class="site-menu"> 
    <ul>  
      <li><a href="/support">@lang('index.home')</a></li>
      <li><a href="/reseller" title="@lang('index.reseller')">@lang('index.reseller')</a></li>
      <li><a href="/blog" title="@lang('index.blog')">@lang('index.blog')</a></li>
      <li><a href="/tickets" title="@lang('index.tickets')">@lang('index.tickets')</a></li>
      <li><a href="/contact" title="@lang('index.contact')">@lang('index.contact')</a></li>
      <li><a href="/about" title="@lang('index.about')">@lang('index.about')</a></li>
    </ul>
  </div>
			</div>
	</nav>

<nav class="navbar" aria-label="Primary">
  <div class="logo">
    <a href="/support" title="{{ config('app.name') }} Home">
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service" loading="lazy">
    </a>
  </div>
  <div class="site-menu">
    <ul>
      <li><a href="/support">@lang('index.home')</a></li>
      <li><a href="/reseller" title="@lang('index.reseller')">@lang('index.reseller')</a></li>
      <li><a href="/blog" title="@lang('index.blog')">@lang('index.blog')</a></li>
      <li><a href="/tickets" title="@lang('index.tickets')">@lang('index.tickets')</a></li>
      <li><a href="/contact" title="@lang('index.contact')">@lang('index.contact')</a></li>
      <li><a href="/about" title="@lang('index.about')">@lang('index.about')</a></li>
    </ul>
  </div>
  <div class="hamburger-menu">
        <button class="hamburger" title="Menu" aria-label="Open menu">
        <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-label="Menu icon">
          <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"></path>
          <path class="line line2" d="M 20,50 H 80"></path>
          <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"></path>
        </svg>
        </button>
      </div>
  <div class="user-menu"></div>
</nav>

<section class="search-box" aria-label="Site search">
  <div class="container">
    <h6>Type movie or tv show name to find it</h6>
    <form role="search" aria-label="Header search">
      <input type="search" placeholder="Search here" aria-label="Search">
      <input type="submit" value="FIND" aria-label="Submit search">
    </form>
    <ul aria-label="Popular searches">
      <li><a href="#" title="Pulp Function">Pulp Function</a></li>
      <li><a href="#" title="Henry Porter">Henry Porter</a></li>
      <li><a href="#" title="The Racer">The Racer</a></li>
    </ul>
  </div>
</section>

<header class="page-header" style="background:black !important;">
	<div class="container">
	<h1>@lang('index.playlist_header')</h1>
	</div>
</header>
<main style="margin-top: 120px;" role="main"> 
  <section class="content-section" style="background-color: #0b0d10; color: #ffffff; padding: 60px 0;">
    <div class="container">
      <div class="row g-4">

        {{-- Top Navigation & Header Intro --}}
        <div class="col-12 text-center" style="margin-bottom: 40px;">
          <div class="section-title">
            <div class="btn-group" role="group" aria-label="Quick links" style="gap: 12px; margin-bottom: 30px; display: inline-flex; width: auto;">
              <button style="background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; padding: 12px 28px; font-weight: 500; transition: all 0.3s ease;" 
                      onclick="window.location.href = '/support';" type="button" class="btn btn-lg" title="@lang('index.home')">
                <i class="fas fa-home" style="margin-right: 8px;"></i> @lang('index.home')
              </button> 
              <button style="background: #ffffff; color: #000000; border: none; border-radius: 30px; padding: 12px 28px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255,255,255,0.1);" 
                      onclick="window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-lg" title="@lang('index.offers')">
                <i class="fas fa-tag" style="margin-right: 8px;"></i> @lang('index.offers')
              </button> 
            </div>
            <p style="color: #a0aec0; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.6;">@lang('index.playlist_desc')</p>
          </div>
        </div>

        {{-- Featured Spotlight: FIFA World Cup 2026 --}}
        <div class="col-12" style="margin-bottom: 20px;">
          <div class="video-thumb-featured" 
               onclick="window.location.href='/channels';" 
               style="cursor: pointer; display: flex; flex-wrap: wrap; background: linear-gradient(145deg, #141820, #0e1116); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; transition: transform 0.3s ease, box-shadow 0.3s ease; box-shadow: 0 10px 30px rgba(0,0,0,0.5);"
               onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 15px 35px rgba(233, 30, 99, 0.15)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.5)';">
            
            <figure class="video-image" style="flex: 1 1 500px; margin: 0; position: relative; min-height: 300px;">
              <img src="https://res.cloudinary.com/ybmedia/image/upload/c_crop,e_improve,h_675,w_1200,x_0,y_0/c_fill,f_auto,h_900,q_auto,w_1600/v1/m/3/e/3e0d5c300e80fd05d2a52909454337dd97d362dd/fifa-world-cup-trophy.jpg" 
                   title="Live Sports & World Cup 2026" 
                   alt="Live Sports & World Cup 2026 channels list" 
                   loading="lazy"
                   style="width: 100%; height: 100%; object-fit: cover; display: block;">
              <div class="hd" style="background: rgba(233, 30, 99, 0.9); backdrop-filter: blur(8px); color: #fff; padding: 8px 16px; font-size: 13px; font-weight: 700; border-radius: 20px; position: absolute; top: 20px; left: 20px; z-index: 2; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(233, 30, 99, 0.3);">
                🏆 LIVE <span style="font-weight: 400; opacity: 0.9; margin-left: 4px;">4K / 60 FPS</span>
              </div>
            </figure>

            <div class="video-content" style="flex: 1 1 400px; padding: 40px; display: flex; flex-direction: column; justify-content: center; align-items: flex-start;">
              <span style="color: #e91e63; text-transform: uppercase; font-size: 12px; font-weight: 800; letter-spacing: 2px; margin-bottom: 8px;">Featured Event</span>
              <h3 class="name" style="margin-bottom: 15px; font-size: 28px; font-weight: 800; line-height: 1.2;">
                <a href="/channels" title="FIFA World Cup 2026 & Live Sports" style="color: #fff; text-decoration: none;">
                  FIFA World Cup 2026 & Live Sports
                </a>
              </h3>
              <p style="color: #94a3b8; font-size: 15px; line-height: 1.7; margin-bottom: 25px;">
                Watch every single match of the World Cup 2026 live. Access all premium sports channels, football events, and international leagues in ultra-high quality 4K and Full HD. Zero delay, stable server, and no buffering.
              </p>
              <span class="btn-explore" style="color: #fff; background: #e91e63; padding: 10px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; transition: background 0.2s;">
                Browse Channels <i class="fas fa-arrow-right" style="margin-left: 6px; font-size: 12px;"></i>
              </span>
            </div>

          </div>
        </div>

        {{-- Primary Core Content Grid --}}
        <div class="col-lg-4 col-md-4 col-sm-6 col-12" onclick="window.location.href='/channels';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 16/10;">
              <img src="{{ asset('iptv-v2/images/live_list.png') }}" title="@lang('index.channels')" alt="@lang('index.channels') list" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
              
            </figure>
            <div class="video-content" style="padding: 18px; text-align: center;">
              <h3 class="name" style="font-size: 16px; margin: 0; font-weight: 600;"><a href="/channels" style="color:#fff; text-decoration:none;">@lang('index.channels')</a></h3>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-6" onclick="window.location.href='/series';" style="cursor: pointer;" id="all">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 16/10;">
              <img src="{{ asset('iptv-v2/images/series_list.jpeg') }}" title="@lang('index.series')" alt="@lang('index.series') list" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
              
            </figure>
            <div class="video-content" style="padding: 18px; text-align: center;">
              <h3 class="name" style="font-size: 16px; margin: 0; font-weight: 600;"><a href="/series" style="color:#fff; text-decoration:none;">@lang('index.series')</a></h3>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-6 col-6" onclick="window.location.href='/movies';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 16/10;">
              <img src="{{ asset('iptv-v2/images/movies_list.jpg') }}" title="@lang('index.movies')" alt="@lang('index.movies') list" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
              
            </figure>
            <div class="video-content" style="padding: 18px; text-align: center;">
              <h3 class="name" style="font-size: 16px; margin: 0; font-weight: 600;"><a href="/movies" style="color:#fff; text-decoration:none;">@lang('index.movies')</a></h3>
            </div>
          </div>
        </div>

        {{-- Sub-Header for Collections --}}
        <div class="col-12 style="margin-top: 30px; margin-bottom: 10px;"">
          <h4 style="font-size: 18px; font-weight: 700; letter-spacing: 0.5px; color: #f8fafc;">Premium VOD Platforms</h4>
        </div>

        {{-- Premium Hub Brands Array --}}
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6" onclick="window.location.href='/vods/netflix';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 1/1;">
              <img src="{{ asset('iptv-v2/images/new_2/22.jpg') }}" alt="Netflix collection" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            </figure>
            <div class="video-content" style="padding: 12px; text-align: center;">
              <h3 class="name" style="font-size: 13px; margin: 0; font-weight: 700; letter-spacing: 0.5px;"><a href="/vods/netflix" style="color:#fff; text-decoration:none;">NETFLIX</a></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6" onclick="window.location.href='/vods/apple-tv';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 1/1;">
              <img src="{{ asset('iptv-v2/images/new_2/2.jpg') }}" title="APPLE TV" alt="Apple TV collection" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            </figure>
            <div class="video-content" style="padding: 12px; text-align: center;">
              <h3 class="name" style="font-size: 13px; margin: 0; font-weight: 700; letter-spacing: 0.5px;"><a href="/vods/apple-tv" style="color:#fff; text-decoration:none;">APPLE TV</a></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6" onclick="window.location.href='/vods/disney';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 1/1;">
              <img src="{{ asset('iptv-v2/images/new_2/9.jpg') }}" title="DISNEY +" alt="Disney+ collection" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            </figure>
            <div class="video-content" style="padding: 12px; text-align: center;">
              <h3 class="name" style="font-size: 13px; margin: 0; font-weight: 700; letter-spacing: 0.5px;"><a href="/vods/disney" style="color:#fff; text-decoration:none;">DISNEY +</a></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6" onclick="window.location.href='/vods/hbo';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 1/1;">
              <img src="{{ asset('iptv-v2/images/new_2/12.jpg') }}" alt="HBO collection" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            </figure>
            <div class="video-content" style="padding: 12px; text-align: center;">
              <h3 class="name" style="font-size: 13px; margin: 0; font-weight: 700; letter-spacing: 0.5px;"><a href="/vods/hbo" style="color:#fff; text-decoration:none;">HBO</a></h3>
            </div>
          </div>
        </div>

        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6" onclick="window.location.href='#all';" style="cursor: pointer;">
          <div class="video-thumb" style="background: #141820; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.03);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <figure class="video-image" style="margin: 0; position: relative; aspect-ratio: 1/1;">
              <img src="{{ asset('iptv-v2/images/adult.jpeg') }}" alt="Adult +18 collection" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
            </figure>
            <div class="video-content" style="padding: 12px; text-align: center;">
              <h3 class="name" style="font-size: 13px; margin: 0; font-weight: 700; letter-spacing: 0.5px;"><a href="#all" style="color:#fff; text-decoration:none;">ADULT +18</a></h3>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>
@endsection
