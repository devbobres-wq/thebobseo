<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security | TheBobSeo | Technical Infrastructure Assistance</title>
    <meta name="description" content="Technical support desk for TheBobSeo.xyz. Access priority engineering assistance for infrastructure hardening, traffic filtering, and SaaS performance issues.">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased">

<!-- HEADER -->
<header class="sticky top-0 z-50 bg-[#0c0c0c]/90 backdrop-blur-xl border-b border-amber-950/40">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="/" class="text-xl font-extrabold tracking-tighter text-white uppercase flex items-center gap-2">
            <span class="w-3 h-3 bg-amber-500 rounded-sm"></span> TheBobSeo
        </a>
    </div>
</header>

<main class="py-32">
    <div class="max-w-5xl mx-auto px-8">
        <h1 class="text-5xl font-black text-white mb-12 uppercase tracking-tighter border-l-8 border-amber-600 pl-8">Security & Hardening</h1>

        <div class="space-y-16 text-neutral-400 text-lg leading-relaxed">
            <!-- Preamble -->
            <div class="space-y-6">
                <p>In an era of automated scraping and algorithmic volatility, <strong>TheBobSeo.xyz</strong> provides enterprise-grade infrastructure hardening. We don't just optimize for search; we architect for <strong>resilience and defensive posture</strong>.</p>
            </div>

            <!-- Security Pillars -->
            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-10 bg-[#0c0c0c] border border-neutral-800">
                    <h5 class="text-white font-black uppercase text-xs tracking-[0.2em] text-amber-600 mb-6">WAF & Traffic Filtering</h5>
                    <p>We deploy custom <strong>Cloudflare WAF (Web Application Firewall)</strong> rules to neutralize malicious bot-networks, negative SEO scrapers, and DDoS vectors before they reach your origin server.</p>
                </div>

                <div class="p-10 bg-[#0c0c0c] border border-neutral-800">
                    <h5 class="text-white font-black uppercase text-xs tracking-[0.2em] text-amber-600 mb-6">Environment Hardening</h5>
                    <p>Every deployment undergoes <strong>server-side security audits</strong>, including Nginx configuration tightening, non-essential port closure, and automated log monitoring to ensure zero-day stability.</p>
                </div>
            </div>

            <!-- Incident Protocol -->
            <div class="bg-amber-950/10 border-l-4 border-amber-600 p-10">
                <h5 class="text-amber-600 font-black uppercase text-sm tracking-widest mb-6">Incident Response Architecture</h5>
                <p class="mb-8 text-sm text-neutral-300">Our security stack is designed for proactive threat neutralization rather than reactive troubleshooting:</p>
                <div class="grid md:grid-cols-3 gap-6 text-xs text-neutral-400">
                    <div class="bg-[#0c0c0c] p-6 border border-neutral-800">
                        <strong>[01] Threat Intel:</strong> Real-time integration with global traffic-analysis feeds to identify known malicious IP clusters.
                    </div>
                    <div class="bg-[#0c0c0c] p-6 border border-neutral-800">
                        <strong>[02] Secure Routing:</strong> Proxy and cloaking layers that decouple your administrative origin from public traffic.
                    </div>
                    <div class="bg-[#0c0c0c] p-6 border border-neutral-800">
                        <strong>[03] Data Integrity:</strong> Automated checksum verification for your configuration files to detect unauthorized changes.
                    </div>
                </div>
            </div>

            <!-- Closing -->
            <div class="border-t border-neutral-900 pt-8">
                <h5 class="text-white font-black uppercase text-xs tracking-[0.2em] mb-4">A Shared Responsibility</h5>
                <p class="text-sm">We provide the armor, but the shield must be maintained. Clients are required to maintain strict access control over their own authentication credentials and API keys. Security is a continuous process of <strong>governance and vigilance</strong>.</p>
            </div>
        </div>
    </div>
</main>
<!-- FOOTER -->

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
</body>
</html>
