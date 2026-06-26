<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | Enterprise SEO Solutions</title>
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

    <main>

      <!-- HERO SECTION -->
<section class="py-32 bg-[#0a0a0a]">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <span class="text-amber-600 font-black text-[9px] uppercase tracking-[0.3em]">Core Technical Infrastructure</span>
        <h1 class="text-4xl md:text-6xl font-black text-white mt-6 mb-8 uppercase tracking-tighter">Systems Architecture for High-Velocity Traffic</h1>
        <p class="text-neutral-500 text-lg leading-relaxed max-w-2xl mx-auto">
            We engineer the computational backbone required to stabilize high-concurrency affiliate networks and SaaS environments against algorithmic variance.
        </p>
    </div>
</section>

<!-- TECHNICAL ADVANTAGE -->
<section class="py-24 border-t border-neutral-800 bg-[#0c0c0c]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-black text-white mb-4 uppercase tracking-tighter">Technical Advantage</h2>
            <p class="text-neutral-500 text-sm">Infrastructure precision optimized for high-concurrency and mission-critical reliability.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-0 border-t border-l border-neutral-800">
            <!-- Feature 1 -->
            <div class="p-8 border-b border-r border-neutral-800">
                <div class="text-amber-600 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h4 class="text-white font-black mb-3 uppercase tracking-tighter">Ultra-Low Latency</h4>
                <p class="text-[11px] text-neutral-500 leading-relaxed">Optimized packet routing ensures instantaneous load times, maximizing conversion throughput for paid traffic.</p>
            </div>

            <!-- Feature 2 -->
            <div class="p-8 border-b border-r border-neutral-800">
                <div class="text-amber-600 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h4 class="text-white font-black mb-3 uppercase tracking-tighter">Automated Compliance</h4>
                <p class="text-[11px] text-neutral-500 leading-relaxed">Real-time filtering logic segregates moderation crawlers before interaction with core production assets.</p>
            </div>

            <!-- Feature 3 -->
            <div class="p-8 border-b border-r border-neutral-800">
                <div class="text-amber-600 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                </div>
                <h4 class="text-white font-black mb-3 uppercase tracking-tighter">Enterprise Security</h4>
                <p class="text-[11px] text-neutral-500 leading-relaxed">Multi-layered WAF orchestration to neutralize unauthorized scraping and DDoS vectors.</p>
            </div>

            <!-- Feature 4 -->
            <div class="p-8 border-b border-r border-neutral-800">
                <div class="text-amber-600 mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                </div>
                <h4 class="text-white font-black mb-3 uppercase tracking-tighter">Availability Scaling</h4>
                <p class="text-[11px] text-neutral-500 leading-relaxed">Distributed data architecture ensuring persistent accessibility during extreme traffic spikes.</p>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES GRID -->
<section class="py-24 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-0 border-t border-l border-neutral-800">
        <!-- Service Items -->
        <div class="p-12 border-b border-r border-neutral-800 hover:bg-[#0c0c0c] transition-all">
            <h3 class="text-lg font-black text-white mb-4 uppercase tracking-tighter">Traffic Filtering Infrastructure</h3>
            <p class="text-sm text-neutral-500 leading-relaxed">Advanced automated filtering protocols for high-fidelity routing, ensuring policy-compliant experiences for external entities while serving optimized content to your target audience.</p>
        </div>
        <div class="p-12 border-b border-r border-neutral-800 hover:bg-[#0c0c0c] transition-all">
            <h3 class="text-lg font-black text-white mb-4 uppercase tracking-tighter">Infrastructure Hardening</h3>
            <p class="text-sm text-neutral-500 leading-relaxed">Protect domain integrity via custom Nginx/Cloudflare WAF configurations and server-side logic engineered to mitigate scraping attempts.</p>
        </div>
        <div class="p-12 border-b border-r border-neutral-800 hover:bg-[#0c0c0c] transition-all">
            <h3 class="text-lg font-black text-white mb-4 uppercase tracking-tighter">SaaS Deployment Optimization</h3>
            <p class="text-sm text-neutral-500 leading-relaxed">End-to-end management of Laravel/Vite stacks on high-performance VPS/Heroku environments for low-latency global distribution.</p>
        </div>
        <div class="p-12 border-b border-r border-neutral-800 hover:bg-[#0c0c0c] transition-all">
            <h3 class="text-lg font-black text-white mb-4 uppercase tracking-tighter">Compliance Auditing</h3>
            <p class="text-sm text-neutral-500 leading-relaxed">Rigorous diagnostic review of redirect chains, headers, and content delivery to ensure alignment with ad-network policies.</p>
        </div>
    </div>
</section>

<!-- FOOTER CTA -->
<section class="py-24 bg-[#0c0c0c] border-t border-neutral-800">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-black text-white mb-6 uppercase tracking-tighter">Engineering Request</h2>
        <p class="text-neutral-500 mb-10 text-sm">We provide bespoke architectural solutions for high-volume environments. Contact our team to initiate a technical scoping session.</p>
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
