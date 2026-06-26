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
