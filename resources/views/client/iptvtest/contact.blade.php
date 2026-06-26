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
            <a href="/about" class="hover:text-amber-500 transition-colors">Philosophy</a>
            <a href="/services" class="hover:text-amber-500 transition-colors">Solutions</a>
            <a href="/contact" class="hover:text-amber-500 transition-colors">Contact</a>
        </nav>
        <a href="#lead-container" class="bg-amber-600 hover:bg-amber-500 text-black text-[10px] font-black uppercase tracking-widest px-6 py-3 rounded-lg transition-all shadow-lg shadow-amber-900/20">
            Activate
        </a>
    </div>
</header>

    <main>
<section class="py-24 bg-[#0a0a0a]">
    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-16 items-start">

            <!-- Left Side: Contact Details & Info -->
            <div class="space-y-12">
                <div>
                    <h1 class="text-4xl font-black text-white mb-6 uppercase tracking-tighter">NexusCompute Ltd.</h1>
                    <p class="text-sm text-neutral-500 leading-relaxed">
                        Our engineering division manages high-concurrency systems globally. Use the secure portal to request a technical review, or connect with our regional nodes for enterprise-grade infrastructure requirements.
                    </p>
                </div>

                <!-- Contact Details Grid -->
                <div class="grid sm:grid-cols-2 gap-8">
                    <div class="space-y-2 border-l border-amber-600 pl-4">
                        <h4 class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Global HQ</h4>
                        <p class="text-white text-sm">Berlin, Germany</p>
                        <p class="text-neutral-600 text-[10px] font-mono">NODE: +49 30 921 0488</p>
                    </div>
                    <div class="space-y-2 border-l border-amber-600 pl-4">
                        <h4 class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Direct Support</h4>
                        <p class="text-white text-sm">ops@nexuscompute.io</p>
                        <p class="text-neutral-600 text-[10px] font-mono">OPERATIONAL: 08:00 - 20:00 CET</p>
                    </div>
                    <div class="space-y-2 border-l border-amber-600 pl-4">
                        <h4 class="text-[9px] font-black uppercase tracking-[0.2em] text-amber-600">Registry ID</h4>
                        <p class="text-white text-sm">DE-HRB-99821-X</p>
                        <p class="text-neutral-600 text-[10px] font-mono">JURISDICTION: EU-CENTRAL</p>
                    </div>
                </div>

                <!-- Live Status Indicator -->
                <div class="bg-[#0c0c0c] p-6 border border-neutral-800 flex items-center gap-4">
                    <div class="relative w-3 h-3">
                        <span class="absolute inset-0 bg-amber-600 animate-ping"></span>
                        <span class="relative block w-3 h-3 bg-amber-600"></span>
                    </div>
                    <div>
                        <h5 class="text-white text-xs font-black uppercase tracking-widest">Network Status</h5>
                        <p class="text-[9px] text-amber-600 uppercase tracking-[0.1em]">All Systems Operational</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: The Form -->
            <form onsubmit="event.preventDefault(); alert('Packet transmitted to orchestration layer.');"
                  class="bg-[#0c0c0c] border border-neutral-800 p-8 space-y-6">

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">Corporate Email</label>
                    <input type="email" required placeholder="name@enterprise.com"
                           class="w-full bg-[#0a0a0a] border border-neutral-800 px-4 py-3 text-white text-sm focus:border-amber-600 focus:outline-none transition-all">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">Service Inquiry</label>
                    <select class="w-full bg-[#0a0a0a] border border-neutral-800 px-4 py-3 text-white text-sm focus:border-amber-600 focus:outline-none transition-all appearance-none">
                        <option>General Inquiry</option>
                        <option>Technical Infrastructure</option>
                        <option>Enterprise Integration</option>
                        <option>Custom Development</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">Project Brief</label>
                    <textarea required rows="4" placeholder="Outline your technical requirements..."
                              class="w-full bg-[#0a0a0a] border border-neutral-800 px-4 py-3 text-white text-sm focus:border-amber-600 focus:outline-none transition-all"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-amber-600 hover:bg-amber-500 text-black font-black uppercase tracking-[0.2em] text-[10px] py-4 transition-all">
                    Initialize Transmission
                </button>
            </form>
        </div>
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
