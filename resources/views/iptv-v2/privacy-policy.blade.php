@extends('iptv-v2.main')

@section('header')

<title>{{ config('app.name') }} - @lang('index.privacy_policy') | Best IPTV Subscription Service Provider 2026 | 210K+ Live & VOD</title>

{{-- SEO meta --}}
<meta name="description" content="Privacy Policy for {{ config('app.name') }}. Learn how we collect, use, and protect your data for our IPTV subscription service, including cookies, security, and contact details." />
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
<meta property="og:title" content="{{ config('app.name') }} - @lang('index.privacy_policy')">
<meta property="og:description" content="Read the {{ config('app.name') }} Privacy Policy: data collection, usage, cookies, and security practices.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('iptv-v2/images/logo.png') }}">
<meta property="og:image:alt" content="{{ config('app.name') }} Logo">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ config('app.name') }} - @lang('index.privacy_policy')">
<meta name="twitter:description" content="Privacy Policy for {{ config('app.name') }} IPTV service.">
<meta name="twitter:image" content="{{ asset('iptv-v2/images/logo.png') }}">

{{-- Hreflang alternates (match the locales you actually support) --}}
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
@foreach(['en','de','fr','es','nl'] as $lang)
  <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
@endforeach

{{-- JSON-LD: WebPage for Privacy Policy --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ config('app.name') }} - Privacy Policy",
  "url": "{{ url()->current() }}",
  "isPartOf": { "@type": "WebSite", "name": "{{ config('app.name') }}", "url": "{{ config('app.url') }}" },
  "about": { "@type": "Thing", "name": "Privacy Policy" },
  "description": "Privacy Policy for {{ config('app.name') }} IPTV service: collection, use, cookies, and security.",
  "inLanguage": "{{ app()->getLocale() }}"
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
 
      <!-- end hamburger-menu --> 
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
	<h1>Privacy Policy</h1>
	</div>
	</header>
<!-- end page-header --> 


<main style="margin-top: 400px;">

    
<section class="content-section">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title">

          <div class="btn-group" role="group" aria-label="Quick links" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg" title="@lang('index.home')"><i class="fas fa-home" aria-hidden="true"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg" title="@lang('index.offers')"><i class="fas fa-money-check" aria-hidden="true"></i>  @lang('index.offers')</button> 
</div>


			  <h6>GET ANSWER YOUR SUPPORT</h6>
            <h2>Privacy Policy Statement</h2>
          </div>
          <!-- end section-title --> 
        </div>
        <!-- end col-12 -->
		  <div class="col-12">

      <h6><strong>Our IPTV company takes the privacy of our customers very seriously. In order to demonstrate our commitment to protecting your privacy, we have developed this Privacy Policy.</strong></h6>
<br>

      <h5><strong>Collection of Personal Information:</strong></h5>

	<p>We collect personal information, such as your email address, and payment information, when you sign up for our IPTV service. This information is necessary to process your payment and set up your account.
     We do not collect any personal information from you unless you voluntarily provide it to us.</p>

     <h5><strong>Use of Personal Information:</strong></h5>
	<p>We use your personal information to provide you with our IPTV service and to communicate with you regarding your account.
     We may also use your personal information to send you promotional emails about our products and services, but you can opt-out of these emails at any time. We do not sell, rent, or share your personal information with third parties,
      except as required by law or to fulfill your service request.</p>

      <h5><strong>Collection of Non-Personal Information:</strong></h5>
	<p>We may collect non-personal information, such as your IP address, browser type, and operating system, when you use our IPTV service.
     This information is used to analyze trends, administer the site, track user movements, and gather broad demographic information for aggregate use. We do not link this information to personally identifiable information.</p>

     <h5><strong>Use of Cookies:</strong></h5>
<p>Our IPTV service uses cookies to improve your user experience. Cookies are small files that are stored on your computer and allow us to remember your preferences and settings. 
  You can disable cookies in your browser settings, but this may affect the functionality of our IPTV service.</p>

  <h5><strong>Security:</strong></h5>
<p>We use industry-standard security measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction. 
  However, no method of transmission over the internet or electronic storage is completely secure, so we cannot guarantee absolute security.</p>

  <h5><strong>Changes to Privacy Policy:</strong></h5>
<p>We reserve the right to modify this Privacy Policy at any time. Any changes will be posted on this page, so please review this page regularly. If you have any questions about our Privacy Policy, please contact us.</p>



		  
			  
		  </div>
		  <!-- end col-12 -->
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>

@endsection
