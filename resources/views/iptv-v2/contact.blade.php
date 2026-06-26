@extends('iptv-v2.main')

@section('header')
    {{-- ==== Page-unique SEO (no HTML/CSS layout changes) ==== --}}
    <title>{{ config('app.name') }} - @lang('index.contact') | Best IPTV Subscription Service Provider 2026 | 210K+ Live & VOD</title>
    <meta name="description" content="@lang('index.contact'): 24/7 support from {{ config('app.name') }} for IPTV setup, subscriptions, payments, and troubleshooting." />
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Robots: index prod, noindex non-prod --}}
    @if(app()->environment('production'))
      <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
    @else
      <meta name="robots" content="noindex,nofollow">
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ config('app.name') }} - @lang('index.contact')">
    <meta property="og:description" content="Need help with IPTV? Contact {{ config('app.name') }} for quick support.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('iptv-v2/images/logo.png') }}">
    <meta property="og:image:alt" content="{{ config('app.name') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ config('app.name') }} - @lang('index.contact')">
    <meta name="twitter:description" content="Questions about setup, billing, or channels? We’re here to help.">
    <meta name="twitter:image" content="{{ asset('iptv-v2/images/logo.png') }}">

    {{-- Hreflang alternates (keep languages you support) --}}
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @foreach(['en','de','fr','es','nl'] as $lang)
      <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
    @endforeach

    {{-- JSON-LD: ContactPage + Organization --}}
    <script type="application/ld+json">
    {
      "@context":"https://schema.org",
      "@type":"ContactPage",
      "name":"{{ config('app.name') }} — @lang('index.contact')",
      "url":"{{ url()->current() }}",
      "about":{
        "@type":"Organization",
        "name":"{{ config('app.name') }}",
        "url":"{{ config('app.url') }}",
        "logo":"{{ asset('iptv-v2/images/logo.png') }}",
        "brand":"{{ config('app.name') }}",
        "sameAs":[
          "{{ config('app.url') }}"
        ],
        "contactPoint":[{
          "@type":"ContactPoint",
          "contactType":"customer support",
          "email":"bobres.renew@gmail.com",
          "availableLanguage":["en","de","fr","es","nl"]
        }]
      }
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

<header class="page-header"  style="background:black !important	;">
	<div class="container">
	<h1>@lang('index.contact')</h1>
	</div>
</header>

<main style="margin-top: 400px;">
 
<section class="content-section">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title text-center">

          <div class="btn-group" role="group" aria-label="Basic example" style="    width: 100%; margin: 0 0 25px;">
  <button style="background:#525252;" onclick=" window.location.href = '/support';" type="button" class="btn btn-dark btn-lg" title="@lang('index.home')"><i class="fas fa-home"></i>  @lang('index.home')</button> 
  <button style="background:black;color:white;" onclick=" window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg" title="@lang('index.offers')"><i class="fas fa-money-check"></i>  @lang('index.offers')</button> 
</div>

            <p>{{ config('app.name') }} @lang('index.contact_desc')</p>
          </div>
        </div>

		  <div class="col-lg-4">
		  	<div class="contact-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/location.png') }}" alt="Location icon" loading="lazy">
				</figure>
				<h5>@lang('index.contact_f1')</h5>
				<p>P.O Box 83768 
					Dubai Emirates </p>
			  </div>
		  </div>

		  <div class="col-lg-4">
		  	<div class="contact-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/phone.png') }}" alt="Support icon" loading="lazy">
				</figure>
				<h5>@lang('index.contact_f2')</h5>
				<p ><a style="color:blue;" href="https://api.whatsapp.com/send?phone=447482795110" title="@lang('index.contact_f2_desc')">@lang('index.contact_f2_desc')</a> </p> 
			  </div>
		  </div>

		  <div class="col-lg-4">
		  	<div class="contact-box">
			  <figure>
				<img src="{{ asset('iptv-v2/images/mail.png') }}" alt="Email icon" loading="lazy">
				</figure>
				<h5>@lang('index.contact_f3')</h5>
				<p><a style="color:blue;" href="mailto:BOBRES.RENEW@gmail.com" title="Email support">bobres.renew@gmail.com</a> </p>
			  </div>
		  </div>
		</div>   

      <div class="row justify-content-center">

<div class="col-lg-12" onclick="document.getElementById('button-body').click();">
 <div class="contact-box" style="background: #e9477d2e;">
 <figure>
 <img src="{{ asset('iptv-v2/images/phone.png') }}" alt="Contact us icon" loading="lazy">
 </figure>
 <h5>@lang('index.contact_f4')</h5>
 <p>@lang('index.contact_f4_desc')<br>
 </p>
 </div>
</div>
  
    </div>
    </div> 
  </section>

   <style>
 @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

.hero { 
  display: flex;
  align-items: center;
  flex-direction: column;
  justify-content: center;
}

.social-links {
  display: flex;
}

.social-links a {
  width: 80px;
  height: 80px;
  text-align: center;
  text-decoration: none;
  color: #000;
  box-shadow: 0 0 20px 10px rgba(0, 0, 0, 0.05);
  margin: 0 30px;
  border-radius: 50%;
  position: relative;
  overflow: hidden;
  transition: transform 0.5s;
}

.social-links a .fab {
  font-size: 30px;
  line-height: 80px;
  position: relative;
  z-index: 10;
  transition: color 0.5s;
}

.social-links a::after {
  content: '';
  width: 100%;
  height: 100%;
  top: -90px;
  left: 0;
  background: #000;
  background: linear-gradient(-45deg, #ed1c94, #ffec17);
  position: absolute;
  transition: 0.5s;
}

.social-links a:hover::after {
  top: 0;
}

.social-links a:hover .fab {
  color: #fff;
}

.social-links a:hover {
  transform: translateY(-10px);
}
	</style>
@endsection
