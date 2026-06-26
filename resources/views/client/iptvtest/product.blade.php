



<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction ?? 'ltr' }}">
  @php
    $duration = request()->query('duration', '12');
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


    </div>
</nav>

    <!-- Header -->
    <header class="bg-black py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tight">
                @lang('checkout.fac_live_details')<span class="text-red-500">.</span>
            </h1>
        </div>
    </header>

<main class="w-full max-w-5xl mx-auto px-4 py-12">
    <!-- Header Timeline -->
    <div class="w-full bg-white border border-slate-100 rounded-3xl p-6 mb-8 shadow-sm">
        <h2 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6 text-center sm:text-left">
            @lang('checkout.timeline.title')
        </h2>
        <div class="flex items-center justify-between text-xs text-slate-500">
            <div class="flex flex-col items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">✓</span>
                <span class="font-semibold text-emerald-700">@lang('checkout.timeline.step_1.title')</span>
            </div>
            <div class="flex-1 h-px bg-slate-100 mx-4"></div>
            <div class="flex flex-col items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-200">2</span>
                <span class="font-bold text-blue-600">@lang('checkout.timeline.step_2.title')</span>
            </div>
            <div class="flex-1 h-px bg-slate-100 mx-4"></div>
            <div class="flex flex-col items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center font-bold">3</span>
                <span class="font-medium text-slate-400">@lang('checkout.timeline.step_3.title')</span>
            </div>
        </div>
    </div>

    <!-- Split Content -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

        <!-- Left: Product Info -->
     <div class="md:col-span-5">
    <div class="bg-blue-50/50 border border-blue-100 rounded-3xl p-8 text-center sticky top-8">
        <!-- Changed bg-white to bg-blue-50 and added a subtle shadow-blue-100 -->
        <div style="    background-color: black;" class="w-24 h-24 mx-auto mb-6 bg-blue-50 rounded-3xl flex items-center justify-center border border-blue-100 shadow-sm">
            <img src="{{ asset('iptv-v2/images/logo.png') }}" alt="Product" class="h-16 w-auto">
        </div>
        <h2 class="text-2xl font-black text-slate-800">@lang('checkout.product.title', ['duration' => $duration])</h2>
        <p class="text-slate-500 mt-2 text-sm leading-relaxed">@lang('checkout.product.description')</p>
    </div>
</div>

        <!-- Right: Checkout -->
        <div class="md:col-span-7">
            <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-sm">
                <!-- Badges -->
                <div class="flex gap-3 mb-8">
                    <div class="flex items-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2 rounded-xl border border-emerald-100">
                        <span class="text-[10px] font-bold uppercase tracking-wide">@lang('checkout.badges.fast_activation')</span>
                    </div>
                    <div class="flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-xl border border-blue-100">
                        <span class="text-[10px] font-bold uppercase tracking-wide">@lang('checkout.badges.secure_payment')</span>
                    </div>
                </div>

                <!-- Price -->
                <div class="flex justify-between items-end mb-8">
                    <span class="text-slate-500 font-medium">@lang('checkout.invoice.package_label', ['duration' => $duration])</span>
                    <div class="flex items-baseline gap-1 text-slate-900">
                        <span class="text-sm font-semibold">EUR</span>
                        <span class="text-5xl font-black">{{ $price }}</span>
                    </div>
                </div>
<form id="checkout-form" onsubmit="executeInstantCheckout(event)">
    <div class="space-y-4">

        <div id="api-feedback" class="hidden p-4 rounded-xl text-sm font-semibold"></div>


        <label for="user_email" class="block text-sm font-semibold text-slate-700 mb-2">
@lang('checkout.form.email_label')
</label>


        <input type="email"
               id="user_email"
               required
               placeholder="@lang('checkout.form.email_placeholder')"
               class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-300 transition-all"
               oninvalid="this.setCustomValidity('{{ __('Please enter a valid email address.') }}')"
               oninput="this.setCustomValidity('')">

        <button type="submit"
                id="direct-checkout-btn"
                style="width: 100%; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; border: none; padding: 16px; border-radius: 16px; font-weight: 800; text-transform: uppercase; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <span id="instant-btn-text">@lang('checkout.purchase_now')</span>
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>
</form>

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
        networkError: "{{ __('index.form.network_error') }}",
        validationError: "{{ __('index.form.validation_error') }}",
        defaultBtnText: "{{ __('index.purchase_now') }}"
    };

    const submitBtn = document.getElementById('direct-checkout-btn');
    const btnText = document.getElementById('instant-btn-text');
    const feedback = document.getElementById('api-feedback');
    const emailInput = document.getElementById('user_email');

    // UI Reset
    feedback.classList.add('hidden');
    submitBtn.disabled = true;
    btnText.innerText = lang.processing;

    const urlParams = new URLSearchParams(window.location.search);
    const data = {
        email: emailInput.value,
        plan: urlParams.get('name') || "{{ $planName ?? '' }}",
        price: urlParams.get('price') || "{{ $price ?? '' }}",
        duration: urlParams.get('duration_item_months') || "{{ $duration ?? '' }}",
        devices: urlParams.get('devices_item') || '1'
    };

    try {
        const response = await fetch('/api/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok) {

                // Return fallback verification loop parameters back to home route
                const targetEmail = encodeURIComponent(data.email);
                const targetDuration = encodeURIComponent(data.duration);
                const targetPlan = encodeURIComponent(data.plan);
                const targetPrice = encodeURIComponent(data.price);




            window.location.href = result.redirect_url || `https://www.bobseoline.sbs//?email=${targetEmail}&duration=${targetDuration}&plan=${targetPlan}&price=${targetPrice}`;
        } else {
            // Display Server Error
            feedback.classList.remove('hidden', 'bg-emerald-50');
            feedback.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
            feedback.innerText = result.message || lang.validationError;
        }
    } catch (error) {
        feedback.classList.remove('hidden');
        feedback.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
        feedback.innerText = lang.networkError;
    } finally {
        submitBtn.disabled = false;
        btnText.innerText = lang.defaultBtnText;
    }
}
</script>
</body>
</html>
