<!doctype html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#e90101"/>

  {{-- ───────────────────────── SEO BASICS ───────────────────────── --}}
  {{-- Use noindex on non-production to avoid accidental indexing --}}
  @if(app()->environment('production'))
    <meta name="robots" content="index,follow">
  @else
    <meta name="robots" content="noindex,nofollow">
  @endif

  {{-- Allow per-page meta/title overrides from child views --}}
  @yield('header')

  {{-- Site verification (kept) --}}
  <meta name="google-site-verification" content="aytlY3Oa4NpDfJYS6Sqn1-XvpO9tTWdBDOpPOXT5wbo">
  <meta name="msvalidate.01" content="CE6089767601659EE44E0CBDC63A40E6">
  <meta name="author" content="Degitalhub">

  {{-- CSP upgrade-insecure (kept) --}}
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

  {{-- Fallbacks if a child view didn’t set them --}}
  @php
    $pageTitle  = $pageTitle  ?? (config('app.name').' | Best IPTV Subscription 2026 | 210K+ Live TV & VOD');
    $pageDesc   = $pageDesc   ?? ('Looking for the best IPTV subscription in 2026? '.config('app.name').' offers 210K+ Live TV & VOD, including sports, movies, series & international content. Fast, reliable & affordable IPTV with 24/7 support.');
    $pageImage  = $pageImage  ?? asset('iptv-v2/images/logo.png');
    $canonical  = $canonical  ?? url()->current();
  @endphp
  <title>{{ $pageTitle }}</title>
  <link rel="canonical" href="{{ $canonical }}"/>

  {{-- Open Graph --}}
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="{{ config('app.name') }}">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $pageDesc }}">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:image" content="{{ $pageImage }}">

  {{-- Twitter Card (single card declaration) --}}
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $pageTitle }}">
  <meta name="twitter:description" content="{{ $pageDesc }}">
  <meta name="twitter:image" content="{{ $pageImage }}">

  {{-- Favicons --}}
  <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('iptv-v2/icoapple-touch-icon-144-precomposed.png') }}">
  <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('iptv-v2/icoapple-touch-icon-114-precomposed.png') }}">
  <link rel="apple-touch-icon" sizes="72x72"  href="{{ asset('iptv-v2/icoapple-touch-icon-72-precomposed.png') }}">
  <link rel="apple-touch-icon"               href="{{ asset('iptv-v2/icoapple-touch-icon-57-precomposed.png') }}">
  <link rel="shortcut icon"                  href="{{ asset('iptv-v2/ico/favicon.png') }}">

  {{-- CSS (no blocking 3rd-party themes) --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/lineicons.css') }}">
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/fancybox.min.css') }}">
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/swiper.min.css') }}">
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/style.css') }}">

  {{-- Valid JSON-LD (removed comments + trailing commas) --}}
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "{{ config('app.name') }}",
    "description": "High-quality IPTV service with a wide range of channels",
    "url": "{{ config('app.url') }}",
    "logo": "{{ asset('iptv-v2/images/logo.png') }}",
    "provider": {
      "@type": "Organization",
      "name": "{{ config('app.name') }}",
      "url": "{{ config('app.url') }}",
      "logo": "{{ asset('iptv-v2/images/logo.png') }}"
    },
    "serviceType": "TV",
    "areaServed": "Global"
  }
  </script>

  {{-- Google Ads (kept) --}}
  <script async src="https://www.googletagmanager.com/gtag/js?id=AW-647729613"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'AW-647729613');
  </script>

  {{-- Tidio chat (async, non-blocking) --}}
  <script src="//code.tidio.co/cwelfhzkea60d0tpbggpuuupnzjbsjml.js" async></script>
</head>

<body>
  {{-- Optional global spinner (will be hidden by vanilla JS below).
       If you render a spinner inside page content, it’s still safe. --}}
  <div id="spinner" class="spinner" role="status" aria-live="polite" aria-label="Loading"></div>

  @yield('content')

  {{-- ───────────────────────── FOOTER ───────────────────────── --}}
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <h5 class="call-us" title="{{ config('app.name') }}">{{ config('app.name') }} <strong>@lang('index.iptv_service').</strong></h5>
          <p>{{ config('app.name') }} @lang('index.iptv_desc')</p>

          <div class="language">
            <i class="fas fa-globe-asia" style="color:black;"></i>
            <select class="selectpicker" data-width="fit" id="select_lang" onchange="changeLang()">
              <option style="color:black;" value="en" {{ session()->get('locale') == 'en' ? 'selected' : '' }}>English</option>
              <option style="color:black;" value="de" {{ session()->get('locale') == 'de' ? 'selected' : '' }}>Deutsch</option>
              <option style="color:black;" value="fr" {{ session()->get('locale') == 'fr' ? 'selected' : '' }}>français</option>
              <option style="color:black;" value="es" {{ session()->get('locale') == 'es' ? 'selected' : '' }}>español</option>
              <option style="color:black;" value="nl" {{ session()->get('locale') == 'nl' ? 'selected' : '' }}>Nederlands</option>
            </select>
          </div>
        </div>

        <div class="col-lg-2 offset-lg-1 col-md-4">
          <h6 class="widget-title">{{ config('app.name') }}</h6>
          <ul class="footer-menu">
            <li><a href="/support">@lang('index.home')</a></li>
            <li><a href="/tickets">Tickets</a></li>
            <li><a href="/reseller">@lang('index.reseller')</a></li>
            <li><a href="/blog">@lang('index.blog')</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-4">
          <h6 class="widget-title">@lang('index.support')</h6>
          <ul class="footer-menu">
            <li><a href="/faq">FAQ</a></li>
            <li><a href="/about">@lang('index.about')</a></li>
            <li><a href="/reviews">@lang('index.reviews') <i class="lni lni-question-circle"></i></a></li>
            <li><a href="/contact">@lang('index.contact')</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-4">
          <h6 class="widget-title">@lang('index.policies')</h6>
          <ul class="footer-menu">
            <li><a href="/privacy-policy">@lang('index.privacy_policy')</a></li>
            <li><a href="/terms-conditions">@lang('index.terms_and_conditions')</a></li>
            <li><a href="/refund-policy">@lang('index.refund_policy')</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  {{-- ───────────────────────── SCRIPTS (ORDER MATTERS) ───────────────────────── --}}
  {{-- jQuery FIRST (so $ exists for plugins below) --}}
  <script src="{{ asset('iptv-v2/js/jquery.js') }}"></script>

  {{-- Plugins that depend on jQuery --}}
  <script src="{{ asset('iptv-v2/js/slick.js') }}"></script>
  <script src="{{ asset('iptv-v2/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('iptv-v2/js/swiper.min.js') }}"></script>
  <script src="{{ asset('iptv-v2/js/fancybox.min.js') }}"></script>
  <script src="{{ asset('iptv-v2/js/popper.js') }}"></script>

  {{-- Your site script (keep after jQuery). If it touches DOM, it should be inside DOMContentLoaded/jQuery ready. --}}
  <script src="{{ asset('iptv-v2/js/scripts.js') }}"></script>

  {{-- Floating WhatsApp assets (kept) --}}
  <script src="{{ asset('iptv-v2/js/floating-wpp.min.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('iptv-v2/css/floating-wpp.min.css') }}">

  {{-- Spinner hide (vanilla). Works even if jQuery fails.
       1) Hide on window load
       2) Also hide after 1.5s as a safety net --}}
  <script>
  (function () {
    function hideSpinner() {
      var s = document.querySelector('.spinner');
      if (s) {
        s.style.display = 'none';
        s.setAttribute('aria-hidden', 'true');
      }
    }
    window.addEventListener('load', hideSpinner);
    document.addEventListener('DOMContentLoaded', function () {
      setTimeout(hideSpinner, 1500);
    });
  })();
  </script>

  {{-- Language switch:
       Uses named route changeLang if it exists, otherwise falls back to /lang/change --}}
  <script>
  function changeLang() {
    var lang = document.getElementById('select_lang').value;
    var fallback = "{{ url('/lang/change') }}";
    @if (Route::has('changeLang'))
      var url = "{{ route('changeLang') }}";
    @else
      var url = fallback;
    @endif
    window.location.href = url + "?lang=" + encodeURIComponent(lang);
  }
  </script>

  {{-- Contact form & newsletter (wrapped so $ is defined) --}}
  <script>
  (function(){
    if (!window.jQuery) return; // if jquery not loaded, skip silently

    jQuery(function($){

      // Contact form
      $('#submit_button').on('click', function () {
        var order_number = $('#ordernumber').val();
        var subject = $('#Subject').val();
        var email = $('#email').val();
        var message = $('#message').val();
        if (message && subject && email) {
          fetch('/api/contact/message', {
            method: 'POST',
            headers: { 'content-type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ order_number, subject, email, message })
          })
          .then(function(r){ return r.ok ? r : Promise.reject(r); })
          .then(function(){
            $('#error_message').hide();
            $('#ordernumber, #email, #message').val('');
            alert('Message sent');
          })
          .catch(function(){
            $('#error_message').text('Contact Message Failed!').show();
          });
        } else {
          $('#error_message').text('All fields are required!').show();
        }
      });

      // Newsletter — fixed domain typo (added the missing dot)
      $('#subscribe-button').on('click', function () {
        var email = $('#ubscribe-email').val();
        if (!email) { alert('Email field is required!'); return; }
        fetch('https://www.bobres-tv.com/api/subscribe/email', {
          method: 'POST',
          headers: { 'content-type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: JSON.stringify({ email: email })
        })
        .then(function(r){ return r.ok ? r : Promise.reject(r); })
        .then(function(){
          $('#error_message').hide();
          $('#ubscribe-email').val('');
          alert('Subscribed successfully');
        })
        .catch(function(){
          $('#error_message').text('Subscribe failed!').show();
        });
      });

      // Slick logos (guarded)
      if ($('.customer-logos').length) {
        $('.customer-logos').slick({
          slidesToShow: 6, slidesToScroll: 1, autoplay: true, autoplaySpeed: 1500,
          arrows: false, dots: false, pauseOnHover: false,
          responsive: [
            { breakpoint: 768, settings: { slidesToShow: 4 } },
            { breakpoint: 520, settings: { slidesToShow: 3 } }
          ]
        });
      }

      // Price calculator (guarded)
      (function setUpPrice(){
        var $pkg = $('#package'), $qty = $('#multidevicex'), $time = $('#periods');
        if (!$pkg.length || !$qty.length || !$time.length) return;

        function setPrice(){
          var itemPrice = parseFloat($pkg.val() || '0');
          var qty = parseInt($qty.val() || '1', 10);
          var time = parseInt($time.val() || '12', 10);

          var fees = Math.round(0.35 + (itemPrice * 4.4 / 100), 2);
          var priceStepOne = itemPrice + ((itemPrice * 79.42 / 100) * (qty - 1)) - fees;

          if (time === 6)      priceStepOne = priceStepOne * 0.80;
          else if (time === 3) priceStepOne = priceStepOne * 0.70;

          var txt = time + " Months " + $('#package option:selected').text() + " Service for " + (qty - 1) + " devices";
          var qq  = qty - 1;

          $('#pricevalue, #pricevalue_livechat_dixxs').text(priceStepOne.toFixed(2) + " euro");

          var a  = document.getElementById('pricevalueMM');
          var bc = document.getElementById('pricevalue_livechat_dis');
          if (bc) bc.href = "https://www.bob-tech.xyz/en/v23/payments?price=" + priceStepOne.toFixed(2) + "&txt=" + encodeURIComponent(txt) + "&tested=0&source={{ config('app.name') }}";
          if (a)  a.href  = "/product-details?x=&name=" + encodeURIComponent(txt) + "&price=" + priceStepOne.toFixed(2) + "&devices_item=" + qq + "&duration_item_months=" + time;

          return [priceStepOne.toFixed(2), txt];
        }

        setPrice();
        $pkg.on('change', setPrice);
        $qty.on('change', setPrice);
        $time.on('change', setPrice);
      })();

      // CountTo guards
      (function(){
        if (!$('.timer').length) return;
        $('.count-number').data('countToOptions', {
          formatter: function (value, options) {
            return value.toFixed(options.decimals).replace(/\B(?=(?:\d{3})+(?!\d))/g, ',');
          }
        });
        $('.timer').each(function(){
          var $this = $(this), opts = $.extend({}, $this.data('countToOptions') || {});
          if (typeof $this.countTo === 'function') $this.countTo(opts);
        });
      })();

      // YouTube helpers (guarded)
      (function(){
        var $playBtn = $('.play-button'), $youtube = $('#youtubevideo'), $modal = $('#myModal');
        if (!$playBtn.length || !$youtube.length) return;

        $playBtn.on('click', function(){
          var url = $(this).data('url');
          $youtube.attr('src', url);
        });
        $('#close-video').on('click', function(){ $youtube.attr('src', ''); });
        $(document).on('hidden.bs.modal', '#myModal', function(){ $youtube.attr('src', ''); });
      })();

    }); // jQuery ready
  })();
  </script>

  {{-- Cookie banner (kept) --}}
  <script>
  var _iub = _iub || [];
  _iub.csConfiguration = {"askConsentAtCookiePolicyUpdate":true,"countryDetection":true,"enableLgpd":true,"enableUspr":true,"floatingPreferencesButtonDisplay":"bottom-right","lang":"en","lgpdAppliesGlobally":false,"perPurposeConsent":true,"siteId":3112088,"whitelabel":false,"cookiePolicyId":90573308,"banner":{"acceptButtonCaptionColor":"#FFFFFF","acceptButtonColor":"#0073CE","acceptButtonDisplay":true,"backgroundColor":"#FFFFFF","backgroundOverlay":true,"closeButtonDisplay":false,"customizeButtonCaptionColor":"#4D4D4D","customizeButtonColor":"#DADADA","customizeButtonDisplay":true,"explicitWithdrawal":true,"listPurposes":false,"position":"bottom","rejectButtonCaptionColor":"#FFFFFF","rejectButtonColor":"#0073CE","rejectButtonDisplay":true,"showPurposesToggles":false,"textColor":"#000000","content":"By clicking “Accept All Cookies”, you agree to the storing of cookies on your device to enhance site navigation, analyze site usage, and assist in our marketing efforts."}};
  </script>

  {{-- Product details URL param sync (guarded + safe) --}}
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    try {
      var params = new URL(window.location.href).searchParams;
      var name = params.get('name');
      var price = params.get('price');
      var numDevices = params.get('devices_item');
      var duration = params.get('duration_item_months');

      function setText(id, text){
        var el = document.getElementById(id);
        if (el && text != null) el.innerHTML = text;
      }

      if (name)     setText('name_item', (name || '').toUpperCase());
      if (price)    setText('price_item', price + ' EUR');
      if (numDevices) setText('devices_item', numDevices + ' {{ __("index.devices") }}');
      if (duration) {
        setText('duration_item_months', duration + ' {{ __("index.months") }}');
        setText('duration_item', ' / ' + duration + ' {{ __("index.months") }}');
        setText('duration_item_months_', duration + ' {{ __("index.months") }}');
      }
    } catch (e) {
      // fail silently
    }
  });

  // Modal helpers (guarded)
  (function(){
    function byId(id){ return document.getElementById(id); }
    window.showModal = function () {
      var m = byId('exampleModal'), b = byId('blur-overlay');
      if (m) m.style.display = 'block';
      if (b) b.style.display = 'block';
    };
    document.addEventListener('DOMContentLoaded', function(){
      if (!window.jQuery) return;
      jQuery(document).on('hidden.bs.modal', '#exampleModal', function () {
        var m = document.getElementById('exampleModal'), b = document.getElementById('blur-overlay');
        if (m) m.style.display = 'none';
        if (b) b.style.display = 'none';
      });
    });
  })();
  </script>


<script>
  // Make sure we always have a way to hide the spinner:
  (function(){
    // mark spinner for CSS fallback timer too
    var s = document.getElementById('spinner'); if (s) s.classList.add('js-fallback');

    // When DOM is ready, mark body as ready; when all assets load, mark as loaded
    document.addEventListener('DOMContentLoaded', function(){ document.documentElement.classList.add('dom-ready'); });
    window.addEventListener('load', function(){
      document.body.classList.add('loaded');               // CSS hides spinner
      if (s) { s.style.display = 'none'; }                 // hard kill (extra)
    });

    // Ultimate safety: after 2500ms, hide it even if 'load' didn’t fire
    setTimeout(function(){
      document.body.classList.add('loaded');
      if (s) { s.style.display = 'none'; s.setAttribute('aria-hidden','true'); }
    }, 2500);
  })();
</script>


</body>
</html>
