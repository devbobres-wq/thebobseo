@extends('iptv-v2.main')

@section('header')
<title>{{ config('app.name') }} - @lang('index.tickets') | Best IPTV Subscription Service Provider 2023 | +210k Live and Vods</title>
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
      <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="{{ config('app.name') }} - IPTV Service"> 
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
    <h1>@lang('index.tickets')</h1>
  </div>
</header>

<main style="margin-top: 400px;">
<section class="content-section" style="background:#f7f7f7;">
  <div class="container">	
    <div class="row justify-content-center">
      <div class="col-12 text-center">
        <div class="section-title">
          <h2>@lang('index.ticket_header')</h2>
          <p>@lang('index.ticket_desc')</p>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="contact-form">
          <div class="form-group">
            <input type="text" id="ordernumber" placeholder="@lang('index.ticket_order_number')">
          </div>
          <div class="form-group">
            <input type="email" id="email" placeholder="Email" required>
          </div>
          <div class="form-group">
            <select id="Subject" required>
              <option>@lang('index.ticket_select')</option>
              <option value="subscribed-no-order">@lang('index.ticket_select_1')</option>
              <option value="subscribed-no-service">@lang('index.ticket_select_2')</option>
              <option value="interested-reselling">@lang('index.ticket_select_3')</option>
              <option value="need-informations">@lang('index.ticket_select_4')</option>
              <option value="need-trial">@lang('index.ticket_select_5')</option>
              <option value="other">@lang('index.ticket_select_6')</option>
            </select>
          </div>
          <div class="form-group">
            <textarea id="message" placeholder="@lang('index.ticket_ur_message')" required style="color:black;"></textarea>
          </div>
          <div class="form-group">
            <button id="submit_button" type="button" class="form-control">@lang('index.ticket_send_mmessage')</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.getElementById('submit_button').addEventListener('click', function() {
    // Optional: collect form values
    const orderNumber = document.getElementById('ordernumber').value;
    const email = document.getElementById('email').value;
    const subject = document.getElementById('Subject').value;
    const message = document.getElementById('message').value;

    // You could send them to your API here with fetch(), but even if it fails we redirect.
    // Example (not required):
    /*
    fetch('/api/tickets', {
        method: 'POST',
        body: JSON.stringify({ orderNumber, email, subject, message }),
        headers: { 'Content-Type': 'application/json' }
    }).finally(() => {
        window.location.href = "https://api.whatsapp.com/send?phone=447482795110";
    });
    */
    
    // Force redirect to WhatsApp, no matter what
    window.location.href = "https://api.whatsapp.com/send?phone=447482795110";
});
</script>
@endsection
