@extends('iptv-v2.main')


@section('header')

<title>{{ config('app.name') }} - @lang('index.refund_policy') | Best IPTV Subscription Service Provider 2023 | +210k Live and Vods</title>

{{-- Canonical + robots --}}
<link rel="canonical" href="{{ url()->current() }}" />
@if(app()->environment('production'))
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
@else
  <meta name="robots" content="noindex,nofollow">
@endif

{{-- Meta description --}}
<meta name="description" content="Read the refund policy for {{ config('app.name') }}. Learn how refunds are handled for IPTV subscriptions, eligibility, time frames, and how to request support." />

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ config('app.name') }} - @lang('index.refund_policy')">
<meta property="og:description" content="Understand {{ config('app.name') }}’s refund policy for IPTV subscriptions: eligibility, timelines, and support process.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('iptv-v2/images/logo.png') }}">
<meta property="og:image:alt" content="{{ config('app.name') }} logo">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ config('app.name') }} - @lang('index.refund_policy')">
<meta name="twitter:description" content="Full details on IPTV subscription refunds, timelines, and how to get help.">
<meta name="twitter:image" content="{{ asset('iptv-v2/images/logo.png') }}">

{{-- Hreflang alternates (match your languages) --}}
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
@foreach(['en','de','fr','es','nl'] as $lang)
  <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
@endforeach

{{-- JSON-LD: WebPage for policy --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Refund Policy",
  "description": "Refund policy for IPTV subscriptions from {{ config('app.name') }}.",
  "url": "{{ url()->current() }}",
  "breadcrumb": {
    "@type": "BreadcrumbList",
    "itemListElement": [{
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ url('/') }}"
    },{
      "@type": "ListItem",
      "position": 2,
      "name": "Refund Policy",
      "item": "{{ url()->current() }}"
    }]
  },
  "publisher": {
    "@type": "Organization",
    "name": "{{ config('app.name') }}",
    "url": "{{ config('app.url') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('iptv-v2/images/logo.png') }}"
    }
  }
}
</script>

@endsection


@section('content')

 
	<nav class="mobile-menu" aria-label="Mobile menu">
		<div class="inner">
	
		<!-- end mobile-search --> 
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
  <!-- end site-menu -->
			</div>
		<!-- end inner -->
	</nav>
	<!-- end mobile-menu -->
<nav class="navbar" aria-label="Primary">
  <div class="logo">
    <a href="/support" title="{{ config('app.name') }} Home">
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service" loading="lazy">
    </a>
  </div>
  <!-- end logo -->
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
  <!-- end site-menu -->
  <div class="hamburger-menu">
        <button class="hamburger" aria-label="Open menu" title="Open menu">
        <svg width="45" height="45" viewBox="0 0 100 100" role="img" aria-label="Menu icon">
          <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"></path>
          <path class="line line2" d="M 20,50 H 80"></path>
          <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"></path>
        </svg>
        </button>
      </div>
  <!-- end site-menu -->
  <div class="user-menu"> 
    <!-- end navbar-search --> 
   
    <!-- end navbar-notify --> 
    <!-- end navbar-account --> 
  </div>
  <!-- end user-menu --> 
</nav>
<!-- end navbar -->
<section class="search-box" aria-label="Site search">
  <div class="container">
    <h6>Type movie or tv show name to find it</h6>
   
    <ul aria-label="Popular searches">
      <li><a href="#" title="Pulp Function">Pulp Function</a></li>
      <li><a href="#" title="Henry Porter">Henry Porter</a></li>
      <li><a href="#" title="The Racer">The Racer</a></li>
    </ul>
  </div>
  <!-- end container --> 
</section>
<header class="page-header" style="background:black !important	;">
	<div class="container">
	<h1>Refund Policy</h1>
	</div>
	</header>
<!-- end page-header --> 


<main style="margin-top: 400px;">
 
 
    
<section class="content-section">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title">
          <div class="btn-group" role="group" aria-label="Basic example" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg" title="@lang('index.home')"><i class="fas fa-home" aria-hidden="true"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg" title="@lang('index.offers')"><i class="fas fa-money-check" aria-hidden="true"></i>  @lang('index.offers')</button> 
</div>


			  <h6>GET ANSWER YOUR SUPPORT</h6>
            <h2>Refund Policy Statement</h2>
          </div>
          <!-- end section-title --> 
        </div>
        <!-- end col-12 -->
		  <div class="col-12">

@lang('index.refund_poly_total')
			  
		  </div>
		  <!-- end col-12 -->
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>

@endsection
