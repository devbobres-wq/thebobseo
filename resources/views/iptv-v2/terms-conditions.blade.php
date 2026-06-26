@extends('iptv-v2.main')

@section('header')

<title>{{ config('app.name') }} - @lang('index.terms_and_conditions') | IPTV Terms & Conditions 2025 | Best IPTV Subscription Service Provider +210k Live and VOD</title>
<meta name="description" content="Read the Terms & Conditions of {{ config('app.name') }} IPTV subscription service. Learn about payments, refund policy, user conduct, and legal disclaimers.">
<meta name="keywords" content="IPTV Terms and Conditions, IPTV Subscription Policy, IPTV Refund Policy, IPTV Service Rules, IPTV Agreement">
<link rel="canonical" href="{{ url()->current() }}">

<!-- JSON-LD Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ config('app.name') }} Terms & Conditions",
  "description": "Official Terms & Conditions for {{ config('app.name') }} IPTV subscription service including payments, refund policy, and usage rules.",
  "publisher": {
    "@type": "Organization",
    "name": "{{ config('app.name') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('iptv-v2/images/logo.png') }}"
    }
  },
  "mainEntity": {
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What is the refund policy for {{ config('app.name') }} IPTV?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "We offer refunds within a limited period depending on your subscription plan. See our Refund Policy page for details."
        }
      },
      {
        "@type": "Question",
        "name": "Is IPTV service for personal use only?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, our IPTV service is strictly for personal use. Sharing accounts or unauthorized access is prohibited."
        }
      }
    ]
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
      <li><a href="/reseller">@lang('index.reseller')</a></li>
      <li><a href="/blog">@lang('index.blog')</a></li>
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about">@lang('index.about')</a></li>
    </ul>
  </div>
	</div>
</nav>

<nav class="navbar">
  <div class="logo">
    <a href="/support"> 
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} IPTV Terms & Conditions"> 
    </a> 
  </div>
  <div class="site-menu">
    <ul>
      <li><a href="/support">@lang('index.home')</a></li>
      <li><a href="/reseller">@lang('index.reseller')</a></li>
      <li><a href="/blog">@lang('index.blog')</a></li>
      <li><a href="/tickets">@lang('index.tickets')</a></li>
      <li><a href="/contact">@lang('index.contact')</a></li>
      <li><a href="/about">@lang('index.about')</a></li>
    </ul>
  </div>
</nav>

<header class="page-header" style="background:black !important;">
	<div class="container">
	  <h1>IPTV Terms & Conditions – {{ config('app.name') }}</h1>
	</div>
</header>

<main style="margin-top: 400px;">
<section class="content-section">
  <div class="container">
    <div class="row justify-content-center">
		<div class="col-12">
          <div class="section-title">
            <div class="btn-group" role="group" aria-label="Basic example" style="width: 100%; margin: 0 0 25px;">
              <button style="background:#525252;" onclick="window.location.href = '/support';" type="button" class="btn btn-dark btn-lg">
                <i class="fas fa-home"></i> @lang('index.home')
              </button> 
              <button style="background:black;color:white;" onclick="window.location.href = '/support#pricing-tab-content';" type="button" class="btn btn-light btn-lg">
                <i class="fas fa-money-check"></i> @lang('index.offers')
              </button> 
            </div>
            <h2>Terms & Conditions Statement</h2>
            <p>Welcome to the official Terms and Conditions of <strong>{{ config('app.name') }}</strong>, your trusted IPTV subscription provider. Please read carefully before using our services.</p>
          </div>
		</div>

		<div class="col-12">
          <h3>1. Acceptance of Terms</h3>
          <p>By using {{ config('app.name') }} IPTV service, you agree to abide by these Terms & Conditions. If you do not agree, please discontinue using our services.</p>

          <h3>2. Service Description</h3>
          <p>We provide subscription-based IPTV services with access to live TV channels and video-on-demand (VOD). We may update or discontinue features at any time without notice.</p>

          <h3>3. Payment & Subscription</h3>
          <p>Our IPTV plans are subscription-based. Payments are processed securely via credit card, PayPal, or crypto. View our <a href="/refund-policy">Refund Policy</a> for details.</p>

          <h3>4. Refund Policy</h3>
          <p>Refunds are available under specific conditions. Please refer to our <a href="/refund-policy">Refund Policy page</a> for clear terms.</p>

          <h3>5. Fair Use & Account Security</h3>
          <p>Accounts are for personal use only. Sharing or reselling is strictly prohibited. Keep your credentials safe at all times.</p>

          <h3>6. Content Disclaimer</h3>
          <p>We do not host content on our servers. {{ config('app.name') }} is not liable for any third-party content accessed via our platform.</p>

          <h3>7. User Conduct</h3>
          <p>Users must comply with applicable laws. Illegal streaming, piracy, or abuse of the service is strictly forbidden.</p>

          <h3>8. Termination of Service</h3>
          <p>We reserve the right to suspend or terminate accounts that violate our Terms & Conditions without prior notice.</p>

          <h3>9. Limitation of Liability</h3>
          <p>We are not responsible for service interruptions, damages, or losses resulting from use of our IPTV service.</p>

          <h3>10. Governing Law</h3>
          <p>These Terms are governed by applicable international digital service laws. Legal disputes will fall under the jurisdiction of competent courts.</p>

          <p><strong>By using {{ config('app.name') }}, you confirm that you have read, understood, and agree to our Terms & Conditions.</strong></p>

          <p>For related information, check our <a href="/privacy-policy">Privacy Policy</a> and <a href="/contact">Contact Page</a>.</p>
		</div>
    </div>
  </div>
</section>
</main>

@endsection
