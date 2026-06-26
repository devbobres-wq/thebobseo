<!-- Back To Top -->
<button id="gt-back-top" class="gt-back-to-top color-5" aria-label="{{ __('header.back_to_top') }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="20" height="20" fill="currentColor">
  <path d="M182.6 137.4l128 128c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L192
           225.9V456c0 13.3-10.7 24-24 24s-24-10.7-24-24V225.9l-84.7 84.7c-9.4 9.4-24.6
           9.4-33.9 0s-9.4-24.6 0-33.9l128-128c9.4-9.4 24.6-9.4 33.9 0z"/>
</svg>

</button>

<!-- Offcanvas Area -->
<div class="fix-area">
  <div class="offcanvas__info style-5">
    <div class="offcanvas__wrapper">
      <div class="offcanvas__content">
        <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
          <div class="offcanvas__logo">
            <a href="{{ url('/') }}">
              <img src="{{ asset('assets/client/img/logo/logotype.avif') }}" alt="{{ $settings->company_name }} logo">
            </a>
          </div>
          <div class="offcanvas__close">
            <button aria-label="{{ __('header.close_menu') }}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512" width="20" height="20" fill="currentColor">
  <path d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28
           75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256
           9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.19 12.28 44.48 0L176 322.72
           276.07 422.79c12.28 12.28 32.19 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"/>
</svg>
</button>
          </div>
        </div>

        <p class="text d-none d-xl-block">
          {!! __('header.offcanvas.description', [
            'company' => $settings->company_name,
            'email'   => $settings->contact_email,
            'phone'   => $settings->contact_phone
          ]) !!}
        </p>

        <div class="mobile-menu style-2 fix mb-3"></div>
        <div class="offcanvas__contact pt-5">
          <ahref="https://www.youtube.com/watch?v=cYyA8MzsdCc" class="gt-theme-btn">{{ __('header.buttons.get_demo') }}</a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas__overlay"></div>

<!-- Header -->
<header id="header-sticky" class="header-5">
  <div class="container">
    <div class="mega-menu-wrapper">
      <div class="header-main">

        <!-- Logo -->
        <div class="logo d-flex align-items-center">
          <a href="{{ url('/') }}" class="header-logo d-flex align-items-center" aria-label="{{ $settings->company_name }} Homepage">
            <img src="{{ asset('assets/client/img/logo/logotype.avif') }}" alt="{{ $settings->company_name }} logo" class="logo-black me-2">
            <span id="logo-text" class="logo-text">{{ $settings->company_name }}</span>
          </a>
        </div>

        <!-- Navigation -->
        <div class="mean__menu-wrapper">
          <div class="main-menu">
            <nav id="mobile-menu" aria-label="Main Navigation">
              <ul>
                <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="{{ url('/') }}">{{ __('header.menu.home') }}</a></li>
                <li class="{{ request()->is('solutions*') ? 'active' : '' }}"><a href="{{ url('/solutions') }}">{{ __('header.menu.services') }}</a></li>
                <li class="{{ request()->is('pricing') ? 'active' : '' }}"><a href="{{ url('/pricing') }}">{{ __('header.menu.pricing') }}</a></li>
                <li class="{{ request()->is('contact') ? 'active' : '' }}"><a href="{{ url('/contact') }}">{{ __('header.menu.contact') }}</a></li>
                <li class="{{ request()->is('about') ? 'active' : '' }}"><a href="{{ url('/about') }}">{{ __('header.menu.about') }}</a></li>
              </ul>
            </nav>
          </div>
        </div>

        <!-- Header Right -->
        <div class="header-right d-flex justify-content-end align-items-center">
          <div class="header-button">

{{-- === Language Switcher (icon-only, vertical, centered) === --}}
<style>
  /* ===== theme tokens (light/dark aware) ===== */
  .lang-switcher{
    --bg:#fff; --fg:#0f172a; --bd:#e5e7eb; --hover:#f3f4f6; --ring:#6366f1; --shadow:0 10px 30px rgba(0,0,0,.10);
    position:relative; z-index:60; font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial;
  }
  @media (prefers-color-scheme: dark){
    .lang-switcher{ --bg:#0b1220; --fg:#e5e7eb; --bd:#1f2937; --hover:#0f172a; --shadow:0 14px 36px rgba(0,0,0,.55); }
  }

  /* trigger button (icon + chevron, no label) */
  .lang-btn{
    display:flex; align-items:center; gap:.5rem;
    padding:.45rem .7rem; background:var(--bg);
    border:1px solid var(--bd); border-radius:999px;
    box-shadow:0 1px 2px rgba(0,0,0,.05); color:var(--fg);
    cursor:pointer; transition:border-color .18s ease, box-shadow .18s ease, transform .06s ease;
  }
  .lang-btn:hover{ border-color:#cbd5e1; }
  .lang-btn:active{ transform:translateY(1px); }
  .lang-btn img{ width:22px; height:22px; border-radius:999px; display:block; object-fit:cover; }
  .lang-btn svg{ transition:transform .18s ease; }
  .lang-btn[aria-expanded="true"] svg{ transform:rotate(180deg); }

  /* dropdown panel */
  .lang-menu{
    position:absolute; right:0; top:calc(100% + 8px);
    background:var(--bg); border:1px solid var(--bd); border-radius:12px;
    padding:.4rem; width:clamp(56px, 10vw, 80px); /* compact, icon-only */
    max-height:min(60vh, 480px); overflow:auto; box-shadow:var(--shadow);
  }

  /* vertical list like a select (one item per row) */
  .lang-grid{
    display:flex !important; flex-direction:column !important; align-items:stretch !important;
    gap:.3rem !important; grid-template-columns:none !important; grid-auto-flow:unset !important;
  }

  /* icon-only option */
  .lang-flag{
    display:flex; align-items:center; justify-content:center; /* center the image perfectly */
    width:100%; height:42px;                                  /* good touch target */
    background:transparent; border:1px solid var(--bd); border-radius:.6rem;
    cursor:pointer; transition:background .12s ease, border-color .12s ease, transform .06s ease;
    text-align:center; padding:0;
  }
  .lang-flag img{ width:24px; height:24px; border-radius:999px; display:block; margin:0 auto; }
  .lang-flag:hover{ background:var(--hover); border-color:#d1d5db; }
  .lang-flag:active{ transform:translateY(1px); }
  .lang-flag.is-active{
    outline:2px solid var(--ring); outline-offset:0;
    border-color:transparent;
    background:linear-gradient(var(--bg), var(--bg)) padding-box,
               linear-gradient(135deg,#6366f1,#22d3ee) border-box;
    border:2px solid transparent;
  }

  /* scrollbar niceness */
  .lang-menu{ scrollbar-width:thin; scrollbar-color:#c7c9d1 transparent; }
  .lang-menu::-webkit-scrollbar{ width:8px; }
  .lang-menu::-webkit-scrollbar-thumb{ background:#c7c9d1; border-radius:10px; }

  /* bigger targets on touch screens */
  @media (pointer:coarse){
    .lang-flag{ height:48px; }
    .lang-btn img{ width:24px; height:24px; }
  }

#mobile-menu ul li a {
    color: #000 !important;
}



  .visually-hidden{ position:absolute!important; height:1px; width:1px; overflow:hidden; clip:rect(1px,1px,1px,1px); white-space:nowrap; border:0; padding:0; margin:-1px; }
</style>

@php
  // Map locale -> ISO country code (file name) + label (used for title only)
  $flags = [
    'en' => ['code'=>'US', 'label'=>'English'],
    'uk' => ['code'=>'UA', 'label'=>'Ukrainian'],  // locale "uk"
    'ru' => ['code'=>'RU', 'label'=>'Russian'],
    'ar' => ['code'=>'MA', 'label'=>'Arabic'],
    'bn' => ['code'=>'BD', 'label'=>'Bengali'],
    'zh' => ['code'=>'CN', 'label'=>'Chinese'],
    'de' => ['code'=>'DE', 'label'=>'German'],
    'es' => ['code'=>'ES', 'label'=>'Spanish'],
    'fr' => ['code'=>'FR', 'label'=>'French'],
    'hi' => ['code'=>'IN', 'label'=>'Hindi'],
    'id' => ['code'=>'ID', 'label'=>'Indonesian'],
    'ur' => ['code'=>'PK', 'label'=>'Urdu'],
    'pt' => ['code'=>'PT', 'label'=>'Portuguese'],
    'tr' => ['code'=>'TR', 'label'=>'Turkish'],
  ];

  // Respect your config keys
  $activeLocales = array_values(array_intersect(array_keys($flags), config('locales.active', ['en'])));
  $currentLocale = app()->getLocale();
  if (!in_array($currentLocale, $activeLocales, true)) {
      $currentLocale = config('locales.default', 'en');
  }
  $current = $flags[$currentLocale] ?? $flags['en'];

  // Base URL to local flags (public/assets/client/img/flag/*.svg)
  $flagBase = asset('assets/client/img/flag');
@endphp

<div class="lang-switcher me-3" data-lang>
  <!-- button shows ONLY current language -->
  <button type="button" class="lang-btn" id="langToggle" aria-haspopup="true" aria-expanded="false" aria-controls="langMenu">
    <img src="{{ $flagBase . '/' . $current['code'] . '.svg' }}" alt="{{ $current['code'] }}" width="22" height="22" loading="lazy"
         onerror="this.src='{{ $flagBase }}/US.svg'">
    <svg viewBox="0 0 10 6" width="10" height="10" aria-hidden="true">
      <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
    <span class="visually-hidden">Select language</span>
  </button>

  <!-- dropdown list (hidden until click) -->
  <div class="lang-menu" id="langMenu" role="menu" aria-label="Language menu" hidden>
    <form method="POST" action="{{ route('locale.switch') }}" class="lang-grid">
      @csrf
      <input type="hidden" name="redirect" value="{{ url()->full() }}">
      @foreach($activeLocales as $locale)
        @php $f = $flags[$locale]; @endphp
        <button type="submit"
                name="locale"
                value="{{ $locale }}"
                class="lang-flag @if($locale === $currentLocale) is-active @endif"
                title="{{ $f['label'] }}"
                aria-label="{{ $f['label'] }}"
                role="menuitem">
          <img src="{{ $flagBase . '/' . $f['code'] . '.svg' }}"
               alt="{{ $f['code'] }}" width="24" height="24" loading="lazy"
               onerror="this.src='{{ $flagBase }}/US.svg'">
        </button>
      @endforeach
    </form>
  </div>
</div>








            <a  href="https://app.cloakinghouse.com/admin/signin"  target="_blank" class="gt-theme-btn style-3 bg-border" aria-label="{{ __('header.buttons.sign_in') }} to {{ $settings->company_name }}">{{ __('header.buttons.sign_in') }}</a>
            <ahref="https://www.youtube.com/watch?v=cYyA8MzsdCc" class="gt-theme-btn style-3 bg-theme" aria-label="{{ __('header.buttons.request_demo') }} from {{ $settings->company_name }}">{{ __('header.buttons.request_demo') }}</a>
          </div>

          <!-- Hamburger -->
          <div class="header__hamburger d-xl-none my-auto">
            <button class="sidebar__toggle" aria-label="{{ __('header.toggle_nav') }}">
              <div class="header-bar"><span></span><span></span></div>
            </button>
          </div>
        </div>

      </div><!-- /.header-main -->
    </div>
  </div>
</header>
     <script>


document.addEventListener('DOMContentLoaded', function () {
  const root = document.querySelector('[data-lang]');
  if (!root) return;
  const btn  = root.querySelector('#langToggle');
  const menu = root.querySelector('#langMenu');
  let open = false;

  function show() { menu.hidden = false; btn.setAttribute('aria-expanded','true');  open = true; }
  function hide() { menu.hidden = true;  btn.setAttribute('aria-expanded','false'); open = false; }

  btn.addEventListener('click', () => open ? hide() : show());
  document.addEventListener('click', (e) => { if (open && !root.contains(e.target)) hide(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && open) { hide(); btn.focus(); } });
});

            </script>
