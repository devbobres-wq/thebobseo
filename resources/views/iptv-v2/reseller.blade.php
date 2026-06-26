@extends('iptv-v2.main')

@section('header')

<title>{{ config('app.name') }} - @lang('index.reseller') | Best IPTV Subscription Service Provider 2023 | +210k Live and Vods</title>

{{-- Canonical + robots --}}
<link rel="canonical" href="{{ url()->current() }}" />
@if(app()->environment('production'))
  <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
@else
  <meta name="robots" content="noindex,nofollow">
@endif

{{-- Meta description (reseller-focused) --}}
<meta name="description" content="Become an IPTV reseller with {{ config('app.name') }}. Earn high margins, get instant activation, sub-reseller access, 24/7 support, and 4K/FHD channels. See reseller pricing for 10, 20, or 30 credits." />

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ config('app.name') }} — @lang('index.reseller')">
<meta property="og:description" content="Start your IPTV reseller business with {{ config('app.name') }}. Competitive pricing, instant setup, and global 4K/FHD content.">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('iptv-v2/images/money.jpg') }}">
<meta property="og:image:alt" content="IPTV reseller opportunity with {{ config('app.name') }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ config('app.name') }} — @lang('index.reseller')">
<meta name="twitter:description" content="Earn more as an IPTV reseller. Instant activation, 24/7 support, sub-reseller features, and 4K/FHD channels.">
<meta name="twitter:image" content="{{ asset('iptv-v2/images/money1.avif') }}">

{{-- Hreflang alternates (adjust languages as needed) --}}
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
@foreach(['en','de','fr','es','nl'] as $lang)
  <link rel="alternate" hreflang="{{ $lang }}" href="{{ url()->current() }}?lang={{ $lang }}">
@endforeach

{{-- JSON-LD: Organization + OfferCatalog for reseller credits --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "{{ config('app.name') }}",
  "url": "{{ config('app.url') }}",
  "logo": "{{ asset('iptv-v2/images/logo.png') }}",
  "sameAs": []
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "OfferCatalog",
  "name": "IPTV Reseller Credits",
  "itemListElement": [
    {
      "@type": "Offer",
      "name": "10 Credits",
      "price": "489.99",
      "priceCurrency": "EUR",
      "url": "{{ url()->current() }}#pricing-tab-content",
      "category": "Reseller Plan",
      "availability": "http://schema.org/InStock"
    },
    {
      "@type": "Offer",
      "name": "20 Credits",
      "price": "789.99",
      "priceCurrency": "EUR",
      "url": "{{ url()->current() }}#pricing-tab-content",
      "category": "Reseller Plan",
      "availability": "http://schema.org/InStock"
    },
    {
      "@type": "Offer",
      "name": "30 Credits",
      "price": "1089.99",
      "priceCurrency": "EUR",
      "url": "{{ url()->current() }}#pricing-tab-content",
      "category": "Reseller Plan",
      "availability": "http://schema.org/InStock"
    }
  ],
  "url": "{{ url()->current() }}"
}
</script>

{{-- JSON-LD: FAQPage (pulls from your translation keys) --}}
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"FAQPage",
  "mainEntity":[
    {"@type":"Question","name":"@lang('index.res_q_1')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s1')"}},
    {"@type":"Question","name":"@lang('index.res_q_2')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s2')"}},
    {"@type":"Question","name":"@lang('index.res_q_3')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s3')"}},
    {"@type":"Question","name":"@lang('index.res_q_4')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s4')"}},
    {"@type":"Question","name":"@lang('index.res_q_5')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s5')"}},
    {"@type":"Question","name":"@lang('index.res_q_6')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s6')"}},
    {"@type":"Question","name":"@lang('index.res_q_7')","acceptedAnswer":{"@type":"Answer","text":"@lang('index.res_q_s7')"}}
  ]
}
</script>

@endsection


@section('content')

<style>
/* (kept your styles exactly as provided) */
#play-video {
    border: 4px solid;
    border-radius: 50%;
    padding: 6px 11px;
    background: white;
    font-size: 24px;
    color: white;
    border-color: white;
    height: 56px;
    width: 56px;
    display: inline-block;
    vertical-align: middle;
    transition: all 0.3s ease !important;
    -webkit-transition: all 0.3s ease; 
    -moz-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    line-height: 1.5;
    cursor: pointer;
}
#play-video:hover { transform:scale(1.05); -moz-transform:scale(1.05); -webkit-transform:scale(1.05); -o-transform:scale(1.05); }
#play-video i { transition: all 0s ease !important; -webkit-transition: all 0s ease; -moz-transition: all 0s ease; -o-transition: all 0s ease; line-height: 0; }
#play-video:hover { background-color: #ae2f3b; color: #ffffff; }
.youtube-video .modal-dialog { position: absolute; left: 0; right: 0; top: 0; bottom: 0; margin: auto; width: 100%; padding: 0 15px; height: 100%; max-width: 1000px !important; display: flex; flex-direction: column; justify-content: center; }
#video-container { position: relative; padding-bottom: 50%; padding-top: 30px; height: 0; overflow: hidden; }
iframe#youtubevideo { position: absolute; top: 0; left: 0; height: 100%; width: 100%; }
.youtube-video .modal-footer { border: none; text-align: center; display: block; padding: 0; }
.youtube-video .modal-content { background: none !important; border: none; }
.modal-backdrop{ z-index: 1 !important ; }
</style>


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
<nav class="navbar" aria-label="Primary navigation">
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
    <!-- (unchanged) -->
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
<header class="slider">
  <div class="main-slider">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="slide-inner bg-image" data-background="{{ asset('iptv-v2/images/money.jpg') }}"  data-category="{{ config('app.name') }} IPTV Provider - Premium IPTV Provider worldwide">
          <div class="container" data-swiper-parallax="200">
            <h6 class="tagline" title="IPTV Reseller">@lang('index.iptv_reseller')</h6>
            <h2 class="name" title="Become IPTV Reseller and Make Extra Income"  id="main-heading">@lang('index.iptv_reseller_desc1')</h2>
            <ul class="features">
              <li>
                <div class="rate" aria-label="Average profit 70%">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Profit chart">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>70%</b>
                  @lang('index.iptv_reseller_profit') </div>
                <!-- end rate --> 
              </li>
              <li>
                <div class="year">{{ now()->year }}</div>
              </li>
              <li>
                <div class="hd"><b>4K</b>FHD</div>
              </li>
              <li>
                <div class="tags">@lang('index.res_par_fac1')</div>
              </li>
            </ul>
            <p class="description">@lang('index.res_par_fac1_desc')
				</p>
            <a href="https://wa.link/i60tr2" class="play-btn" title="@lang('index.contact_us_now')" rel="noopener nofollow" target="_blank">@lang('index.contact_us_now')</a>  </div>
          <!-- end container --> 
        </div>
        <!-- end slide-inner --> 
      </div>
 

      <!-- end swiper-slide -->
      <div class="swiper-slide">
        <div class="slide-inner" data-background="{{ asset('iptv-v2/images/money1.avif') }}" data-category="{{ config('app.name') }} Summer IPTV Provider - Premium IPTV Provider worldwide" >
        <div class="container" data-swiper-parallax="200">
            <h6 class="tagline">@lang('index.intro_header_4')</h6>
            <h2 class="name">@lang('index.reseller_desc3')</h2>
            <ul class="features">
              <li>
                <div class="rate">
                  <svg class="circle-chart" viewBox="0 0 30 30" width="40" height="40" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Earnings">
                    <circle class="circle-chart__background" stroke="#2f3439" stroke-width="2" fill="none" cx="15" cy="15" r="14"></circle>
                    <circle class="circle-chart__circle" stroke="#4eb04b" stroke-width="2" stroke-dasharray="50,100" cx="15" cy="15" r="14"></circle>
                  </svg>
                  <b>$$</b>
                  @lang('index.becoume_res') </div>
                <!-- end rate --> 
              </li>
              <li>
                <div class="year">{{ now()->year }}</div>
              </li>
              <li>
                <div class="hd"><b>4K</b>FHD</div>
              </li>
              <li>
                <div class="tags">@lang('index.intro_desc_4_b')</div>
              </li>
            </ul>
            <p class="description">@lang('index.iptv_reseller_desc2')
				</p>
            <a href="https://wa.link/i60tr2" class="play-btn" title="@lang('index.contact_us_now')" rel="noopener nofollow" target="_blank">@lang('index.contact_us_now')</a>  </div>
          <!-- end container --> 
        </div>
        <!-- end slide-inner --> 
      </div>
      <!-- end swiper-slide --> 
    </div>
    <!-- end swiper-wrapper -->
    <div class="swiper-pagination" aria-label="Slider pagination"></div>
    <!-- end swiper-pagination --> 
  </div>
  <!-- end main-slider --> 
</header>
<!-- end slider -->
<main>



<section class="content-section" id="feacutes">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title">
			  <h6>@lang('index.res_par_deader2')</h6>
            <h2>@lang('index.res_par_header')</h2>
          </div>
          <!-- end section-title --> 
        </div>
        <!-- end col-12 -->
		  <div class="col-lg-12">
		  	<p>@lang('index.res_par_desc')</p>
		  </div>
		  <!-- end col-7 -->
	 
		  <!-- end col-5 -->
		  <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>@lang('index.res_par_fac1')</h5>
			  <p>@lang('index.res_par_fac1_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>@lang('index.res_par_fac2')</h5>
			 <p>@lang('index.res_par_fac1') @lang('index.res_par_fac1_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>Sub-Reseller Service</h5>
			 <p>@lang('index.res_par_fac3_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>


      <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>@lang('index.res_par_fac4')</h5>
			 <p>@lang('index.res_par_fac4_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>@lang('index.res_par_fac5')</h5>
			 <p>@lang('index.res_par_fac5_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  <div class="support-box" style="background: #f1f1f1;" >
			  <i class="lni lni-folder" aria-hidden="true"></i>
			  <h5>@lang('index.res_par_fac6')</h5>
			  <p>@lang('index.res_par_fac6_desc')</p>
			  </div>
			  <!-- end support-box -->
		  </div>
		  <!-- end col-4 -->
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>



 
<section class="content-section">
    <div class="container">
      <div class="row">
		 <div class="col-12">
          <div class="section-title text-center">
            <h2>@lang('index.res_pare_become_header')</h2>
			<p>@lang('index.res_pare_become_desc1').</p>
          </div>
          <!-- end section-title --> 
        </div>
        <!-- end col-12 -->
		  <div class="col-md-4">
		  	<div class="icon-box">
			  	<figure>
				<img src="{{ asset('iptv-v2/images//icon01.png') }}" alt="{{ config('app.name') }} reseller step 1 icon" loading="lazy">
				</figure>
				<h5>@lang('index.res_pare_become_stp1_header')</h5>
				<p>@lang('index.res_pare_become_stp1_desc')</p>
			  </div>
			  <!-- end icon-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  	<div class="icon-box">
			  	<figure>
				<img src="{{ asset('iptv-v2/images//icon02.png') }}" alt="{{ config('app.name') }} reseller step 2 icon" loading="lazy">
				</figure>
				<h5>@lang('index.res_pare_become_stp2_header')</h5>
        <p>@lang('index.res_pare_become_stp2_desc')</p> 
			  </div>
			  <!-- end icon-box -->
		  </div>
		  <!-- end col-4 -->
		  <div class="col-md-4">
		  	<div class="icon-box">
			  	<figure>
				<img src="{{ asset('iptv-v2/images//icon03.png') }}" alt="{{ config('app.name') }} reseller step 3 icon" loading="lazy">
				</figure>
				<h5>@lang('index.res_pare_become_stp3_header')</h5>
        <p>@lang('index.res_pare_become_stp3_desc')</p> 
			  </div>
			  <!-- end icon-box -->
		  </div>
		  <!-- end col-4 -->
		</div>
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>


 
<!-- end content-section -->
<section class="content-section" data-background="#111111">
   <div class="container">
      <div class="col-12">
         <div class="section-title text-center light">
            <h2 title="Yeah IPTV is one of the best IPTV services in the cost-effective category. The base plan starts at 19.99 EUR (€21 approximately)">@lang('index.pricing_header')</h2>
         </div>
         <!-- end section-title --> 
      </div>
      <div class="tab-content pricing-tab-content" id="pricing-tab-content">
         <div class="tab-pane active" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
            <div class="row">
               <div class="col-md-4">
                  <div class="card pricing-card pricing-card-highlighted">
                     <div class="card-body">
                        <h3 class="pricing-plan-title d-flex align-items-center">10 @lang('index.credits') <span
                           class="badge badge-pill offer-badge ml-auto">50% off</span></h3>
                        <p class="h1 pricing-plan-cost">489<span class="price_after_comma">.99</span> <span class="currency">EUR</span></p>
                        <ul class="pricing-plan-features">
                           @lang('index.res_facs')
                        </ul>
                        <div class="text-center" style="margin: 0 0 3%;"> 
                           <a href="https://wa.link/zylie9" class="pricing-plan-link" id="btn-apple-dark" title="@lang('index.contact_us_now')" target="_blank" rel="noopener nofollow">@lang('index.contact_us_now')</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="card pricing-card">
                     <div class="card-body">
                        <h3 class="pricing-plan-title d-flex align-items-center">20 @lang('index.credits') <span class="badge badge-pill offer-badge ml-auto">35% off</span></h3>
                        <p class="h1 pricing-plan-cost">789<span class="price_after_comma">.99</span> <span class="currency">EUR</span></p>
                        <ul class="pricing-plan-features">
                           @lang('index.res_facs')
                        </ul>
                        <div class="text-center" style="margin: 0 0 3%;">
                           <a href="https://wa.link/23yqa2" class="pricing-plan-link" id="btn-apple-dark" title="@lang('index.contact_us_now')" target="_blank" rel="noopener nofollow">@lang('index.contact_us_now')</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="card pricing-card">
                     <div class="card-body">
                        <h3 class="pricing-plan-title d-flex align-items-center">30 @lang('index.credits')<span
                           class="badge badge-pill offer-badge ml-auto">25% off</span></h3>
                        <p class="h1 pricing-plan-cost">
                           1089<span class="price_after_comma">.99</span> <span class="currency">EUR</span>
                        </p>
                        <ul class="pricing-plan-features">
                           @lang('index.res_facs')      
                        </ul>
                        <div class="text-center" style="margin: 0 0 3%;">
                           <a href="https://wa.link/tmsdz8" class="pricing-plan-link" id="btn-apple-dark" title="@lang('index.contact_us_now')" target="_blank" rel="noopener nofollow">@lang('index.contact_us_now')</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- end container --> 
</section>

<section class="content-section" data-background="white">
    <div class="container">
      <div class="row justify-content-center">
			 <div class="col-12">
          <div class="section-title text-center">
	          <h2 title="@lang('index.faq')">@lang('index.faq')</h2>
          </div>
        </div>
        <div class="container"> 
            <div class="row">
                <div class="col-md-12">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne"  title="@lang('index.queston1')">
                                    @lang('index.res_q_1')</a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in show"  role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                  <p>@lang('index.res_q_s1')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFive">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive"  title="@lang('index.queston5')">
                                    @lang('index.res_q_2')</a>
                                </h4>
                            </div>
                            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
                                <div class="panel-body">
                                    <p>@lang('index.res_q_s2')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingSex">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSex" aria-expanded="false" aria-controls="collapseSex"  title="@lang('index.queston6')">
                                    @lang('index.res_q_3')</a>
                                </h4>
                            </div>
                            <div id="collapseSex" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSex">
                                <div class="panel-body">
                                    <p>@lang('index.res_q_s3')</p>
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingsiven">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapsesiven" aria-expanded="false" aria-controls="collapsesiven"  title="@lang('index.queston6')">
                                    @lang('index.res_q_4')</a>
                                </h4>
                            </div>
                            <div id="collapsesiven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingsiven">
                                <div class="panel-body">
                                  @lang('index.res_q_s4')
                                </div>
                            </div>
                        </div>

                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingTwo">
                                <h4 class="panel-title" >
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"  title="@lang('index.queston2')">
                                    @lang('index.res_q_5')</a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="panel-body">
                                    <p>@lang('index.res_q_s5')</p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingThree">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree"  title="@lang('index.queston3')">
                                    @lang('index.res_q_6')</a>
                                </h4>
                            </div>
                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="panel-body">
                                    <p>@lang('index.res_q_s6')</p>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingFour">
                                <h4 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour"  title="@lang('index.queston4')">
                                    @lang('index.res_q_7')</a>
                                </h4>
                            </div>
                            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                                <div class="panel-body">
                                  <p>@lang('index.res_q_s7')</p>
                               </div>
                            </div>
                        </div>
                    </div>
                </div><!--- END COL -->
            </div><!--- END ROW -->
    </div>
		</div>   
      <!-- end row --> 
    </div>
    <!-- end container --> 
  </section>



  <section class="content-section">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="section-title">
            <h2>@lang('index.res_more_panel')</h2>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="category-thumb">
            <figure class="category-image">
              <img src="{{ asset('iptv-v2/images/PRODUIT1.png') }}" alt="{{ config('app.name') }} reseller panel 1 EU/US/CA" loading="lazy">
            </figure>
            <div class="category-content">
              <div class="play-btn"><!-- kept commented --></div>
              <small class="details">PANEL 1 <span>-</span> EU/US/CA</small>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="category-thumb">
            <figure class="category-image">
              <img src="{{ asset('iptv-v2/images/PRODUIT1.png') }}" alt="{{ config('app.name') }} reseller panel 2 EU/US/CA" loading="lazy">
            </figure>
            <div class="category-content">
              <div class="play-btn"><!-- kept commented --></div>
              <small class="details">PANEL 2 <span>-</span> EU/US/CA</small>
            </div>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="category-thumb">
            <figure class="category-image">
              <img src="{{ asset('iptv-v2/images/PRODUIT1.png') }}" alt="{{ config('app.name') }} reseller panel 3 Africa/Asia" loading="lazy">
            </figure>
            <div class="category-content">
              <div class="play-btn"><!-- kept commented --></div>
              <small class="details">PANEL 3 <span>-</span> Africa/Asia</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


{{-- Modal remains commented as in your original --}}
{{-- 
<div class="modal fade youtube-video" id="myModal" tabindex="-1"  aria-labelledby="myModalLabel">
  ...
</div>
--}}

@endsection