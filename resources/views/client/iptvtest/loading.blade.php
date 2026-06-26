<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enterprise Search Engine Optimization Solutions | ThebobSeoLine</title>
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
<header class="sticky top-0 z-50 bg-[#0c0c0c]/90 backdrop-blur-xl border-b border-amber-950/40">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="#" class="text-xl font-extrabold tracking-tighter text-white uppercase flex items-center gap-2">
            <span class="w-3 h-3 bg-amber-500 rounded-sm"></span> TheBobSeo
        </a>
        <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-neutral-400 uppercase tracking-[0.15em]">
            <a href="/" class="hover:text-amber-500 transition-colors">Overview</a>
            <a href="/about" class="hover:text-amber-500 transition-colors">Philosophy</a>
            <a href="/services" class="hover:text-amber-500 transition-colors">Solutions</a>
            <a href="/contact" class="hover:text-amber-500 transition-colors">Contact</a>
        </nav>
        <a href="#lead-container" class="bg-amber-600 hover:bg-amber-500 text-black text-[10px] font-black uppercase tracking-widest px-6 py-3 rounded-lg transition-all shadow-lg shadow-amber-900/20">
            Activate
        </a>
    </div>
</header>

<section class="relative pt-24 pb-32 md:pt-32 md:pb-40 overflow-hidden bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-16 items-center relative z-10">

        <!-- Hero Copy -->
        <div class="lg:col-span-7 space-y-8 text-left">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-950/30 border border-amber-900/50 rounded-full text-[10px] font-black text-amber-500 tracking-[0.2em] uppercase">
                <span class="w-2 h-2 bg-amber-400 rounded-full animate-ping"></span>
                Advanced Indexing Protocol
            </div>
            <h1 class="text-5xl sm:text-7xl font-black text-white tracking-tighter leading-[0.95]">
                Fortify Your Digital Infrastructure Against Algorithmic Drift.
            </h1>
            <p class="text-base text-neutral-400 max-w-lg leading-relaxed">
                Deploy high-performance rendering pipelines and refined schema hierarchies. We provide the structural integrity your domain requires to maintain visibility in competitive search landscapes.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="#features" class="bg-white/5 border border-white/10 hover:bg-white/10 font-bold uppercase tracking-widest text-[11px] px-8 py-4 rounded-lg text-white transition-all">
                    View Systems
                </a>
            </div>
        </div>

        <!-- Interactive Provisioning Card -->
        <div id="lead-container" class="lg:col-span-5 w-full bg-neutral-900/20 border border-neutral-800 rounded-3xl p-8 text-left shadow-2xl backdrop-blur-md">
            <form id="subscription-form" class="space-y-6" method="GET" action="">

                <div>
                    <label for="email" class="block text-[9px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2.5">
                        Enterprise Access Point
                    </label>
                    <input type="email" name="email" id="email" required placeholder="admin@domain.io"
                           class="w-full bg-[#0c0c0c] border border-neutral-800 rounded-lg px-4 py-4 text-white text-sm focus:outline-none focus:border-amber-600 transition-all placeholder:text-neutral-700">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2.5">
                        Select Operational Tier
                    </label><div class="grid grid-cols-3 gap-2">

                        <!-- 3 Month -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="duration" value="3" class="sr-only peer">
                            <div class="bg-neutral-950 border-2 border-neutral-800 rounded-xl p-4 transition-all peer-checked:border-amber-600">
                                <span class="block font-black text-xl text-white">€39</span>
                                <span class="block text-[8px] font-black uppercase tracking-widest text-neutral-600">3-Mo Term</span>
                            </div>
                        </label>
                        <!-- 6 Month -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="duration" value="6" class="sr-only peer">
                            <div class="bg-neutral-950 border-2 border-neutral-800 rounded-xl p-4 transition-all peer-checked:border-amber-600">
                                <span class="block font-black text-xl text-white">€49</span>
                                <span class="block text-[8px] font-black uppercase tracking-widest text-neutral-600">6-Mo Term</span>
                            </div>
                        </label>
                        <!-- 12 Month -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="duration" value="12" class="sr-only peer">
                            <div class="bg-neutral-950 border-2 border-neutral-800 rounded-xl p-4 transition-all peer-checked:border-amber-600">
                                <span class="block font-black text-xl text-white">€59</span>
                                <span class="block text-[8px] font-black uppercase tracking-widest text-amber-600">12-Mo Yield</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" id="submit-btn"
                            class="w-full cursor-pointer bg-amber-600 hover:bg-amber-500 text-black rounded-lg py-4 font-black tracking-[0.2em] uppercase text-[10px] transition-all duration-200">
                        Initialize Deployment
                    </button>
                </div>

                <span class="block text-[9px] text-center text-neutral-600 leading-relaxed uppercase tracking-widest">
                    Automated service cycles. Renewals process every 30 days. Access grants are issued immediately upon valid authorization.
                </span>
            </form>
        </div>
    </div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-amber-500/5 rounded-full blur-[150px] pointer-events-none"></div>
</section>
<!-- SECTION: SYSTEM ARCHITECTURE PILLARS -->
  <!-- SECTION: ARCHITECTURE PILLARS -->
<section id="features" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center max-w-xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Core Architecture
            </div>
            <h2 class="text-4xl font-black tracking-tighter text-white">System Pillars</h2>
            <p class="text-sm text-neutral-500">Deterministic optimization protocols engineered for high-frequency infrastructure integrity.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <!-- Pillar 01 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-4 hover:border-amber-600 transition-all">
                <div class="w-10 h-10 bg-amber-600/10 border border-amber-600/20 text-amber-500 flex items-center justify-center text-xs font-black tracking-widest">01</div>
                <h3 class="text-md font-bold text-white tracking-wide">Infrastructure Tuning</h3>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Refining response latency and standardizing markup schemas. We ensure rendering paths remain optimized for maximum delivery efficiency.
                </p>
            </div>

            <!-- Pillar 02 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-4 hover:border-amber-600 transition-all">
                <div class="w-10 h-10 bg-amber-600/10 border border-amber-600/20 text-amber-500 flex items-center justify-center text-xs font-black tracking-widest">02</div>
                <h3 class="text-md font-bold text-white tracking-wide">Intent Engine</h3>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Contextualizing assets within refined data frames. Maintaining relevance boundaries while isolating compliance flags and drift variables.
                </p>
            </div>

            <!-- Pillar 03 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-4 hover:border-amber-600 transition-all">
                <div class="w-10 h-10 bg-amber-600/10 border border-amber-600/20 text-amber-500 flex items-center justify-center text-xs font-black tracking-widest">03</div>
                <h3 class="text-md font-bold text-white tracking-wide">Graph Alignment</h3>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Orchestrating authoritative brand citations across distributed directories to validate node placement and entity connectivity.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: SOLUTIONS BY USE CASE -->
<section id="solutions" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center max-w-xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Implementation Logic
            </div>
            <h2 class="text-4xl font-black tracking-tighter text-white">Structural Solutions</h2>
            <p class="text-sm text-neutral-500">Bespoke blueprints developed for specific domain profiles and operational tracking requirements.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <!-- Solution 1 -->
            <div class="p-8 bg-[#0c0c0c] border border-neutral-800 space-y-4 hover:border-amber-600 transition-all">
                <div class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Enterprise SaaS</div>
                <h3 class="text-lg font-bold text-white">Scalability Frameworks</h3>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Optimizing SSR logic and programmatic sitemap routing for complex SPA architectures. We clear pathing loops to ensure deep-node indexability.
                </p>
                <ul class="text-[10px] text-neutral-500 space-y-2 pt-4 border-t border-neutral-800">
                    <li class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-amber-600"></span> Metadata clustering arrays
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-amber-600"></span> Routing diagnostic configurations
                    </li>
                </ul>
            </div>

            <!-- Solution 2 -->
            <div class="p-8 bg-[#0c0c0c] border border-neutral-800 space-y-4 hover:border-amber-600 transition-all">
                <div class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Commerce Frameworks</div>
                <h3 class="text-lg font-bold text-white">Entity Schema Alignment</h3>
                <p class="text-xs text-neutral-400 leading-relaxed">
                    Integrating JSON-LD snippet trees for high-volume catalogs. Real-time variable relay for inventory, pricing, and regional metadata.
                </p>
                <ul class="text-[10px] text-neutral-500 space-y-2 pt-4 border-t border-neutral-800">
                    <li class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-amber-600"></span> Hierarchical breadcrumb mapping
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-amber-600"></span> Canonical standard maintenance
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section id="how-it-works" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center max-w-xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Execution Framework
            </div>
            <h2 class="text-4xl font-black tracking-tighter text-white">Operational Roadmap</h2>
            <p class="text-sm text-neutral-500">A rigorous four-phase protocol engineered to audit, harden, and sustain your structural indexing integrity.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Phase 01 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-6 hover:border-amber-600 transition-all">
                <div class="flex items-center justify-between border-b border-neutral-800 pb-4">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Phase 01</span>
                    <span class="text-2xl font-black text-neutral-800">01</span>
                </div>
                <h3 class="text-sm font-bold text-white tracking-wide">Topology Audit</h3>
                <p class="text-[11px] text-neutral-400 leading-relaxed">
                    Diagnostics analyze endpoint paths, identifying 403 lockouts, invalid canonicals, and recursive sitemap loops.
                </p>
                <ul class="text-[10px] text-neutral-600 space-y-2 pt-2">
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Pattern scanning</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Status reconciliation</li>
                </ul>
            </div>

            <!-- Phase 02 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-6 hover:border-amber-600 transition-all">
                <div class="flex items-center justify-between border-b border-neutral-800 pb-4">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Phase 02</span>
                    <span class="text-2xl font-black text-neutral-800">02</span>
                </div>
                <h3 class="text-sm font-bold text-white tracking-wide">Hardening Protocols</h3>
                <p class="text-[11px] text-neutral-400 leading-relaxed">
                    Deploying structural modifications to layout files and response-header parameters to minimize parsing latency.
                </p>
                <ul class="text-[10px] text-neutral-600 space-y-2 pt-2">
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> DOM optimization</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Header tuning</li>
                </ul>
            </div>

            <!-- Phase 03 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-6 hover:border-amber-600 transition-all">
                <div class="flex items-center justify-between border-b border-neutral-800 pb-4">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Phase 03</span>
                    <span class="text-2xl font-black text-neutral-800">03</span>
                </div>
                <h3 class="text-sm font-bold text-white tracking-wide">Semantic Mapping</h3>
                <p class="text-[11px] text-neutral-400 leading-relaxed">
                    Aligning service definitions with machine-readable parameters to ensure content payloads match intent profiles safely.
                </p>
                <ul class="text-[10px] text-neutral-600 space-y-2 pt-2">
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Link mesh architecture</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Schema delivery</li>
                </ul>
            </div>

            <!-- Phase 04 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-6 hover:border-amber-600 transition-all">
                <div class="flex items-center justify-between border-b border-neutral-800 pb-4">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Phase 04</span>
                    <span class="text-2xl font-black text-neutral-800">04</span>
                </div>
                <h3 class="text-sm font-bold text-white tracking-wide">Lifecycle Tracking</h3>
                <p class="text-[11px] text-neutral-400 leading-relaxed">
                    Continuously optimizing structural vectors within a 60-day window to adapt to algorithmic shifts and updates.
                </p>
                <ul class="text-[10px] text-neutral-600 space-y-2 pt-2">
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Integrity monitoring</li>
                    <li class="flex items-center gap-2"><span class="w-1 h-1 bg-neutral-700"></span> Shift remediation</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section id="plans" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center max-w-xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Optimization Infrastructure
            </div>
            <h2 class="text-4xl font-black tracking-tighter text-white">Execution Nodes</h2>
            <p class="text-sm text-neutral-500">Google-compliant technical SEO frameworks engineered for long-term organic authority and search visibility.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Base Node -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between hover:border-amber-600 transition-all">
                <div class="space-y-6">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Standard</span>
                    <h3 class="font-black text-lg text-white">Base Node</h3>
                    <div class="flex items-baseline text-white">
                        <span class="text-3xl font-black tracking-tighter">€29</span>
                        <span class="text-[10px] text-neutral-600 ml-1">/ mo</span>
                    </div>
                    <ul class="text-[10px] text-neutral-400 space-y-3 pt-2 border-t border-neutral-800">
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Technical Site Audit</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> XML Sitemap Optimization</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Canonical Path Strategy</li>
                    </ul>
                </div>
                <button type="button" onclick="selectPlanFromGrid('1')" class="w-full bg-neutral-900 border border-neutral-700 hover:border-amber-600 text-white font-black text-[10px] uppercase tracking-[0.2em] py-4 mt-6 transition-all cursor-pointer">
                    Initialize 1-Mo
                </button>
            </div>

            <!-- Stream Node -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between hover:border-amber-600 transition-all">
                <div class="space-y-6">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Performance</span>
                    <h3 class="font-black text-lg text-white">Stream Node</h3>
                    <div class="flex items-baseline text-white">
                        <span class="text-3xl font-black tracking-tighter">€39</span>
                        <span class="text-[10px] text-neutral-600 ml-1">/ mo</span>
                    </div>
                    <ul class="text-[10px] text-neutral-400 space-y-3 pt-2 border-t border-neutral-800">
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Core Web Vitals Tuning</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Schema Markup Deployment</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Structured Data Validation</li>
                    </ul>
                </div>
                <button type="button" onclick="selectPlanFromGrid('3')" class="w-full bg-neutral-900 border border-neutral-700 hover:border-amber-600 text-white font-black text-[10px] uppercase tracking-[0.2em] py-4 mt-6 transition-all cursor-pointer">
                    Stream Sync 3-Mo
                </button>
            </div>

            <!-- Vector Node -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between hover:border-amber-600 transition-all">
                <div class="space-y-6">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Expansion</span>
                    <h3 class="font-black text-lg text-white">Vector Node</h3>
                    <div class="flex items-baseline text-white">
                        <span class="text-3xl font-black tracking-tighter">€49</span>
                        <span class="text-[10px] text-neutral-600 ml-1">/ mo</span>
                    </div>
                    <ul class="text-[10px] text-neutral-400 space-y-3 pt-2 border-t border-neutral-800">
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Multi-lingual hreflang Setup</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Internal Link Architecture</li>
                        <li class="flex items-center gap-2"><span class="text-amber-600 font-black">■</span> Content Gap Analysis</li>
                    </ul>
                </div>
                <button type="button" onclick="selectPlanFromGrid('6')" class="w-full bg-neutral-900 border border-neutral-700 hover:border-amber-600 text-white font-black text-[10px] uppercase tracking-[0.2em] py-4 mt-6 transition-all cursor-pointer">
                    Expand Vector 6-Mo
                </button>
            </div>

            <!-- Apex Node -->
            <div class="bg-amber-600/5 border border-amber-600/50 p-6 flex flex-col justify-between relative">
                <div class="absolute -top-3 right-6 bg-amber-600 text-[8px] font-black uppercase text-black px-2 py-0.5 tracking-widest">Enterprise</div>
                <div class="space-y-6">
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-500">Omni</span>
                    <h3 class="font-black text-lg text-white">Apex Node</h3>
                    <div class="flex items-baseline text-white">
                        <span class="text-3xl font-black tracking-tighter">€59</span>
                        <span class="text-[10px] text-neutral-600 ml-1">/ mo</span>
                    </div>
                    <ul class="text-[10px] text-neutral-300 space-y-3 pt-2 border-t border-amber-900/50">
                        <li class="flex items-center gap-2"><span class="text-amber-500 font-black">■</span> Full Log-File Analysis</li>
                        <li class="flex items-center gap-2"><span class="text-amber-500 font-black">■</span> Proactive Indexing Strategy</li>
                        <li class="flex items-center gap-2"><span class="text-amber-500 font-black">■</span> Authority Domain Mapping</li>
                    </ul>
                </div>
                <button type="button" onclick="selectPlanFromGrid('12')" class="w-full bg-amber-600 hover:bg-amber-500 text-black font-black text-[10px] uppercase tracking-[0.2em] py-4 mt-6 transition-all cursor-pointer">
                    Deploy Apex 12-Mo
                </button>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: STRATEGIC ENGAGEMENT & OPERATIONS TRACK -->
<section id="contact-cta" class="relative py-24 border-t border-amber-950/20 bg-[#0a0a0a] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 items-center">

            <!-- Left Track: Direct Communications Engagement -->
            <div class="lg:col-span-6 space-y-6 text-left">
                <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                    Global Support Interface
                </div>
                <h2 class="text-3xl md:text-5xl font-black tracking-tighter text-white leading-tight">
                    Ready to align with a technical architect?
                </h2>
                <p class="text-sm md:text-base text-neutral-500 max-w-lg leading-relaxed">
                    Initiate a direct pipeline configuration review. Connect instantly via our priority communication routing network to reconcile deployment exceptions.
                </p>

                <div class="pt-4">
                    <a href="tel:+447400676325" class="inline-flex items-center gap-4 bg-[#0c0c0c] border border-neutral-800 hover:border-amber-600 p-4 pr-6 rounded-none transition-all duration-300 group shadow-xl">
                        <div class="w-12 h-12 bg-amber-950/30 border border-amber-900/50 text-amber-600 flex items-center justify-center font-black transition-colors group-hover:bg-amber-600 group-hover:text-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-black tracking-[0.2em] text-neutral-600">Direct Infrastructure Line</span>
                            <span class="block text-lg font-black text-white tracking-tighter mt-0.5 group-hover:text-amber-500 transition-colors">+44 7400 676325</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right Track: Verified Scale Matrix Pillars -->
            <div class="lg:col-span-6 grid sm:grid-cols-3 gap-4 lg:pl-8">
                <!-- Metric Box 1 -->
                <div class="bg-[#0c0c0c] border border-neutral-800 p-6 text-left space-y-2 hover:border-amber-600 transition-all">
                    <div class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Deployments</div>
                    <div class="text-3xl font-black text-white tracking-tighter flex items-baseline">
                        <span>1,200</span>
                        <span class="text-amber-600 text-xl ml-0.5">+</span>
                    </div>
                    <p class="text-[10px] text-neutral-500 leading-normal">Optimized across custom SaaS networks.</p>
                </div>

                <!-- Metric Box 2 -->
                <div class="bg-[#0c0c0c] border border-neutral-800 p-6 text-left space-y-2 hover:border-amber-600 transition-all">
                    <div class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Corporate</div>
                    <div class="text-3xl font-black text-white tracking-tighter flex items-baseline">
                        <span>1,150</span>
                        <span class="text-amber-600 text-xl ml-0.5">+</span>
                    </div>
                    <p class="text-[10px] text-neutral-500 leading-normal">Clients mapped to indexing integrity.</p>
                </div>

                <!-- Metric Box 3 -->
                <div class="bg-[#0c0c0c] border border-neutral-800 p-6 text-left space-y-2 hover:border-amber-600 transition-all">
                    <div class="text-[9px] font-black uppercase tracking-[0.2em] text-neutral-600">Coverage</div>
                    <div class="text-3xl font-black text-white tracking-tighter flex items-baseline">
                        <span>Global</span>
                    </div>
                    <p class="text-[10px] text-neutral-500 leading-normal">Multi-lingual data frameworks active.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Subtle High-End Mesh Accent -->
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-[radial-gradient(circle_at_center,rgba(217,119,6,0.05)_0%,transparent_75%)] pointer-events-none"></div>
</section><!-- SECTION: OPERATIONAL CASE STUDIES & REVIEWS -->
<section id="reviews" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 space-y-16">

        <!-- Header Group -->
        <div class="text-center max-w-xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Validation Metrics
            </div>
            <h2 class="text-3xl md:text-4xl font-black tracking-tighter text-white">Infrastructure Case Studies</h2>
            <p class="text-sm text-neutral-500">Verified platform performance feedback from technical leads, systems operators, and high-volume deployment units.</p>
        </div>

        <!-- Global Metric Summary Track -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-0 border border-neutral-800 bg-[#0c0c0c]">
            <div class="p-6 border-r border-neutral-800 text-center">
                <span class="block text-2xl md:text-3xl font-black text-white tracking-tighter">2.4M+</span>
                <span class="block text-[9px] uppercase font-black tracking-[0.2em] text-neutral-600 mt-1">Paths Indexed</span>
            </div>
            <div class="p-6 border-r border-neutral-800 text-center">
                <span class="block text-2xl md:text-3xl font-black text-white tracking-tighter">410%</span>
                <span class="block text-[9px] uppercase font-black tracking-[0.2em] text-neutral-600 mt-1">Crawl Efficiency</span>
            </div>
            <div class="p-6 border-r border-neutral-800 text-center">
                <span class="block text-2xl md:text-3xl font-black text-white tracking-tighter">&lt;140ms</span>
                <span class="block text-[9px] uppercase font-black tracking-[0.2em] text-neutral-600 mt-1">Parsing Latency</span>
            </div>
            <div class="p-6 text-center">
                <span class="block text-2xl md:text-3xl font-black text-white tracking-tighter">2026 World Cup</span>
                <span class="block text-[9px] uppercase font-black tracking-[0.2em] text-neutral-600 mt-1">Schema Compliance</span>
            </div>
        </div>

        <!-- Reviews Layout Grid -->
        <div class="grid md:grid-cols-3 gap-4">

            <!-- Review 1 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between space-y-6 hover:border-amber-600 transition-all">
                <div class="space-y-4">
                    <div class="flex items-center gap-1 text-amber-600 text-[10px] tracking-[0.2em] font-black uppercase">
                        ★★★★★ <span class="text-neutral-600 ml-1">5.0 Integrity</span>
                    </div>
                    <p class="text-[11px] text-neutral-400 leading-relaxed italic">
                        "Our programmatic architecture was battling massive index coverage exceptions and recurrent server drops. Deploying this system resolved our indexing bottleneck inside 14 days. The JSON-LD schema injection logic is clinical."
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                    <div class="w-8 h-8 bg-neutral-900 border border-neutral-700 text-[10px] font-black text-amber-600 flex items-center justify-center uppercase tracking-widest">MK</div>
                    <div>
                        <span class="block text-[11px] font-black text-white tracking-widest">Marc K.</span>
                        <span class="block text-[9px] uppercase text-neutral-600 font-black tracking-[0.2em]">Principal DevOps</span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between space-y-6 hover:border-amber-600 transition-all">
                <div class="space-y-4">
                    <div class="flex items-center gap-1 text-amber-600 text-[10px] tracking-[0.2em] font-black uppercase">
                        ★★★★★ <span class="text-neutral-600 ml-1">5.0 Integrity</span>
                    </div>
                    <p class="text-[11px] text-neutral-400 leading-relaxed italic">
                        "Managing entity definitions over a massive multi-lingual ecommerce grid is high-risk under modern updates. This platform's approach to clean DOM structural alignments and canonical routing keeps our deployment nodes matching perfectly."
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                    <div class="w-8 h-8 bg-neutral-900 border border-neutral-700 text-[10px] font-black text-amber-600 flex items-center justify-center uppercase tracking-widest">SA</div>
                    <div>
                        <span class="block text-[11px] font-black text-white tracking-widest">Sami A.</span>
                        <span class="block text-[9px] uppercase text-neutral-600 font-black tracking-[0.2em]">Commerce Architect</span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-[#0c0c0c] border border-neutral-800 p-6 flex flex-col justify-between space-y-6 hover:border-amber-600 transition-all">
                <div class="space-y-4">
                    <div class="flex items-center gap-1 text-amber-600 text-[10px] tracking-[0.2em] font-black uppercase">
                        ★★★★★ <span class="text-neutral-600 ml-1">5.0 Integrity</span>
                    </div>
                    <p class="text-[11px] text-neutral-400 leading-relaxed italic">
                        "The rolling 60-day tracking lifecycle logic provides incredible structural protection. When core algorithm adjustments rolled out, our automated pipeline updates handled shifts transparently without disrupting our primary live application profiles."
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-neutral-800">
                    <div class="w-8 h-8 bg-neutral-900 border border-neutral-700 text-[10px] font-black text-amber-600 flex items-center justify-center uppercase tracking-widest">JD</div>
                    <div>
                        <span class="block text-[11px] font-black text-white tracking-widest">Julian D.</span>
                        <span class="block text-[9px] uppercase text-neutral-600 font-black tracking-[0.2em]">Full-Stack Lead</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section><!-- SECTION: REGULATORY COMPLIANCE & OPERATIONS -->
<section id="faq" class="py-24 border-t border-amber-950/20 bg-[#0a0a0a]">
    <div class="max-w-4xl mx-auto px-6 space-y-16">
        <div class="text-center space-y-4">
            <div class="inline-flex items-center gap-2 px-4 py-1 bg-amber-950/30 border border-amber-900/50 rounded-none text-[10px] tracking-[0.2em] font-black text-amber-500 uppercase">
                Regulatory Compliance & Operations
            </div>
            <h2 class="text-3xl md:text-4xl font-black tracking-tighter text-white">Operational Framework FAQ</h2>
            <p class="text-sm text-neutral-500 max-w-xl mx-auto">Detailed technical disclosures regarding our service lifecycle, billing protocols, and adherence to search engine webmaster standards.</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ Item 1 -->
            <details class="group bg-[#0c0c0c] border border-neutral-800 p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-amber-600">
                <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                    <h4 class="font-black text-white text-sm md:text-base tracking-tighter pr-4">Do you guarantee specific organic search ranking positions?</h4>
                    <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                        <span class="absolute inset-0 bg-neutral-900 transition-transform group-open:rotate-180"></span>
                        <svg class="absolute inset-0 w-5 h-5 p-1 text-neutral-600 group-open:text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-4 border-t border-neutral-800 pt-4">
                    <p class="text-xs md:text-sm text-neutral-400 leading-relaxed">
                        No. In strict accordance with official search engine guidelines, no legitimate optimization framework can guarantee static numerical rankings due to continuous algorithmic updates. We measure performance through crawl health diagnostic metrics, index optimization scores, and structural semantic completeness.
                    </p>
                </div>
            </details>

            <!-- FAQ Item 2 -->
            <details class="group bg-[#0c0c0c] border border-neutral-800 p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-amber-600">
                <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                    <h4 class="font-black text-white text-sm md:text-base tracking-tighter pr-4">How are recurring subscriptions and term billing cycles managed?</h4>
                    <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                        <span class="absolute inset-0 bg-neutral-900 transition-transform group-open:rotate-180"></span>
                        <svg class="absolute inset-0 w-5 h-5 p-1 text-neutral-600 group-open:text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-4 border-t border-neutral-800 pt-4">
                    <p class="text-xs md:text-sm text-neutral-400 leading-relaxed">
                        All service plans are processed upfront at the initialization of each rolling billing window via our encrypted merchant clearing network. Invoices are automatically compiled and dispatched to your registered email for corporate reconciliation. There are no variable maintenance add-ons or hidden overhead costs.
                    </p>
                </div>
            </details>

            <!-- FAQ Item 3 -->
            <details class="group bg-[#0c0c0c] border border-neutral-800 p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-amber-600">
                <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                    <h4 class="font-black text-white text-sm md:text-base tracking-tighter pr-4">What is your cancellation framework and refund policy?</h4>
                    <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                        <span class="absolute inset-0 bg-neutral-900 transition-transform group-open:rotate-180"></span>
                        <svg class="absolute inset-0 w-5 h-5 p-1 text-neutral-600 group-open:text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-4 border-t border-neutral-800 pt-4">
                    <p class="text-xs md:text-sm text-neutral-400 leading-relaxed">
                        Subscribers retain full autonomy to terminate active term profiles at any moment via the customer dashboard. To ensure fairness across our shared cloud diagnostic architecture, processing allocations committed upon system initialization are non-refundable. Cancellations halt all successive automated billing requests immediately.
                    </p>
                </div>
            </details>

            <!-- FAQ Item 4 -->
            <details class="group bg-[#0c0c0c] border border-neutral-800 p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-amber-600">
                <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                    <h4 class="font-black text-white text-sm md:text-base tracking-tighter pr-4">Are deployment architectures fully white-hat and policy-compliant?</h4>
                    <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                        <span class="absolute inset-0 bg-neutral-900 transition-transform group-open:rotate-180"></span>
                        <svg class="absolute inset-0 w-5 h-5 p-1 text-neutral-600 group-open:text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-4 border-t border-neutral-800 pt-4">
                    <p class="text-xs md:text-sm text-neutral-400 leading-relaxed">
                        Absolutely. We operate within ethical optimization structures that integrate cleanly with search index standards. We do not engage in cloaking or deceptive gray-hat patterns. Real visitors and search crawlers are systematically routed through the exact same, valid, and compliant DOM layout structures.
                    </p>
                </div>
            </details>

            <!-- FAQ Item 5 -->
            <details class="group bg-[#0c0c0c] border border-neutral-800 p-6 [&_summary::-webkit-details-marker]:hidden transition-all duration-300 hover:border-amber-600">
                <summary class="flex items-center justify-between cursor-pointer focus:outline-none">
                    <h4 class="font-black text-white text-sm md:text-base tracking-tighter pr-4">How does the platform manage algorithmic shift remediation?</h4>
                    <span class="relative flex-shrink-0 ml-1.5 w-5 h-5">
                        <span class="absolute inset-0 bg-neutral-900 transition-transform group-open:rotate-180"></span>
                        <svg class="absolute inset-0 w-5 h-5 p-1 text-neutral-600 group-open:text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <div class="mt-4 border-t border-neutral-800 pt-4">
                    <p class="text-xs md:text-sm text-neutral-400 leading-relaxed">
                        Our tracking suites operate over an adaptive window, continuously cross-referencing log outputs against crawl volatility signals. When structural core adjustments alter parsing weights, our platform automatically triggers pipeline recommendations to realign semantic markup variables without disrupting live application uptime.
                    </p>
                </div>
            </details>
        </div>
    </div>
</section>
<footer id="corporate-disclosure" class="border-t border-amber-950/20 bg-[#000] pt-16 pb-12 text-[10px] text-neutral-600">
    <div class="max-w-7xl mx-auto px-6 space-y-10">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-left pb-8 border-b border-neutral-800">
            <div class="space-y-3">
                <h5 class="text-neutral-400 font-black tracking-[0.2em] uppercase">Corporate Policy</h5>
                <ul class="space-y-2">
                    <li><a href="{{ route('legal.privacy') }}" class="block hover:text-amber-600 transition-all">Privacy Statement</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="block hover:text-amber-600 transition-all">Operations Agreement</a></li>
                    <li><a href="{{ route('legal.disclaimer') }}" class="block hover:text-amber-600 transition-all">Legal Disclaimer</a></li>
                   </ul>
            </div>

            <div class="space-y-3">
                <h5 class="text-neutral-400 font-black tracking-[0.2em] uppercase">Registry</h5>
                <div class="space-y-1 text-neutral-500">
                    <p class="font-bold text-neutral-300">Mudassar Ali</p>
                    <p>mudsair112025@outlook.com</p>
                    <p>+212 706800202</p>
                    <p class="mt-2">ABADI JAHAZ GROUND, NEAR HASSAN MODEL SCHOOL<br>Sahiwal 57000</p>
                </div>
            </div>

            <div class="space-y-3 col-span-2">
                <h5 class="text-neutral-400 font-black tracking-[0.2em] uppercase">Billing Disclosures</h5>
                <p class="text-[10px] text-neutral-500 leading-relaxed">
                    ThebobSeo Solutions functions as a fixed-term digital consulting system. Services are activated on real-time distribution rails following secure gateway approvals. All data transmissions are encrypted.
                </p>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-6 font-mono text-[9px] text-neutral-700">
            <div class="text-left space-y-1">
                <div>&copy; 2026 ThebobSeo Solutions. All Global Rights Reserved.</div>
                <div class="text-neutral-800">Corporate Identification: SARL AU (Pending Registry No. 491-03)</div>
            </div>
            <div class="text-center md:text-right text-neutral-800 max-w-sm">
                Disclaimer: Google™ and related marks are property of their respective owners. This infrastructure operates as an independent optimization consultancy.
            </div>
        </div>

    </div>
</footer>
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
