@extends('iptv-v2.main')

@section('header')
    {{-- ===== SEO-only header for FAQ page (no HTML/CSS layout changes) ===== --}}
    <title>{{ config('app.name') }} - @lang('index.faq') | Best IPTV Subscription Service Provider 2026 | 210K+ Live & VOD</title>
    <meta name="description" content="@lang('index.faq_header') — Answers about IPTV setup, devices, payments, buffering, trials, and support from {{ config('app.name') }}." />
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
    <meta property="og:title" content="{{ config('app.name') }} - @lang('index.faq')">
    <meta property="og:description" content="@lang('index.faq_header') — Quick answers about IPTV subscriptions and setup.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('iptv-v2/images/logo.png') }}">
    <meta property="og:image:alt" content="{{ config('app.name') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name') }} - @lang('index.faq')">
    <meta name="twitter:description" content="Find answers on devices, apps, channels, billing, and support.">
    <meta name="twitter:image" content="{{ asset('iptv-v2/images/logo.png') }}">

    {{-- Hreflang alternates (match your supported locales) --}}
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @foreach(['en','de','fr','es','nl'] as $lang)
      <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
    @endforeach

    {{-- JSON-LD: FAQPage (uses your translation strings) --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "@lang('index.queston1')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse1')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston2')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse2')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston3')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse3')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston4')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse4')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston5')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse5')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston6')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse6')" }
        },
        {
          "@type": "Question",
          "name": "@lang('index.queston7')",
          "acceptedAnswer": { "@type": "Answer", "text": "@lang('index.reponse7')" }
        }
      ]
    }
    </script>
@endsection

@section('content')

	<nav class="mobile-menu">
		<div class="inner">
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

<nav class="navbar">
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
        <button class="hamburger" title="Menu">
        <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-label="Menu icon">
          <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"></path>
          <path class="line line2" d="M 20,50 H 80"></path>
          <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"></path>
        </svg>
        </button>
      </div>
  <div class="user-menu"></div>
</nav>

<section class="search-box">
  <div class="container">
    <h6>Type movie or tv show name to find it</h6>
    <ul>
      <li><a href="#" title="Pulp Function">Pulp Function</a></li>
      <li><a href="#" title="Henry Porter">Henry Porter</a></li>
      <li><a href="#" title="The Racer">The Racer</a></li>
    </ul>
  </div>
</section>

<header class="page-header" style="background:black !important	;">
	<div class="container">
	<h1>FAQ</h1>
	</div>
</header>

<main style="margin-top: 400px;">

<section class="content-section" data-background="#f5f5f7">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title text-center">

          <div class="btn-group" role="group" aria-label="Basic example" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg" title="@lang('index.home')"><i class="fas fa-home"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg" title="@lang('index.offers')"><i class="fas fa-money-check"></i>  @lang('index.offers')</button> 
</div>

			  <h6>@lang('index.faq_header')</h6>
            <h2 title="@lang('index.faq')">@lang('index.faq')</h2>
          </div>
        </div>

        <div class="container"> 
            <div class="row">
                <div class="col-md-12">
                    {{-- ARIA already in place; only titles added for SEO/UX --}}
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne" title="@lang('index.queston1')">
                                       @lang('index.queston1')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in show" role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                  <p>@lang('index.reponse1')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingTwo">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" title="@lang('index.queston2')">
                                      @lang('index.queston2')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="panel-body">
                                    <p>@lang('index.reponse2')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingThree">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree" title="@lang('index.queston3')">
                                      @lang('index.queston3')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="panel-body">
                                    <p>@lang('index.reponse3')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFour">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour" title="@lang('index.queston4')">
                                      @lang('index.queston4')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                                <div class="panel-body">
                                  <p>@lang('index.reponse4')</p>
                               </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFive">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive" title="@lang('index.queston5')">
                                      @lang('index.queston5')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
                                <div class="panel-body">
                                    <p>@lang('index.reponse5')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingSex">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSex" aria-expanded="false" aria-controls="collapseSex" title="@lang('index.queston6')">
                                      @lang('index.queston6')
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseSex" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSex">
                                <div class="panel-body">
                                    <p>@lang('index.reponse6')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingsiven">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsesiven" aria-expanded="false" aria-controls="collapsesiven" title="@lang('index.queston7')">
                                      @lang('index.queston7')
                                    </a>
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

@endsection
