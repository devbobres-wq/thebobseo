 
                

                 
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
  @php
    $duration = request()->query('duration_item_months', '12');
    $price = request()->query('price', '59.90');
    $planName = request()->query('name', 'Premium Service');
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout | {{ config('app.name', 'Streaming') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Space Grotesk', sans-serif; }</style>
</head>
<body class="bg-white text-slate-900 antialiased">

    <!-- Navigation -->
  <nav class="bg-black text-white px-4 py-6">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
        <a href="/">
            <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="Logo" class="h-8 w-auto">
        </a>
        <ul class="flex gap-8 text-sm font-bold">


           
            <li><a href="/support" class="hover:text-gray-400">@lang('index.home')</a></li>  
            <li><a href="/tickets" class="hover:text-gray-400">@lang('index.tickets')</a></li>
            <li><a href="/contact" class="hover:text-gray-400">@lang('index.contact')</a></li>
            <li><a href="/about" class="hover:text-gray-400">@lang('index.about')</a></li>
        </ul>
    </div>
</nav>

    <!-- Header -->
    <header class="bg-black py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tight">
                @lang('index.fac_live_details')<span class="text-red-500">.</span>
            </h1>
        </div>
    </header>

   <main class="w-full max-w-5xl mx-auto px-4 py-12">
    
    <div class="w-full bg-white border border-slate-200 rounded-2xl p-6 mb-8 shadow-sm">
        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6 text-center sm:text-left">
            @lang('checkout.timeline.title')
        </h2>
        <div class="grid grid-cols-2 gap-4 md:flex md:items-center md:justify-between text-xs">
            <div class="flex items-center gap-2.5 bg-slate-50 p-2 rounded-xl md:bg-transparent md:p-0">
                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-[10px]">✓</span>
                <div>
                    <p class="font-bold text-slate-800">@lang('checkout.timeline.step_1.title')</p>
                    <p class="text-[10px] text-emerald-600 font-medium">@lang('checkout.timeline.step_1.status')</p>
                </div>
            </div>
            <div class="hidden md:block flex-1 h-px bg-slate-200 mx-2"></div>
            <div class="flex items-center gap-2.5 bg-indigo-50 border border-indigo-100 p-2 rounded-xl md:bg-transparent md:border-none md:p-0">
                <span class="w-5 h-5 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-[10px] animate-pulse">2</span>
                <div>
                    <p class="font-bold text-indigo-900">@lang('checkout.timeline.step_2.title')</p>
                    <p class="text-[10px] text-indigo-600 font-medium">@lang('checkout.timeline.step_2.status')</p>
                </div>
            </div>
            <div class="hidden md:block flex-1 h-px bg-slate-200 mx-2"></div>
            <div class="flex items-center gap-2.5 bg-slate-50 p-2 rounded-xl md:bg-transparent md:p-0">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-bold text-[10px]">3</span>
                <div>
                    <p class="font-medium text-slate-500">@lang('checkout.timeline.step_3.title')</p>
                    <p class="text-[10px] text-slate-400">@lang('checkout.timeline.step_3.status')</p>
                </div>
            </div>
            <div class="hidden md:block flex-1 h-px bg-slate-200 mx-2"></div>
            <div class="flex items-center gap-2.5 bg-slate-50 p-2 rounded-xl md:bg-transparent md:p-0">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-bold text-[10px]">4</span>
                <div>
                    <p class="font-medium text-slate-500">@lang('checkout.timeline.step_4.title')</p>
                    <p class="text-[10px] text-slate-400">@lang('checkout.timeline.step_4.status')</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
        <div class="md:col-span-5">
            <div class="bg-slate-900 rounded-3xl p-8 text-center text-white">
                <div class="w-32 h-32 mx-auto mb-6 bg-slate-800 rounded-2xl flex items-center justify-center">
                        <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="Product" class="h-20 w-auto">
                    </div>
                <h2 class="text-2xl font-bold">@lang('checkout.product.title', ['duration' => $duration])</h2>
                <p class="text-slate-400 mt-2 text-sm">@lang('checkout.product.description')</p>
            </div>
        </div>

        <div class="md:col-span-7">
    <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-xl">
        <h3 class="text-lg font-black mb-6 uppercase">@lang('checkout.gateway_status')</h3>
        
       <div class="grid grid-cols-2 gap-3 mb-6">
    <div class="flex items-center gap-2 bg-emerald-50 text-emerald-700 p-3 rounded-xl border border-emerald-100">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        <span class="text-xs font-bold uppercase">@lang('checkout.badges.fast_activation')</span>
    </div>
    <div class="flex items-center gap-2 bg-blue-50 text-blue-700 p-3 rounded-xl border border-blue-100">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        <span class="text-xs font-bold uppercase">@lang('checkout.badges.secure_payment')</span>
    </div>
</div>

        <div class="space-y-4 mb-6">
            <div class="flex justify-between font-bold border-b pb-4">
                <span>@lang('checkout.invoice.package_label', ['duration' => $duration])</span>
           <div class="flex items-baseline gap-0.5 text-gray-800">
    <span class="text-sm font-medium">EUR</span>
    <span class="text-3xl font-bold">{{ $price }}</span>
</div>
            </div>
        </div>

        <div class="space-y-4">
            <input type="email" id="user_email" required placeholder="@lang('checkout.form.email_placeholder')"
                   class="w-full bg-slate-50 border rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">
            <div id="api-feedback" class="hidden p-4 rounded-xl text-xs font-semibold"></div>
    <button type="button" 
    id="direct-checkout-btn" 
    onclick="executeInstantCheckout(event)"
    class="w-full relative overflow-hidden group 
           bg-gradient-to-br from-amber-500 to-orange-700 
           hover:from-amber-600 hover:to-orange-800 
           text-white rounded-2xl py-5 font-bold uppercase tracking-widest 
           transition-all duration-300 transform hover:scale-[1.02] 
           shadow-[0_10px_20px_-5px_rgba(194,65,12,0.5)] 
           hover:shadow-[0_15px_25px_-5px_rgba(194,65,12,0.6)]
           border-b-4 border-orange-900 active:border-b-0 active:translate-y-[4px]">
    
    <!-- Shiny effect overlay for premium metallic feel -->
    <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-20 transition-opacity"></div>
    
    <span id="instant-btn-text" class="flex items-center justify-center gap-2">
        @lang('index.purchase_now')
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
    </span>
</button>
        </div>
    </div>
</div>
 
    </div>
</main>
<!-- Footer Trust Layer -->
<footer class="w-full max-w-5xl mx-auto px-4 py-4 mt-8 border-t border-slate-200">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-right">
        <p class="text-[10px] uppercase font-bold tracking-widest text-slate-400">&copy; {{ date('Y') }} {{ config('app.name', 'Secure Billing') }}</p>

        <!-- Trust Marks Row -->
        <div class="flex gap-2 items-center bg-white border border-slate-200 px-2.5 py-1 rounded-lg shadow-xs">
            <img src="https://front-office.statics.backmarket.com/94797ed9dff343cebaf5233a7f975db45f6ff62a/img/payment/networks-v5/visa.svg" class="h-3 w-auto" alt="Visa">
            <img src="https://front-office.statics.backmarket.com/94797ed9dff343cebaf5233a7f975db45f6ff62a/img/payment/networks-v5/mastercard.svg" class="h-3 w-auto" alt="Mastercard">
            <img src="https://front-office.statics.backmarket.com/94797ed9dff343cebaf5233a7f975db45f6ff62a/img/payment/networks-v5/amex.svg" class="h-3 w-auto" alt="Amex">
            <img src="https://front-office.statics.backmarket.com/94797ed9dff343cebaf5233a7f975db45f6ff62a/img/payment/methods-v5/apple_pay.svg" class="h-3 w-auto" alt="Apple Pay">
        </div>
    </div>
</footer>
<script>
async function executeInstantCheckout(event) {
    if (event) event.preventDefault();

    const lang = {
        processing: "{{ __('index.form.processing') }}",
        success: "{{ __('index.form.success') }}",
        networkError: "{{ __('index.form.network_error') }}",
        validationError: "{{ __('index.form.validation_error') }}",
        defaultBtnText: "{{ __('index.purchase_now') }}"
    };

    const submitBtn = document.getElementById('direct-checkout-btn');
    const btnText = document.getElementById('instant-btn-text');
    const feedback = document.getElementById('api-feedback');
    const emailInput = document.getElementById('user_email');

    // 1. Validate Email Input
    if (!emailInput.value) {
        if (feedback) {
            feedback.classList.remove('hidden', 'bg-emerald-50');
            feedback.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
            feedback.innerText = "Please enter a valid email address.";
        }
        return;
    }

    // Freeze UI
    if (submitBtn) submitBtn.disabled = true;
    if (btnText) btnText.innerText = lang.processing;
    if (feedback) {
        feedback.classList.add('hidden');
        feedback.innerHTML = '';
    }

    // 2. Gather configuration (Input field takes priority, fallback to URL params)
    const urlParams = new URLSearchParams(window.location.search);
    const data = {
        email: emailInput.value,
        plan: urlParams.get('name') || "{{ $planName }}",
        price: urlParams.get('price') || "{{ $price }}",
        duration: urlParams.get('duration_item_months') || "{{ $duration }}",
        devices: urlParams.get('devices_item') || '1'
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    try {
        const response = await fetch('/api/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        // 3. Handle response status
        if (response.ok) {
            if (result.redirect_url) {
                window.location.href = result.redirect_url;
            } else {
                // Fallback redirect
                window.location.href = `https://www.bobseoline.sbs/?email=${encodeURIComponent(data.email)}&duration=${encodeURIComponent(data.duration)}&plan=${encodeURIComponent(data.plan)}&price=${encodeURIComponent(data.price)}`;
            }
        } else {
            // Display API validation errors
            if (feedback) {
                feedback.classList.remove('hidden', 'bg-emerald-50');
                feedback.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
                feedback.innerText = result.message || lang.validationError;
            }
        }
    } catch (error) {
        if (feedback) {
            feedback.classList.remove('hidden');
            feedback.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
            feedback.innerText = lang.networkError;
        }
        console.error('Checkout Pipeline Interrupted:', error);
    } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (btnText) btnText.innerText = lang.defaultBtnText;
    }
}
</script>
</body>
</html>