<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Enterprise SEO Solutions</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-blue-600 selection:text-white min-h-screen relative">


<header class="sticky top-0 z-50 bg-[#0c0c0c]/90 backdrop-blur-xl border-b border-amber-950/40">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="#" class="text-xl font-extrabold tracking-tighter text-white uppercase flex items-center gap-2">
            <span class="w-3 h-3 bg-amber-500 rounded-sm"></span> TheBobSeo
        </a>
        <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-neutral-400 uppercase tracking-[0.15em]">
            <a href="/" class="hover:text-amber-500 transition-colors">Overview</a>
            <a href="/about" class="hover:text-amber-500 transition-colors">About</a>
            <a href="/services" class="hover:text-amber-500 transition-colors">Services</a>
            <a href="/solutions" class="hover:text-amber-500 transition-colors">Solutions</a>
            <a href="/contact" class="hover:text-amber-500 transition-colors">Contact</a>
        </nav>
        <a href="#lead-container" class="bg-amber-600 hover:bg-amber-500 text-black text-[10px] font-black uppercase tracking-widest px-6 py-3 rounded-lg transition-all shadow-lg shadow-amber-900/20">
            Activate
        </a>
    </div>
</header>

    <main><!-- HERO SECTION -->
<section class="py-32 bg-[#0a0a0a]">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-6xl font-black text-white mb-6 uppercase tracking-tighter">Strategic Infrastructure Frameworks</h1>
        <p class="text-lg text-neutral-500 leading-relaxed">
            Engineered technical environments designed to resolve high-concurrency challenges in digital advertising, affiliate networks, and mission-critical SaaS deployments.
        </p>
    </div>
</section>

<!-- SOLUTION PATH 1 -->
<section class="py-24 bg-[#0c0c0c] border-y border-neutral-800">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <div class="space-y-6">
            <span class="text-amber-600 font-black text-[9px] uppercase tracking-[0.3em]">Revenue Protection</span>
            <h2 class="text-3xl font-black text-white uppercase tracking-tighter">Media Buying & Affiliate Resilience</h2>
            <p class="text-sm text-neutral-500 leading-relaxed">
                Volatile traffic environments demand a hardened safety layer between ad inputs and landing destinations. Our architecture automatically segregates moderation bots, preserving domain reputation and maximizing ROI per visitor through high-precision traffic orchestration.
            </p>
            <ul class="space-y-4 text-[11px] text-neutral-400 font-mono uppercase tracking-[0.1em]">
                <li class="flex items-center gap-3">■ Automated traffic segmentation</li>
                <li class="flex items-center gap-3">■ Real-time bot detection logic</li>
                <li class="flex items-center gap-3">■ Multi-node infrastructure routing</li>
            </ul>
        </div>
        <div class="bg-[#0a0a0a] p-8 border border-neutral-800">
            <div class="font-mono text-[9px] text-amber-600 mb-4">// TRAFFIC_FLOW_CONTROLLER.JS</div>
            <pre class="text-neutral-300 text-[11px] overflow-x-auto font-mono">
<code>if (isBot(request.user_agent)) {
    return serve(safe_landing);
} else {
    return serve(offer_page);
}</code></pre>
        </div>
    </div>
</section>

<!-- SOLUTION PATH 2 -->
<section class="py-24 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <div class="lg:order-2 space-y-6">
            <span class="text-amber-600 font-black text-[9px] uppercase tracking-[0.3em]">Infrastructure Scale</span>
            <h2 class="text-3xl font-black text-white uppercase tracking-tighter">High-Concurrency SaaS Scaling</h2>
            <p class="text-sm text-neutral-500 leading-relaxed">
                Platform bottlenecks are identified and eliminated through full-stack optimization. From granular database indexing to edge-caching strategies, we harden your SaaS infrastructure to maintain peak responsiveness under extreme load, allowing your team to prioritize deployment.
            </p>
            <div class="flex gap-4">
                <div class="px-4 py-2 border border-neutral-800 text-[9px] font-black text-neutral-500 uppercase tracking-[0.2em]">LARAVEL / VITE</div>
                <div class="px-4 py-2 border border-neutral-800 text-[9px] font-black text-neutral-500 uppercase tracking-[0.2em]">NGINX / WAF</div>
            </div>
        </div>
        <div class="lg:order-1 p-8 bg-[#0c0c0c] border border-neutral-800">
            <div class="space-y-4">
                <h4 class="text-white text-[10px] font-black uppercase tracking-[0.2em]">Optimization Metrics</h4>
                <div class="h-2 bg-[#0a0a0a] border border-neutral-800 overflow-hidden">
                    <div class="w-[85%] h-full bg-amber-600"></div>
                </div>
                <div class="flex justify-between text-[9px] text-neutral-600 uppercase tracking-[0.1em]">
                    <span>Latency Reduction</span>
                    <span>85% DELTA</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INTEGRATION ECOSYSTEM -->
<section class="py-24 bg-[#0c0c0c] border-t border-neutral-800">
    <div class="max-w-7xl mx-auto px-6">
        <h3 class="text-2xl font-black text-white text-center mb-12 uppercase tracking-tighter">Seamless Ecosystem Integration</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-0 border-t border-l border-neutral-800">
            <div class="p-8 border-b border-r border-neutral-800 text-center hover:bg-[#0a0a0a] transition-all">
                <span class="text-[10px] font-black text-white uppercase tracking-[0.1em]">Cloudflare</span>
            </div>
            <div class="p-8 border-b border-r border-neutral-800 text-center hover:bg-[#0a0a0a] transition-all">
                <span class="text-[10px] font-black text-white uppercase tracking-[0.1em]">Heroku</span>
            </div>
            <div class="p-8 border-b border-r border-neutral-800 text-center hover:bg-[#0a0a0a] transition-all">
                <span class="text-[10px] font-black text-white uppercase tracking-[0.1em]">Meta Ads</span>
            </div>
            <div class="p-8 border-b border-r border-neutral-800 text-center hover:bg-[#0a0a0a] transition-all">
                <span class="text-[10px] font-black text-white uppercase tracking-[0.1em]">Google Ads</span>
            </div>
        </div>
    </div>
</section>

<!-- INDUSTRY FRAMEWORKS -->
<section class="py-24 bg-[#0a0a0a] border-t border-neutral-800">
    <div class="max-w-7xl mx-auto px-6">
        <h3 class="text-2xl font-black text-white mb-12 uppercase tracking-tighter">Industry-Specific Frameworks</h3>
        <div class="grid md:grid-cols-3 gap-0 border-t border-l border-neutral-800">
            <div class="p-8 border-b border-r border-neutral-800">
                <h4 class="text-white text-xs font-black mb-4 uppercase tracking-[0.1em]">Affiliate Networks</h4>
                <p class="text-[10px] text-neutral-500 leading-relaxed uppercase tracking-[0.05em]">Automated redirect management and compliance monitoring for multi-geo affiliate campaigns.</p>
            </div>
            <div class="p-8 border-b border-r border-neutral-800">
                <h4 class="text-white text-xs font-black mb-4 uppercase tracking-[0.1em]">E-Commerce SaaS</h4>
                <p class="text-[10px] text-neutral-500 leading-relaxed uppercase tracking-[0.05em]">High-concurrency cart architecture and secure checkout pipeline optimization.</p>
            </div>
            <div class="p-8 border-b border-r border-neutral-800">
                <h4 class="text-white text-xs font-black mb-4 uppercase tracking-[0.1em]">Media Agencies</h4>
                <p class="text-[10px] text-neutral-500 leading-relaxed uppercase tracking-[0.05em]">IaaS solutions for agencies managing large-scale ad spend across Meta and Google ecosystems.</p>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="py-24 bg-[#0c0c0c] border-t border-neutral-800">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h3 class="text-2xl font-black text-white mb-8 uppercase tracking-tighter">Initiate Infrastructure Audit</h3>
        <a href="/contact" class="inline-block bg-amber-600 text-black font-black uppercase tracking-[0.2em] text-[10px] px-10 py-4 hover:bg-amber-500 transition-all">
            Consult Engineering Team
        </a>
    </div>
</section>
    </main>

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
