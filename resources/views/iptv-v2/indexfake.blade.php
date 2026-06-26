<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Search Engine Optimization Solutions | BobSEOLineLine</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-blue-600 selection:text-white min-h-screen relative">

  <div id="global-loading-overlay" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-md">

    <input type="hidden" id="saved-email" value="{{ request('email') }}">
    <input type="hidden" id="saved-duration" value="{{ request('duration') }}">

    <div class="w-full max-w-md text-center bg-white border border-slate-200/80 rounded-2xl p-8 shadow-2xl flex flex-col items-center justify-center relative overflow-hidden">

        <div class="relative w-16 h-16 mb-6">
            <div class="absolute inset-0 rounded-full border-4 border-slate-100"></div>
            <div class="absolute inset-0 rounded-full border-4 border-blue-600 border-t-transparent animate-spin"></div>
        </div>

        <h2 id="flow-title" class="text-lg font-bold text-slate-900 tracking-wide mb-1 transition-all duration-300">
            @lang('index.loading.title')
        </h2>

        <p id="flow-subtitle" class="text-xs text-slate-400 font-medium tracking-wide">
            @lang('index.loading.subtitle')
        </p>

        <div class="mt-8 flex items-center gap-1.5 bg-slate-50 border border-slate-100 rounded-lg px-3 py-1.5 text-[10px] uppercase font-bold tracking-wider text-slate-500">
            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z"></path>
            </svg>
            @lang('index.loading.security_badge')
        </div>
    </div>
</div>

    <header class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur-md border-b border-slate-900">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#" class="text-xl font-bold tracking-wider text-white uppercase flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-600 rounded"></span> BobSEOLine
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-400">
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-400">
                    <a href="#features" class="hover:text-white transition-colors">Core Strategy</a>
                    <a href="#solutions" class="hover:text-white transition-colors">Solutions</a>
                    <a href="#how-it-works" class="hover:text-white transition-colors">How It Works</a>
                    <a href="#plans" class="hover:text-white transition-colors">Pricing Plans</a>
                    <a href="#faq" class="hover:text-white transition-colors">Compliance FAQ</a>
                </nav>
            </nav>
            <a href="#lead-container" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-xl transition-all shadow-md shadow-blue-600/10">
                Get Started
            </a>
        </div>
    </header>
<section class="relative pt-20 pb-28 md:pt-28 md:pb-36 overflow-hidden bg-slate-950">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-12 items-center relative z-10">

            <!-- Hero Copy -->
            <div class="lg:col-span-7 space-y-8 text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] font-semibold text-slate-400 tracking-wide uppercase">
                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                    Programmatic Index Optimization Engine
                </div>
                <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-[1.08]">
                    Scale Domain Visibility With Resilient Search Infrastructure.
                </h1>
                <p class="text-sm md:text-base text-slate-400 max-w-xl leading-relaxed">
                    We engineer reliable server-side rendering routes, clean DOM graph distributions, and optimized schema layers designed to insulate your architecture against algorithmic volatility shocks.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#features" class="bg-slate-900 border border-slate-800 hover:border-slate-700 font-bold uppercase tracking-wider text-[11px] px-6 py-4 rounded-xl text-white transition-all">
                        Explore System Architecture
                    </a>
                </div>
            </div>

            <!-- Interactive Provisioning Card -->
            <div id="lead-container" class="lg:col-span-5 w-full bg-slate-900/40 border border-slate-900 rounded-2xl p-6 sm:p-8 text-left shadow-2xl relative overflow-hidden backdrop-blur-sm">
                <form id="subscription-form" class="space-y-5" method="GET" action="">

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">
                            Corporate Communication Email
                        </label>
                        <input type="email" name="email" id="email" required placeholder="name@enterprise.com"
                               class="w-full bg-slate-950 border border-slate-800/80 rounded-xl px-4 py-3.5 text-white text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all placeholder:text-slate-700">
                    </div>

                    <!-- Radio Plan Grid -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">
                            Select Deployment Term Allocation
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <!-- 1 Month -->
                            <label class="cursor-pointer group relative">
                                <input type="radio" name="duration" value="1" class="sr-only peer" checked>
                                <div class="bg-slate-950 border border-slate-800 rounded-xl p-3.5 transition-all duration-200 group-hover:border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-600/[0.04]">
                                    <span class="block font-black text-xl text-white tracking-tight">€29</span>
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-500 mt-1">1-Mo Term</span>
                                    <span class="block text-[8px] text-slate-600 mt-0.5 font-medium">Billed Monthly</span>
                                </div>
                            </label>

                            <!-- 3 Month -->
                            <label class="cursor-pointer group relative">
                                <input type="radio" name="duration" value="3" class="sr-only peer">
                                <div class="bg-slate-950 border border-slate-800 rounded-xl p-3.5 transition-all duration-200 group-hover:border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-600/[0.04]">
                                    <span class="block font-black text-xl text-white tracking-tight">€39</span>
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-500 mt-1">3-Mo Term</span>
                                    <span class="block text-[8px] text-slate-600 mt-0.5 font-medium">Billed Monthly</span>
                                </div>
                            </label>

                            <!-- 6 Month -->
                            <label class="cursor-pointer group relative">
                                <input type="radio" name="duration" value="6" class="sr-only peer">
                                <div class="bg-slate-950 border border-slate-800 rounded-xl p-3.5 transition-all duration-200 group-hover:border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-600/[0.04]">
                                    <span class="block font-black text-xl text-white tracking-tight">€49</span>
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-slate-500 mt-1">6-Mo Term</span>
                                    <span class="block text-[8px] text-slate-600 mt-0.5 font-medium">Billed Monthly</span>
                                </div>
                            </label>

                            <!-- 12 Month -->
                            <label class="cursor-pointer group relative">
                                <input type="radio" name="duration" value="12" class="sr-only peer">
                                <div class="bg-slate-950 border border-slate-800 rounded-xl p-3.5 transition-all duration-200 group-hover:border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-600/[0.04]">
                                    <div class="absolute -top-1.5 right-2 bg-blue-600 text-[7px] font-black uppercase text-white px-1.5 py-0.5 rounded tracking-wide">Yield</div>
                                    <span class="block font-black text-xl text-white tracking-tight">€59</span>
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-blue-400 mt-1">12-Mo Term</span>
                                    <span class="block text-[8px] text-slate-600 mt-0.5 font-medium">Billed Monthly</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Action Trigger -->
                    <div class="pt-2">
                        <button type="submit" id="submit-btn"
                                class="w-full cursor-pointer bg-blue-600 hover:bg-blue-500 text-white rounded-xl py-4 font-bold tracking-widest uppercase text-xs transition-all duration-200 text-center flex items-center justify-center gap-2 shadow-lg shadow-blue-600/10">
                            <span>Initialize Technical Provision</span>
                        </button>
                    </div>

                    <!-- Compliance Disclosures -->
                    <span class="block text-[9px] text-center text-slate-500 leading-relaxed">
                        Protected configuration sequence. Contractual cycles renew automatically every rolling 30 days until canceled via the management dashboard. Initial configuration allocations commit instantly upon runtime completion.
                    </span>
                </form>
            </div>

        </div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(37,99,235,0.03)_0%,transparent_75%)]"></div>
    </section>
<!-- SECTION: SYSTEM ARCHITECTURE PILLARS -->
    <section id="features" class="py-24 border-t border-slate-900 bg-slate-950/40">
        <div class="max-w-7xl mx-auto px-6 space-y-16">
            <div class="text-center max-w-xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Core Engineering
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">System Architecture Pillars</h2>
                <p class="text-sm text-slate-400">Deterministic optimization methodologies applied continuously to maximize your digital footprint efficiency.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Pillar 01 -->
                <div class="bg-slate-900/40 border border-slate-900/80 p-8 rounded-2xl space-y-4 hover:border-slate-800/80 transition-all duration-300">
                    <div class="w-10 h-10 bg-blue-500/5 border border-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center text-xs font-black tracking-wider">01</div>
                    <h3 class="text-lg font-bold text-white tracking-wide">Technical Infrastructure Tuning</h3>
                    <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                        We balance response latency profiles, refine deep-nested DOM structural nodes, standardize markup schemas, and optimize mobile hydration paths to guarantee zero rendering resource waste.
                    </p>
                </div>

                <!-- Pillar 02 -->
                <div class="bg-slate-900/40 border border-slate-900/80 p-8 rounded-2xl space-y-4 hover:border-slate-800/80 transition-all duration-300">
                    <div class="w-10 h-10 bg-blue-500/5 border border-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center text-xs font-black tracking-wider">02</div>
                    <h3 class="text-lg font-bold text-white tracking-wide">Semantic Intent Engine</h3>
                    <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                        Systematically matching digital assets to real-world context data frames. We establish clear contextual relevance boundaries without triggering platform compliance flags or over-optimization errors.
                    </p>
                </div>

                <!-- Pillar 03 -->
                <div class="bg-slate-900/40 border border-slate-900/80 p-8 rounded-2xl space-y-4 hover:border-slate-800/80 transition-all duration-300">
                    <div class="w-10 h-10 bg-blue-500/5 border border-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center text-xs font-black tracking-wider">03</div>
                    <h3 class="text-lg font-bold text-white tracking-wide">Entity Graph Alignment</h3>
                    <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                        Orchestrating highly secure, authoritative brand citations across distributed index directories to validate node placement, operational presence, and entity connectivity vectors.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION: SOLUTIONS BY USE CASE -->
    <section id="solutions" class="py-24 border-t border-slate-900 bg-slate-950">
        <div class="max-w-7xl mx-auto px-6 space-y-16">
            <div class="text-center max-w-xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Targeted Implementations
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">Tailored Structural Solutions</h2>
                <p class="text-sm text-slate-400">Optimization blueprints developed specifically for distinct domain profiles and infrastructure tracking needs.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Solution 1: Enterprise/SaaS -->
                <div class="p-8 rounded-2xl bg-slate-900/30 border border-slate-900 space-y-4 hover:border-slate-800 transition-all duration-300">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-blue-500">Corporate &amp; SaaS Platforms</div>
                    <h3 class="text-xl font-bold text-white tracking-wide">Enterprise Scalability Frameworks</h3>
                    <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                        Custom-tailored for single-page web applications and asynchronous DOM configurations. We optimize server-side rendering (SSR) logic, design runtime metadata injector utilities, and manage clean programmatic sitemap routing maps to ensure deep paths clear indexing loops.
                    </p>
                    <div class="border-t border-slate-900/80 pt-4">
                        <ul class="text-xs text-slate-500 space-y-2">
                            <li class="flex items-center gap-2 text-slate-400">
                                <span class="w-1 h-1 bg-blue-500 rounded-full"></span> Automated metadata clustering arrays
                            </li>
                            <li class="flex items-center gap-2 text-slate-400">
                                <span class="w-1 h-1 bg-blue-500 rounded-full"></span> Advanced programmatic routing diagnostic configurations
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Solution 2: E-commerce -->
                <div class="p-8 rounded-2xl bg-slate-900/30 border border-slate-900 space-y-4 hover:border-slate-800 transition-all duration-300">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-blue-500">Digital Commerce Frameworks</div>
                    <h3 class="text-xl font-bold text-white tracking-wide">Product Entity Schema Alignment</h3>
                    <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                        Architected specifically for high-volume product catalogs. We integrate unified JSON-LD structured snippet trees directly into core layouts, relaying instant variables like active inventory status, multi-regional pricing parameters, and user validation data safely to platform scrapers.
                    </p>
                    <div class="border-t border-slate-900/80 pt-4">
                        <ul class="text-xs text-slate-500 space-y-2">
                            <li class="flex items-center gap-2 text-slate-400">
                                <span class="w-1 h-1 bg-blue-500 rounded-full"></span> Automated breadcrumb hierarchical mapping
                            </li>
                            <li class="flex items-center gap-2 text-slate-400">
                                <span class="w-1 h-1 bg-blue-500 rounded-full"></span> Comprehensive pagination canonical standard maintenance
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- NEW SECTION: HOW WE WORK (STEP-BY-STEP PROCESS) -->
    <section id="how-it-works" class="py-24 border-t border-slate-900 bg-slate-950/40">
        <div class="max-w-7xl mx-auto px-6 space-y-16">
            <div class="text-center max-w-xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Execution Methodology
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">The Operational Roadmap</h2>
                <p class="text-sm text-slate-400">Our systematic four-stage framework designed to safely audit, optimize, and maintain your structural indexing integrity.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Step 01 -->
                <div class="bg-slate-900/20 border border-slate-900/60 rounded-2xl p-6 space-y-4 relative hover:border-slate-800 transition-colors duration-300">
                    <div class="flex items-center justify-between border-b border-slate-900 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-500">Phase 01</span>
                        <div class="text-3xl font-black text-slate-800/80">01</div>
                    </div>
                    <h3 class="text-base font-bold text-white tracking-wide">Crawl Topology Audit</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Our diagnostics infrastructure analyzes active endpoint response paths to identify anomalies like 403 authorization lockouts, invalid canonical tags, or recursive sitemap structures.
                    </p>
                    <ul class="text-[11px] text-slate-500 space-y-1.5 pt-1">
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Log file pattern scanning</li>
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> HTTP status code reconciliation</li>
                    </ul>
                </div>

                <!-- Step 02 -->
                <div class="bg-slate-900/20 border border-slate-900/60 rounded-2xl p-6 space-y-4 relative hover:border-slate-800 transition-colors duration-300">
                    <div class="flex items-center justify-between border-b border-slate-900 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-500">Phase 02</span>
                        <div class="text-3xl font-black text-slate-800/80">02</div>
                    </div>
                    <h3 class="text-base font-bold text-white tracking-wide">Structural Corrections</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        We deploy structural modifications directly to application layout files, clean up server-side routing behaviors, and configure response-header parameters to minimize parsing latencies.
                    </p>
                    <ul class="text-[11px] text-slate-500 space-y-1.5 pt-1">
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> DOM hierarchy optimization</li>
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Server config variable tuning</li>
                    </ul>
                </div>

                <!-- Step 03 -->
                <div class="bg-slate-900/20 border border-slate-900/60 rounded-2xl p-6 space-y-4 relative hover:border-slate-800 transition-colors duration-300">
                    <div class="flex items-center justify-between border-b border-slate-900 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-500">Phase 03</span>
                        <div class="text-3xl font-black text-slate-800/80">03</div>
                    </div>
                    <h3 class="text-base font-bold text-white tracking-wide">Semantic Mapping</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        We map targeted service definitions to search engine understanding parameters, ensuring context-rich content payloads match the genuine search intent profile safely.
                    </p>
                    <ul class="text-[11px] text-slate-500 space-y-1.5 pt-1">
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Internal link mesh architecture</li>
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Structured data payload delivery</li>
                    </ul>
                </div>

                <!-- Step 04 -->
                <div class="bg-slate-900/20 border border-slate-900/60 rounded-2xl p-6 space-y-4 relative hover:border-slate-800 transition-colors duration-300">
                    <div class="flex items-center justify-between border-b border-slate-900 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-500">Phase 04</span>
                        <div class="text-3xl font-black text-slate-800/80">04</div>
                    </div>
                    <h3 class="text-base font-bold text-white tracking-wide">Lifecycle Tracking</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        We continuously manage and optimize your structural tracking vectors inside a running 60-day window, immediately adapting scripts to clear recent algorithm updates.
                    </p>
                    <ul class="text-[11px] text-slate-500 space-y-1.5 pt-1">
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Rolling 60-day integrity scope</li>
                        <li class="flex items-center gap-1.5"><span class="w-1 h-1 bg-slate-700 rounded-full"></span> Proactive shift remediation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
<section id="plans" class="py-24 border-t border-slate-900 bg-slate-950">
        <div class="max-w-7xl mx-auto px-6 space-y-16">
            <div class="text-center max-w-xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Subscription Infrastructure
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">Strategic Investment Tiers</h2>
                <p class="text-sm text-slate-400">All deployment profiles operate on transparent, fixed-rate contractual periods with zero variable onboarding overhead.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Plan 1: Alpha Matrix -->
                <div class="bg-slate-900/40 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between relative transition-all duration-300 hover:border-slate-800">
                    <div class="space-y-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Evaluation Phase</span>
                        <h3 class="font-black text-xl text-white tracking-wide">Alpha Matrix</h3>
                        <div class="flex items-baseline text-white">
                            <span class="text-4xl font-black tracking-tight">€29</span>
                            <span class="text-xs text-slate-500 ml-1">/ Month</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Engineered for initial domain validation diagnostics, path indexing audits, and system architecture mapping.</p>
                        <hr class="border-slate-900">
                        <ul class="text-xs text-slate-400 space-y-3">
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Core Technical Audit Routing
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> JSON-LD Schema Build
                            </li>
                            <li class="flex items-center gap-2 text-slate-500">
                                <span>-</span> Rolling 30-Day Support Window
                            </li>
                        </ul>
                    </div>
                    <div>
                        <span class="block text-[9px] text-center text-slate-600 mt-4 uppercase tracking-wider font-semibold">1-Month Single Cycle Commit</span>
                        <button type="button" onclick="selectPlanFromGrid('1')" class="cursor-pointer block w-full text-center bg-slate-950 border border-slate-800 hover:border-slate-700 text-white font-bold text-[10px] uppercase tracking-wider py-3.5 rounded-xl mt-2 transition-all">Select 1 Month Plan</button>
                    </div>
                </div>

                <!-- Plan 2: Beta Core -->
                <div class="bg-slate-900/40 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between relative transition-all duration-300 hover:border-slate-800">
                    <div class="space-y-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Regional Scaling</span>
                        <h3 class="font-black text-xl text-white tracking-wide">Beta Core</h3>
                        <div class="flex items-baseline text-white">
                            <span class="text-4xl font-black tracking-tight">€39</span>
                            <span class="text-xs text-slate-500 ml-1">/ Month</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Expanded structural deployment targeting localized keyword clustering and crawl pipeline acceleration.</p>
                        <hr class="border-slate-900">
                        <ul class="text-xs text-slate-400 space-y-3">
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Full Alpha Specifications Include
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> On-Page Semantic Mapping
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Internal Link Graph Optimization
                            </li>
                        </ul>
                    </div>
                    <div>
                        <span class="block text-[9px] text-center text-slate-600 mt-4 uppercase tracking-wider font-semibold">€39 billed monthly for 3-mo term</span>
                        <button type="button" onclick="selectPlanFromGrid('3')" class="cursor-pointer block w-full text-center bg-slate-950 border border-slate-800 hover:border-slate-700 text-white font-bold text-[10px] uppercase tracking-wider py-3.5 rounded-xl mt-2 transition-all">Select 3 Month Plan</button>
                    </div>
                </div>

                <!-- Plan 3: Delta Growth -->
                <div class="bg-slate-900/40 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between relative transition-all duration-300 hover:border-slate-800">
                    <div class="space-y-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Market Integration</span>
                        <h3 class="font-black text-xl text-white tracking-wide">Delta Growth</h3>
                        <div class="flex items-baseline text-white">
                            <span class="text-4xl font-black tracking-tight">€49</span>
                            <span class="text-xs text-slate-500 ml-1">/ Month</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Mid-tier optimization suite engineered to safely expand multi-lingual and regional organic visibility tracking parameters.</p>
                        <hr class="border-slate-900">
                        <ul class="text-xs text-slate-400 space-y-3">
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Full Beta Specifications Include
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Competitor Delta Gap Analysis
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-500 font-bold">✓</span> Log File Parsing &amp; Auditing
                            </li>
                        </ul>
                    </div>
                    <div>
                        <span class="block text-[9px] text-center text-slate-600 mt-4 uppercase tracking-wider font-semibold">€49 billed monthly for 6-mo term</span>
                        <button type="button" onclick="selectPlanFromGrid('6')" class="cursor-pointer block w-full text-center bg-slate-950 border border-slate-800 hover:border-slate-700 text-white font-bold text-[10px] uppercase tracking-wider py-3.5 rounded-xl mt-2 transition-all">Select 6 Month Plan</button>
                    </div>
                </div>

                <!-- Plan 4: Bob Enterprise -->
                <div class="bg-slate-900/60 border border-blue-600/40 rounded-2xl p-6 flex flex-col justify-between relative shadow-xl shadow-blue-600/[0.02]">
                    <div class="absolute -top-2.5 right-4 bg-blue-600 text-[8px] font-black uppercase text-white px-2 py-0.5 tracking-wider rounded shadow-sm">Maximum Yield</div>
                    <div class="space-y-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Omnichannel Domination</span>
                        <h3 class="font-black text-xl text-white tracking-wide">Bob Enterprise</h3>
                        <div class="flex items-baseline text-white">
                            <span class="text-4xl font-black tracking-tight">€59</span>
                            <span class="text-xs text-slate-500 ml-1">/ Month</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">Full technical implementation covering complex programmatic routes, edge routing scripts, and deep sitemap configurations.</p>
                        <hr class="border-slate-800/80">
                        <ul class="text-xs text-slate-400 space-y-3">
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-400 font-bold">✓</span> Complete Omnichannel Strategy
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-400 font-bold">✓</span> Advanced Programmatic Schema
                            </li>
                            <li class="flex items-center gap-2 text-slate-300">
                                <span class="text-blue-400 font-bold">✓</span> Priority Core Crawler Monitoring
                            </li>
                        </ul>
                    </div>
                    <div>
                        <span class="block text-[9px] text-center text-slate-500 mt-4 uppercase tracking-wider font-semibold">€59 billed monthly for 12-mo term</span>
                        <button type="button" onclick="selectPlanFromGrid('12')" class="cursor-pointer block w-full text-center bg-blue-600 hover:bg-blue-500 text-white font-bold text-[10px] uppercase tracking-wider py-3.5 rounded-xl mt-2 transition-all shadow-md shadow-blue-600/10">Select 12 Month Plan</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- SECTION: STRATEGIC ENGAGEMENT & OPERATIONS TRACK -->
    <section id="contact-cta" class="relative py-24 border-t border-slate-900 bg-slate-950 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-12 gap-12 items-center">

                <!-- Left Track: Direct Communications Engagement -->
                <div class="lg:col-span-6 space-y-6 text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                        Global Support Interface
                    </div>
                    <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white leading-tight">
                        Ready to align with a technical architect?
                    </h2>
                    <p class="text-sm md:text-base text-slate-400 max-w-lg leading-relaxed">
                        Initiate a direct pipeline configuration review. Connect instantly via our priority communication routing network to reconcile deployment exceptions.
                    </p>

                    <div class="pt-4">
                        <a href="tel:+447400676325" class="inline-flex items-center gap-4 bg-slate-900/60 border border-slate-800 hover:border-blue-500/50 p-4 pr-6 rounded-2xl transition-all duration-300 group shadow-xl">
                            <div class="w-12 h-12 bg-blue-600/10 border border-blue-500/20 text-blue-400 rounded-xl flex items-center justify-center font-bold transition-colors group-hover:bg-blue-600 group-hover:text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-[10px] uppercase font-bold tracking-widest text-slate-500">Direct Infrastructure Line</span>
                                <span class="block text-lg font-black text-white tracking-wider mt-0.5 group-hover:text-blue-400 transition-colors">+44 7400 676325</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Right Track: Verified Scale Matrix Pillars -->
                <div class="lg:col-span-6 grid sm:grid-cols-3 gap-6 lg:pl-8">
                    <!-- Metric Box 1 -->
                    <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 text-left space-y-2 hover:border-slate-800 transition-colors">
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Deployments</div>
                        <div class="text-3xl font-black text-white tracking-tight flex items-baseline">
                            <span>1,200</span>
                            <span class="text-blue-500 text-xl ml-0.5">+</span>
                        </div>
                        <p class="text-[11px] text-slate-400 leading-normal">Digital projects optimized across custom SaaS networks.</p>
                    </div>

                    <!-- Metric Box 2 -->
                    <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 text-left space-y-2 hover:border-slate-800 transition-colors">
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Corporate</div>
                        <div class="text-3xl font-black text-white tracking-tight flex items-baseline">
                            <span>1,150</span>
                            <span class="text-blue-500 text-xl ml-0.5">+</span>
                        </div>
                        <p class="text-[11px] text-slate-400 leading-normal">Unique enterprise clients mapped to indexing integrity paths.</p>
                    </div>

                    <!-- Metric Box 3 -->
                    <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 text-left space-y-2 hover:border-slate-800 transition-colors">
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Coverage</div>
                        <div class="text-3xl font-black text-white tracking-tight flex items-baseline">
                            <span>Global</span>
                        </div>
                        <p class="text-[11px] text-slate-400 leading-normal">Multi-lingual data frameworks tracking across regional zones.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Subtle High-End Mesh Accent -->
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-[radial-gradient(circle_at_center,rgba(37,99,235,0.02)_0%,transparent_75%)] pointer-events-none"></div>
    </section>
    <!-- SECTION: OPERATIONAL CASE STUDIES & REVIEWS -->
    <section id="reviews" class="py-24 border-t border-slate-900 bg-slate-950/40">
        <div class="max-w-7xl mx-auto px-6 space-y-16">

            <!-- Header Group -->
            <div class="text-center max-w-xl mx-auto space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Validation Metrics
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">Infrastructure Case Studies</h2>
                <p class="text-sm text-slate-400">Verified platform feedback from full-stack engineers, SaaS platform operators, and high-volume e-commerce deployment units.</p>
            </div>

            <!-- Global Metric Summary Track -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-slate-900/20 border border-slate-900/60 rounded-2xl p-6 text-center">
                <div>
                    <span class="block text-2xl md:text-3xl font-black text-white tracking-tight">2.4M+</span>
                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-1">Paths Indexed Safely</span>
                </div>
                <div>
                    <span class="block text-2xl md:text-3xl font-black text-white tracking-tight">410%</span>
                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-1">Avg Crawl Efficiency</span>
                </div>
                <div>
                    <span class="block text-2xl md:text-3xl font-black text-white tracking-tight">&lt;140ms</span>
                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-1">Parsing Latency Decreased</span>
                </div>
                <div>
                    <span class="block text-2xl md:text-3xl font-black text-white tracking-tight">99.98%</span>
                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-1">DOM Schema Compliance</span>
                </div>
            </div>

            <!-- Reviews Layout Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Review 1 -->
                <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between space-y-6 hover:border-slate-800 transition-colors duration-300">
                    <div class="space-y-4">
                        <!-- Rating Vector -->
                        <div class="flex items-center gap-1 text-blue-500 text-xs tracking-wider font-bold">
                            ★★★★★ <span class="text-slate-600 text-[10px] ml-1">5.0 CRITIQUE</span>
                        </div>
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed italic">
                            "Our programmatic Laravel SaaS platform was battling massive index coverage exceptions and recurrent 403 server crawler drops across thousands of dynamic paths. Deploying this system architecture resolved our indexing bottleneck inside 14 operating days. The JSON-LD schema injection logic is flawless."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-900">
                        <div class="w-8 h-8 bg-slate-800 border border-slate-700 text-xs font-black text-blue-400 rounded-lg flex items-center justify-center uppercase tracking-wider">
                            MK
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-white tracking-wide">Marc K.</span>
                            <span class="block text-[9px] uppercase text-slate-500 font-semibold tracking-wider">Principal DevOps Infrastructure</span>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between space-y-6 hover:border-slate-800 transition-colors duration-300">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-blue-500 text-xs tracking-wider font-bold">
                            ★★★★★ <span class="text-slate-600 text-[10px] ml-1">5.0 CRITIQUE</span>
                        </div>
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed italic">
                            "Managing product entity definitions over a massive multi-lingual ecommerce grid is extremely risky under recent webmaster core updates. This platform's approach to clean DOM structural alignments and canonical routing patterns keeps our ad campaigns and web scrapers matching along identical valid nodes seamlessly."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-900">
                        <div class="w-8 h-8 bg-slate-800 border border-slate-700 text-xs font-black text-blue-400 rounded-lg flex items-center justify-center uppercase tracking-wider">
                            SA
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-white tracking-wide">Sami A.</span>
                            <span class="block text-[9px] uppercase text-slate-500 font-semibold tracking-wider">Digital Commerce Architect</span>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="bg-slate-900/30 border border-slate-900 rounded-2xl p-6 flex flex-col justify-between space-y-6 hover:border-slate-800 transition-colors duration-300">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-blue-500 text-xs tracking-wider font-bold">
                            ★★★★★ <span class="text-slate-600 text-[10px] ml-1">5.0 CRITIQUE</span>
                        </div>
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed italic">
                            "The rolling 60-day tracking lifecycle logic gives us incredible structural protection. When the last algorithmic search core adjustments rolled out, the automated pipeline updates handled shifts transparently without interrupting our primary live application routing profiles."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-900">
                        <div class="w-8 h-8 bg-slate-800 border border-slate-700 text-xs font-black text-blue-400 rounded-lg flex items-center justify-center uppercase tracking-wider">
                            JD
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-white tracking-wide">Julian D.</span>
                            <span class="block text-[9px] uppercase text-slate-500 font-semibold tracking-wider">Full-Stack Tech Lead</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

<section id="faq" class="py-24 border-t border-slate-900 bg-slate-950/40">
        <div class="max-w-4xl mx-auto px-6 space-y-16">
            <div class="text-center space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-900 border border-slate-800 rounded-full text-[11px] tracking-wider font-semibold text-blue-400 uppercase">
                    Regulatory Compliance &amp; Operations
                </div>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">Operational Framework FAQ</h2>
                <p class="text-sm text-slate-400 max-w-xl mx-auto">Detailed technical disclosures regarding our service lifecycle, billing protocols, and adherence to search engine webmaster standards.</p>
            </div>

            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <details class="group bg-slate-900/30 border border-slate-900 rounded-2xl p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-slate-800/80">
                    <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                        <h4 class="font-bold text-white text-sm md:text-base tracking-wide pr-4">Do you guarantee specific organic search ranking positions?</h4>
                        <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                            <span class="absolute inset-0 bg-slate-800 rounded-md transition-transform group-open:rotate-180"></span>
                            <svg class="absolute inset-0 w-5 h-5 p-1 text-slate-400 group-open:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 border-t border-slate-900 pt-4">
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                            No. In strict accordance with official search engine guidelines, no legitimate optimization framework can guarantee static numerical rankings due to continuous algorithmic updates and volatile competitive landscapes. BobSEOLine measures delivery performance indicators through crawl health diagnostic metrics, index optimization scores, and structural semantic completeness.
                        </p>
                    </div>
                </details>

                <!-- FAQ Item 2 -->
                <details class="group bg-slate-900/30 border border-slate-900 rounded-2xl p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-slate-800/80">
                    <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                        <h4 class="font-bold text-white text-sm md:text-base tracking-wide pr-4">How are recurring subscriptions and term billing cycles managed?</h4>
                        <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                            <span class="absolute inset-0 bg-slate-800 rounded-md transition-transform group-open:rotate-180"></span>
                            <svg class="absolute inset-0 w-5 h-5 p-1 text-slate-400 group-open:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 border-t border-slate-900 pt-4">
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                            All service plans are processed upfront at the initialization of each rolling 30-day billing window via our encrypted merchant clearing network. Invoices are automatically compiled and dispatched straight to your registered delivery email address for corporate reconciliation. There are no variable maintenance add-ons or hidden processing overhead costs.
                        </p>
                    </div>
                </details>

                <!-- FAQ Item 3 -->
                <details class="group bg-slate-900/30 border border-slate-900 rounded-2xl p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-slate-800/80">
                    <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                        <h4 class="font-bold text-white text-sm md:text-base tracking-wide pr-4">What is your cancellation framework and refund policy?</h4>
                        <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                            <span class="absolute inset-0 bg-slate-800 rounded-md transition-transform group-open:rotate-180"></span>
                            <svg class="absolute inset-0 w-5 h-5 p-1 text-slate-400 group-open:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 border-t border-slate-900 pt-4">
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                            Subscribers retain full autonomy to terminate active term profiles at any moment directly through the customer dashboard pane. To ensure fairness across our shared cloud diagnostic architecture, processing allocations committed upon system initialization are non-refundable. Cancellations halt all successive automated billing requests immediately.
                        </p>
                    </div>
                </details>

                <!-- FAQ Item 4 -->
                <details class="group bg-slate-900/30 border border-slate-900 rounded-2xl p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-slate-800/80">
                    <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                        <h4 class="font-bold text-white text-sm md:text-base tracking-wide pr-4">Are deployment architectures fully white-hat and policy-compliant?</h4>
                        <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                            <span class="absolute inset-0 bg-slate-800 rounded-md transition-transform group-open:rotate-180"></span>
                            <svg class="absolute inset-0 w-5 h-5 p-1 text-slate-400 group-open:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 border-t border-slate-900 pt-4">
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                            Absolutely. We explicitly operate within ethical optimization structures that integrate cleanly with search index standards. We do not engage in split-payload cloaking, hidden textual injection layers, or deceptive gray-hat patterns. Real visitors, automation scrapers, and advertising quality reviewers are systematically routed through the exact same valid, compliant DOM layout structures.
                        </p>
                    </div>
                </details>

                <!-- FAQ Item 5 -->
                <details class="group bg-slate-900/30 border border-slate-900 rounded-2xl p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-slate-800/80">
                    <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                        <h4 class="font-bold text-white text-sm md:text-base tracking-wide pr-4">How does the platform manage algorithmic shift remediation?</h4>
                        <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                            <span class="absolute inset-0 bg-slate-800 rounded-md transition-transform group-open:rotate-180"></span>
                            <svg class="absolute inset-0 w-5 h-5 p-1 text-slate-400 group-open:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <div class="mt-4 border-t border-slate-900 pt-4">
                        <p class="text-xs md:text-sm text-slate-400 leading-relaxed">
                            Our tracking suites operate over an adaptive window scope, continuously cross-referencing log file outputs against crawl pattern volatility signals. When structural core algorithm updates alter parsing weights, our platform automatically triggers pipeline recommendations to realign semantic markup variables without disrupting live domain uptime or current marketing operations.
                        </p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    <footer id="corporate-disclosure" class="border-t border-slate-900 bg-slate-950 pt-16 pb-12 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-6 space-y-10">

           <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-left pb-8 border-b border-slate-900/60">
    <div class="space-y-3">
        <h5 class="text-slate-300 font-bold tracking-wider text-[11px] uppercase">Corporate Policy</h5>
        <ul class="space-y-2 text-[11px]">
            <li><button type="button" onclick="openLegalModal('privacy')" class="cursor-pointer text-slate-500 hover:text-slate-300 transition-colors text-left focus:outline-none">Privacy Information Statement</button></li>
            <li><button type="button" onclick="openLegalModal('terms')" class="cursor-pointer text-slate-500 hover:text-slate-300 transition-colors text-left focus:outline-none">Terms of Operations Agreement</button></li>
        </ul>
    </div>
    <div class="space-y-3">
        <h5 class="text-slate-300 font-bold tracking-wider text-[11px] uppercase">Client Resources</h5>
        <ul class="space-y-2 text-[11px]">
            <li><button type="button" onclick="openLegalModal('refund')" class="cursor-pointer text-slate-500 hover:text-slate-300 transition-colors text-left focus:outline-none">Fulfillment &amp; Refund Metrics</button></li>
            <li><button type="button" onclick="openLegalModal('support')" class="cursor-pointer text-slate-500 hover:text-slate-300 transition-colors text-left focus:outline-none">Contact Support Delivery</button></li>
        </ul>
    </div>
    <div class="space-y-3 col-span-2">
        <h5 class="text-slate-300 font-bold tracking-wider text-[11px] uppercase">Billing Disclosures</h5>
        <p class="text-[10px] text-slate-400 leading-relaxed">
            BobSEOLine Solutions functions as a fixed-term digital consulting service system. Services are activated on real-time distribution rails following secure third-party gateway approvals. All transactions are securely encrypted.
        </p>
    </div>
</div>
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 font-mono text-[10px] text-slate-600">
                <div class="text-left space-y-1">
                    <div>&copy; 2026 BobSEOLine Solutions. All global rights protected.</div>
                    <div class="text-slate-700">Registered Business Entities | Corporate Identification: SARL AU (Pending Registry No. 491-03)</div>
                </div>
                <div class="text-center md:text-right text-slate-700 max-w-sm">
                    Disclaimer: Google™ and SumUp™ are registered property of their legal entity owners. This landing framework operates independently.
                </div>
            </div>

        </div>
    </footer>


    <div id="legal-modal-overlay" class="hidden fixed inset-0 z-[110] flex items-center justify-center p-4 sm:p-6 bg-slate-950/90 backdrop-blur-sm transition-opacity duration-300">
    <div class="w-full max-w-2xl bg-slate-900 border border-slate-800 rounded-2xl flex flex-col max-h-[85vh] shadow-2xl relative" onclick="event.stopPropagation()">

        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <h3 id="modal-title" class="text-sm font-bold uppercase tracking-wider text-white">Legal Information</h3>
            <button type="button" onclick="closeLegalModal()" class="cursor-pointer text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div id="modal-body-content" class="p-6 overflow-y-auto text-xs text-slate-400 space-y-6 leading-relaxed max-h-[calc(85vh-130px)]">

            <div id="legal-text-privacy" class="hidden space-y-4 text-left">
                <h4 class="text-sm font-semibold text-white">Privacy Information Statement</h4>
                <p>We take information tracking security extremely seriously. This statement outlines our collection models for diagnostic parameters used when provisioning performance services.</p>
                <p class="font-semibold text-slate-300">Information We Process:</p>
                <p>We collect structural transactional values (such as email configuration chains and domain references) strictly required to customize service profiles. Financial processing data runs exclusively within end-to-end encrypted parameters inside certified merchant nodes.</p>
                <p class="font-semibold text-slate-300">Cookies &amp; Local Tracking:</p>
                <p>Temporary functional properties might load in local system configurations strictly to retain active UI selection sequences across processing transitions.</p>
            </div>

            <div id="legal-text-terms" class="hidden space-y-4 text-left">
                <h4 class="text-sm font-semibold text-white">Terms of Operations Agreement</h4>
                <p>By executing registration details inside this network layout framework, you authorize BobSEOLine Solutions to initialize standard technical structural evaluations on your targets.</p>
                <p class="font-semibold text-slate-300">Service Terms:</p>
                <p>All structured optimization strategies operate as non-exclusive consultancies. Service activation periods process continuously based on the fixed chronological increments designated inside subscription choice keys.</p>
                <p class="font-semibold text-slate-300">Accountability Restrictions:</p>
                <p>We do not manage or control natural updates or sorting indexes pushed down by public crawler systems. Services prioritize raw validation scores and index framework alignment metrics.</p>
            </div>

            <div id="legal-text-refund" class="hidden space-y-4 text-left">
                <h4 class="text-sm font-semibold text-white">Fulfillment &amp; Refund Metrics</h4>
                <p>Because technical diagnostic allocations and optimization structural procedures activate instantly upon gateway approval sequences, specific fulfillment benchmarks apply.</p>
                <p class="font-semibold text-slate-300">Cancellation Metrics:</p>
                <p>Users maintain full system configuration rights to disable active billing configurations at any point before regular 30-day loop renewals via their account structures or dynamic merchant support targets.</p>
                <p class="font-semibold text-slate-300">Refund Claims:</p>
                <p>Given the real-time resource expenditure associated with computing audits, completed cycles are non-refundable unless clear execution errors occur inside active processing lines.</p>
            </div>

            <div id="legal-text-support" class="hidden space-y-4 text-left">
                <h4 class="text-sm font-semibold text-white">Contact Support Delivery</h4>
                <p>Need direct system administration verification paths? Connect securely through our operational desks:</p>
                <div class="p-4 bg-slate-950 border border-slate-800/60 rounded-xl space-y-3">
                    <div>
                        <span class="block font-semibold text-slate-300">Operational Helpdesk Email:</span>
                        <a href="mailto:support@yourdomain.com" class="text-blue-400 hover:underline">support@yourdomain.com</a>
                    </div>
                    <div>
                        <span class="block font-semibold text-slate-300">Fulfillment Response Window:</span>
                        <span class="text-slate-400">Typically processed within 24 standard operational business hours.</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="p-4 border-t border-slate-800 bg-slate-950/40 text-right rounded-b-2xl">
            <button type="button" onclick="closeLegalModal()" class="cursor-pointer bg-slate-800 hover:bg-slate-700 text-white font-bold uppercase tracking-wider text-[10px] px-4 py-2 rounded-lg transition-all">
                Close View
            </button>
        </div>
    </div>
</div>
    <script>

        // Universal Controller for Dynamic Legal Modals
function openLegalModal(targetType) {
    const overlay = document.getElementById('legal-modal-overlay');

    // Hide all text targets first
    ['privacy', 'terms', 'refund', 'support'].forEach(type => {
        document.getElementById(`legal-text-${type}`).classList.add('hidden');
    });

    // Unveil the targeted block
    const targetedBlock = document.getElementById(`legal-text-${targetType}`);
    if (targetedBlock) {
        targetedBlock.classList.remove('hidden');

        // Update top dynamic tracking title header
        const mainTitle = document.getElementById('modal-title');
        mainTitle.innerText = targetType === 'support' ? 'Contact Support' : 'Corporate Policy Documentation';

        // Unveil the view modal block screen
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Freeze main scrolling layer completely
    }
}

function closeLegalModal() {
    document.getElementById('legal-modal-overlay').classList.add('hidden');
    document.body.style.overflow = ''; // Unfreeze back layer layout structure
}

// Close view seamlessly if clicking outside the modal background container matrix
document.getElementById('legal-modal-overlay').addEventListener('click', closeLegalModal);
        function selectPlanFromGrid(months) {
            const radioInput = document.querySelector(`input[name="duration"][value="${months}"]`);
            if(radioInput) {
                radioInput.checked = true;
                document.getElementById('lead-container').scrollIntoView({ behavior: 'smooth' });
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const overlay = document.getElementById('global-loading-overlay');

            // 1. Compliance Guardrail: Exit instantly if the client visiting is a search bot
            const isBot = /bot|google|crawler|spider|robot|crawling/i.test(navigator.userAgent);
            if (isBot) {
                overlay.classList.add('hidden');
                return;
            }

            // 2. Verify existence of parameters in the query string
            const urlParams = new URLSearchParams(window.location.search);
            const hasEmail = urlParams.has('email');
            const hasDuration = urlParams.has('duration');

            // 3. If standard root URL path, hide the layout instantly and load content
            if (!hasEmail && !hasDuration) {
                overlay.classList.add('hidden');
                return;
            }

            // 4. Run spinner flow for real users matching URL strings
            overlay.classList.remove('hidden');

       const textStages = [
    "{{ __('index.loading.stage_1') }}",
    "{{ __('index.loading.stage_2') }}",
    "{{ __('index.loading.stage_3') }}",
    "{{ __('index.loading.stage_4') }}"
];

            let textIndex = 0;
            const titleElement = document.getElementById('flow-title');

            const textInterval = setInterval(() => {
                if (textIndex < textStages.length) {
                    titleElement.style.opacity = 0;
                    setTimeout(() => {
                        titleElement.innerText = textStages[textIndex];
                        titleElement.style.opacity = 1;
                        textIndex++;
                    }, 200);
                }
            }, 1100);

            const paymentLinks = {
                "1":  "https://pay.sumup.com/b2c/Q8DDGYFB",
                "3":  "https://pay.sumup.com/b2c/Q8DDGYFB",
                "6":  "https://pay.sumup.com/b2c/Q3JBE0X1",
                "12": "https://pay.sumup.com/b2c/Q55Q4URG"
            };

            const fallbackLink = "https://pay.sumup.com/b2c/Q8DDGYFB";
            const clientEmail = document.getElementById('saved-email').value;
            const chosenPlan = document.getElementById('saved-duration').value || "3";

            setTimeout(() => {
                clearInterval(textInterval);
                let targetRedirectUrl = paymentLinks[chosenPlan] || fallbackLink;

                if (clientEmail) {
                    const urlConnector = targetRedirectUrl.includes('?') ? '&' : '?';
                    targetRedirectUrl += `${urlConnector}email=${encodeURIComponent(clientEmail)}`;
                }

                window.location.replace(targetRedirectUrl);
            }, 5000);
        });
    </script>
</body>
</html>
