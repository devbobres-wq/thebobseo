<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Basic meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Cloaking House – Traffic cloaking platform for media buyers & affiliates</title>

    <meta name="description"
          content="Cloaking House is a traffic cloaking platform for media buyers and affiliates. Filter bots and reviewers, protect ad accounts and send real users to the right funnel." />
    <meta name="robots" content="index,follow" />
    <link rel="canonical" href="https://www.cloakinghouse.com/" />

    <!-- Open Graph -->
    <meta property="og:title" content="Cloaking House – Traffic cloaking platform" />
    <meta property="og:description"
          content="Use Cloaking House to hide funnels from bots and reviewers. Simple cloaking, flexible rules and clear stats." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://www.cloakinghouse.com/" />
    <meta property="og:image" content="https://www.cloakinghouse.com/assets/client/img/preview.jpg" />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/client/img/favicon.ico') }}" type="image/x-icon" />

    <!-- CSS (already in your project – no custom CSS in this answer) -->
    <link rel="preload" as="style" href="{{ asset('assets/client/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/client/css/bootstrap.min.css') }}" media="print"
          onload="this.media='all'">

    <link rel="preload" as="style" href="{{ asset('assets/client/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/client/css/main.css') }}" media="print"
          onload="this.media='all'">

    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/client/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/client/css/main.css') }}">
    </noscript>


    {{-- JSON-LD structured data for Cloaking House --}}
<script type="application/ld+json">
{!! json_encode([
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "WebSite",
            "@id"   => "https://www.cloakinghouse.com/#website",
            "url"   => "https://www.cloakinghouse.com/",
            "name"  => "Cloaking House",
            "description" => "Cloaking House is a traffic cloaking platform for media buyers and affiliates. Filter bots and reviewers, protect ad accounts and send real users to the right funnel.",
            "publisher" => [
                "@id" => "https://www.cloakinghouse.com/#organization",
            ],
            "inLanguage" => str_replace('_', '-', app()->getLocale()),
            "potentialAction" => [
                "@type" => "SearchAction",
                "target" => "https://www.cloakinghouse.com/?q={search_term_string}",
                "query-input" => "required name=search_term_string"
            ],
        ],
        [
            "@type" => "Organization",
            "@id"   => "https://www.cloakinghouse.com/#organization",
            "name"  => "Cloaking House",
            "url"   => "https://www.cloakinghouse.com/",
            "logo"  => [
                "@type" => "ImageObject",
                "url"   => asset('assets/client/img/logo/logotype.avif'),
            ],
            "sameAs" => [
                // Add real profiles when you have them:
                // "https://twitter.com/yourprofile",
                // "https://t.me/yourchannel",
            ]
        ],
        [
            "@type" => "SoftwareApplication",
            "@id"   => "https://www.cloakinghouse.com/#app",
            "name"  => "Cloaking House",
            "applicationCategory" => "WebApplication",
            "operatingSystem" => "Any",
            "url"   => "https://www.cloakinghouse.com/",
            "description" => "Cloaking House is a cloud-based cloaking tool used to filter traffic, hide sensitive funnels from bots and reviewers, and send real users to converting pages.",
            "offers" => [
                "@type" => "Offer",
                "priceCurrency" => "USD",
                "price" => "40.00",
                "url" => "https://www.cloakinghouse.com/#pricing",
            ]
        ],
    ]
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>



    <!-- Fonts -->
    <link rel="preload"
          as="style"
          href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap"
          media="print"
          onload="this.media='all'">
    <noscript>
        <link rel="stylesheet"
              href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap">
    </noscript>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
                <img src="{{ asset('assets/client/img/logo/logotype.avif') }}"
                     alt="Cloaking House logo"
                     class="logo-mark">

                <div class="d-flex flex-column">
                    <span class="logo-text">Cloaking House</span>
                    <span class="logo-sub">Traffic cloaking platform</span>
                </div>
            </a>

            <!-- Mobile toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav links + actions -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How it works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item d-none d-lg-block">
                        <a class="nav-link" href="#faq">FAQ</a>
                    </li>
                </ul>

                <!-- Right side: language + actions -->
                <div class="d-flex align-items-center ms-lg-3 gap-2 mt-3 mt-lg-0">
                    @php
                        $flags = [
                            'en' => ['code' => 'US', 'label' => 'English'],
                            'uk' => ['code' => 'UA', 'label' => 'Ukrainian'],
                            'ru' => ['code' => 'RU', 'label' => 'Russian'],
                            'ar' => ['code' => 'MA', 'label' => 'Arabic'],
                            'bn' => ['code' => 'BD', 'label' => 'Bengali'],
                            'zh' => ['code' => 'CN', 'label' => 'Chinese'],
                            'de' => ['code' => 'DE', 'label' => 'German'],
                            'es' => ['code' => 'ES', 'label' => 'Spanish'],
                            'fr' => ['code' => 'FR', 'label' => 'French'],
                            'hi' => ['code' => 'IN', 'label' => 'Hindi'],
                            'id' => ['code' => 'ID', 'label' => 'Indonesian'],
                            'ur' => ['code' => 'PK', 'label' => 'Urdu'],
                            'pt' => ['code' => 'PT', 'label' => 'Portuguese'],
                            'tr' => ['code' => 'TR', 'label' => 'Turkish'],
                        ];

                        $activeLocales = array_values(
                            array_intersect(array_keys($flags), config('locales.active', ['en']))
                        );

                        $currentLocale = app()->getLocale();
                        if (! in_array($currentLocale, $activeLocales, true)) {
                            $currentLocale = config('locales.default', 'en');
                        }

                        $current = $flags[$currentLocale] ?? $flags['en'];
                        $flagBase = asset('assets/client/img/flag');
                    @endphp

                    {{-- Desktop language switcher --}}
                    <div class="lang-switcher d-none d-md-block">
                        <button type="button"
                                class="lang-btn"
                                id="langToggle"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="langMenu">
                            <img src="{{ $flagBase . '/' . $current['code'] . '.svg' }}"
                                 alt="{{ $current['label'] }}"
                                 width="22"
                                 height="22"
                                 loading="lazy"
                                 onerror="this.src='{{ $flagBase }}/US.svg'">
                            <span class="lang-code">{{ strtoupper($currentLocale) }}</span>
                            <svg viewBox="0 0 10 6" width="10" height="10" aria-hidden="true">
                                <path d="M1 1l4 4 4-4"
                                      fill="none"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      stroke-linecap="round" />
                            </svg>
                            <span class="visually-hidden">Change language</span>
                        </button>

                        <div class="lang-menu"
                             id="langMenu"
                             role="menu"
                             aria-label="Language menu"
                             hidden>
                            <form method="POST"
                                  action="{{ route('locale.switch') }}"
                                  class="lang-grid">
                                @csrf
                                <input type="hidden" name="redirect" value="{{ url()->full() }}">

                                @foreach ($activeLocales as $locale)
                                    @php $f = $flags[$locale]; @endphp
                                    <button type="submit"
                                            name="locale"
                                            value="{{ $locale }}"
                                            class="lang-flag @if ($locale === $currentLocale) is-active @endif"
                                            title="{{ $f['label'] }}"
                                            aria-label="{{ $f['label'] }}"
                                            role="menuitem">
                                        <img src="{{ $flagBase . '/' . $f['code'] . '.svg' }}"
                                             alt="{{ $f['label'] }}"
                                             width="24"
                                             height="24"
                                             loading="lazy"
                                             onerror="this.src='{{ $flagBase }}/US.svg'">
                                    </button>
                                @endforeach
                            </form>
                        </div>
                    </div>

                    <!-- Mobile lang switch -->
                    <button class="btn btn-outline-light d-md-none ms-1"
                            id="langToggleMobile"
                            aria-label="Change language">
                        <i class="bi bi-translate"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>

<main id="top">
    <!-- HERO -->
    <section class="hero" aria-labelledby="hero-title">
        <canvas id="heroParticles" class="hero-canvas"></canvas>

        <div class="container hero-grid">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 id="hero-title" class="hero-title mb-3">
                        Cloaking House: simple traffic cloaking for campaigns.
                    </h1>
                    <p class="hero-subtitle mb-4">
                        Cloaking House helps you hide sensitive funnels from bots and reviewers.
                        Real users see your offer, unwanted visits are sent to a safe page. One cloaking
                        platform for all your main traffic sources.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a  href="https://app.cloakinghouse.com/admin/signin"  target="_blank"  class="btn btn-outline-dark btn-pill">Log in</a>
                        <a  href="https://app.cloakinghouse.com/admin/signup"   target="_blank" class="btn btn-primary btn-pill">Start free trial</a>
                    </div>

                    <p class="small mb-3">
                        No credit card needed. Set up Cloaking House once and use it across multiple
                        ad accounts and funnels.
                    </p>

                    <a href="#how-it-works" class="scroll-indicator text-decoration-none">
                        <span>See how Cloaking House works</span>
                        <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="col-lg-6">
                    <article aria-label="Cloaking House AI traffic filter illustration">
                        <picture>
                            <source srcset="{{ asset('assets/client/img/robot.gif') }}" type="image/gif">
                            <img src="{{ asset('assets/client/img/robot.gif') }}"
                                 class="robot-img"
                                 alt="Cloaking House AI robot filtering traffic"
                                 width="500"
                                 height="600"
                                 loading="lazy">
                        </picture>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how-it-works">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <h2 class="mb-3">How Cloaking House works</h2>
                    <p>
                        Every click goes through Cloaking House before it reaches your site.
                        The system checks simple signals (location, device, referrer) and advanced
                        ones (patterns, behaviour, known bots).
                    </p>
                    <p>
                        Safe users are sent to your main offer or pre-lander. Suspicious visitors
                        and reviewers are sent to a clean version of the page or a neutral site.
                    </p>
                    <p>
                        You can change rules from your Cloaking House dashboard without touching
                        code or servers.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div>
                        <picture>
                            <source srcset="{{ asset('assets/client/img/devies.png') }}" type="image/png">
                            <img src="{{ asset('assets/client/img/devies.png') }}"
                                 class="phone-img"
                                 alt="Devices connected to Cloaking House"
                                 width="500"
                                 height="600"
                                 loading="lazy">
                        </picture>
                    </div>

                    <ul class="mt-4">
                        <li>One Cloaking House link for each funnel or offer.</li>
                        <li>Use it with Facebook, Google, TikTok, native, push and SEO traffic.</li>
                        <li>Update cloaking rules without changing your ads.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="features">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Cloaking House features</h2>
                <p>
                    Tools you need to run cloaked campaigns safely and keep traffic under control.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <h3>Safe page for reviewers</h3>
                    <p>
                        Show a clean page to ad reviewers, compliance teams and suspected bots.
                        Show your real offer only to users you want. All controlled inside Cloaking House.
                    </p>
                </div>
                <div class="col-md-4">
                    <h3>Flexible rules</h3>
                    <p>
                        Filter by country, language, device, OS, referrer, VPN or proxy and IP lists.
                        Build simple or advanced rules without writing code.
                    </p>
                </div>
                <div class="col-md-4">
                    <h3>Clear reports</h3>
                    <p>
                        See how many visitors Cloaking House sent to the money page and how many
                        were filtered. Break down traffic by GEO, device and source.
                    </p>
                </div>
            </div>

            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <h3>Cloud hosting</h3>
                    <p>
                        Cloaking House runs in the cloud. You do not need to manage extra servers
                        or complex hosting setups.
                    </p>
                </div>
                <div class="col-md-4">
                    <h3>Works with your stack</h3>
                    <p>
                        Use Cloaking House links with landing page builders, custom sites, trackers
                        and popular CMS platforms.
                    </p>
                </div>
                <div class="col-md-4">
                    <h3>Support when you need it</h3>
                    <p>
                        Get help from the Cloaking House team by email or Telegram if you have
                        questions about rules or integrations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="pricing">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Cloaking House pricing</h2>
                <p>
                    Simple pricing for active media buyers and affiliates. Start small and grow
                    when you are ready.
                </p>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <ul>
                        <li>Up to <strong>1 million filtered requests</strong> per month.</li>
                        <li>Access to all Cloaking House rules and filters.</li>
                        <li>Works with major ad networks and traffic sources.</li>
                        <li>Basic email and Telegram support.</li>
                    </ul>
                    <p class="small">
                        You can pause or cancel your Cloaking House plan at any time.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="pricing-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h3 class="mb-1">Cloaking House Pro</h3>
                                <p class="small mb-0">
                                    For media buyers, affiliates and small agencies.
                                </p>
                            </div>

                            <div class="billing-toggle" aria-label="Billing period toggle">
                                <button type="button" class="billing-pill is-active" data-billing="monthly">
                                    Monthly
                                </button>
                                <button type="button" class="billing-pill" data-billing="yearly">
                                    Yearly
                                </button>
                            </div>
                        </div>

                        <div class="pricing-price-wrap mb-2">
                            <div class="pricing-price">
                                <span class="pricing-currency">$</span>
                                <span class="pricing-amount"
                                      data-price-monthly="49"
                                      data-price-yearly="40">49</span>
                                <span class="pricing-period">/ month</span>
                            </div>
                            <p class="small mb-0">
                                Monthly plan starts at $49. Yearly plan lowers the monthly price
                                if you are ready to commit.
                            </p>
                        </div>

                        <div id="login" class="mt-3">
                            <form class="signup-form" action="#" method="post" novalidate>
                                <label for="email" class="form-label">Work email</label>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       placeholder="you@example.com"
                                       required>

                                <button id="signup" type="submit" class="btn btn-light btn-pill w-100 mt-3">
                                    Start Cloaking House trial
                                </button>

                                <p class="form-caption mt-2 mb-0 small">
                                    By using Cloaking House you agree to our
                                    <a href="#terms">Terms</a> and <a href="#privacy">Privacy Policy</a>.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Cloaking House FAQ</h2>
                <p>
                    Common questions about Cloaking House and traffic cloaking.
                </p>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <details class="faq-item">
                        <summary>Is Cloaking House safe for my ad accounts?</summary>
                        <p>
                            Any cloaking platform carries some risk, because ad networks can change
                            rules and checks. Cloaking House is built to reduce risk with clean flows
                            and clear rules, but you should still follow local laws and network policies.
                        </p>
                    </details>
                </div>

                <div class="col-md-6">
                    <details class="faq-item">
                        <summary>Which traffic sources work with Cloaking House?</summary>
                        <p>
                            Cloaking House works with traffic sources that send users to a URL or script:
                            Facebook, Google, TikTok, native ads, push traffic, email, SEO and more.
                        </p>
                    </details>
                </div>

                <div class="col-md-6">
                    <details class="faq-item">
                        <summary>Do I need my own server for Cloaking House?</summary>
                        <p>
                            No. Cloaking House runs in the cloud. You can connect your domains, sites
                            and landing pages without setting up new servers just for cloaking.
                        </p>
                    </details>
                </div>

                <div class="col-md-6">
                    <details class="faq-item">
                        <summary>What happens after the trial?</summary>
                        <p>
                            After the trial you can choose a paid Cloaking House plan or stop using
                            the service. Your settings may be stored for a short time so you can
                            return without starting again.
                        </p>
                    </details>
                </div>
            </div>
        </div>
    </section>
</main>

@include('client.layouts.footer')

<!-- Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    setupLangDropdown();
    setupSmoothScroll();
    setupBillingToggle();
    setupHeroParticles();
});

function setupLangDropdown() {
    const btn = document.getElementById("langToggle");
    const menu = document.getElementById("langMenu");
    const mobileBtn = document.getElementById("langToggleMobile");
    if (!btn || !menu) return;

    let open = false;

    function openMenu() {
        open = true;
        menu.hidden = false;
        btn.setAttribute("aria-expanded", "true");
    }

    function closeMenu() {
        open = false;
        menu.hidden = true;
        btn.setAttribute("aria-expanded", "false");
    }

    function toggleMenu() {
        open ? closeMenu() : openMenu();
    }

    btn.addEventListener("click", function (e) {
        e.preventDefault();
        toggleMenu();
    });

    if (mobileBtn) {
        mobileBtn.addEventListener("click", function (e) {
            e.preventDefault();
            toggleMenu();
        });
    }

    document.addEventListener("click", function (e) {
        if (!open) return;
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            closeMenu();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && open) {
            closeMenu();
            btn.focus();
        }
    });
}

function setupSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]:not([href="#"])');
    links.forEach(function (link) {
        link.addEventListener("click", function (e) {
            const id = link.getAttribute("href").substring(1);
            const target = document.getElementById(id);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });
}

function setupBillingToggle() {
    const pills = document.querySelectorAll(".billing-pill");
    const priceEl = document.querySelector(".pricing-amount");
    const periodEl = document.querySelector(".pricing-period");
    if (!pills.length || !priceEl || !periodEl) return;

    pills.forEach(function (pill) {
        pill.addEventListener("click", function () {
            const billing = pill.getAttribute("data-billing");

            pills.forEach(function (p) { p.classList.remove("is-active"); });
            pill.classList.add("is-active");

            const monthly = priceEl.dataset.priceMonthly;
            const yearly = priceEl.dataset.priceYearly;

            priceEl.textContent = billing === "yearly" ? yearly : monthly;
            periodEl.textContent = billing === "yearly"
                ? "/ month (billed yearly)"
                : "/ month";
        });
    });
}

function setupHeroParticles() {
    const canvas = document.getElementById("heroParticles");
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    let particles = [];
    const count = 40;

    function resize() {
        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
    }

    window.addEventListener("resize", resize);
    resize();

    function createParticle() {
        const size = Math.random() * 1.5 + 0.5;
        return {
            x: Math.random() * canvas.width * 0.6, // left side only
            y: Math.random() * canvas.height,
            vx: (Math.random() - 0.5) * 0.2,
            vy: (Math.random() - 0.5) * 0.2,
            size: size,
            alpha: Math.random() * 0.3 + 0.15
        };
    }

    for (let i = 0; i < count; i++) {
        particles.push(createParticle());
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        particles.forEach(function (p) {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fillStyle = "rgba(80, 100, 160, " + p.alpha + ")";
            ctx.fill();

            p.x += p.vx;
            p.y += p.vy;

            if (p.x < -10) p.x = canvas.width * 0.6 + 10;
            if (p.x > canvas.width * 0.6 + 10) p.x = -10;
            if (p.y < -10) p.y = canvas.height + 10;
            if (p.y > canvas.height + 10) p.y = -10;
        });

        requestAnimationFrame(draw);
    }

    draw();
}
</script>
</body>
</html>
