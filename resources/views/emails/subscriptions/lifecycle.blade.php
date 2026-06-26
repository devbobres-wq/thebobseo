<x-mail::message>
@php
    use Carbon\Carbon;
    $date = $when_date ? Carbon::parse($when_date)->format('F j, Y') : null;
@endphp

@if($case === 'trial_ending_soon')
# ⏳ Trial Ending Soon

Hi {{ $user->first_name ?? 'there' }},

Your trial for **{{ ucfirst($plan) }} ({{ $interval }})** ends on **{{ $date }}**.

<x-mail::panel>
Keep your features by adding a payment method before {{ $date }}.
</x-mail::panel>

<x-mail::button :url="$update_payment_url">
Add/Update Payment Method
</x-mail::button>

Need help? [Contact Support]({{ $support_url }}).

@elseif($case === 'renewing_soon')
# 🔄 Renewal Coming Up

Hi {{ $user->first_name ?? 'there' }},

We’ll renew **{{ ucfirst($plan) }} ({{ $interval }})** on **{{ $date }}**@if($amount && $currency) for **{{ $amount }} {{ strtoupper($currency) }}**@endif.

<x-mail::panel>
If you need to cancel or update payment, do it before {{ $date }}.
</x-mail::panel>

<x-mail::button :url="$manage_url">
Manage Subscription
</x-mail::button>

@elseif($case === 'expiring_soon')
# 📅 Subscription Ending Soon

Hi {{ $user->first_name ?? 'there' }},

Your **{{ ucfirst($plan) }} ({{ $interval }})** subscription ends on **{{ $date }}**.

<x-mail::button :url="$reactivate_url">
Renew Now
</x-mail::button>

@elseif($case === 'expired')
# ❌ Subscription Ended

Hi {{ $user->first_name ?? 'there' }},

Your **{{ ucfirst($plan) }} ({{ $interval }})** subscription ended on **{{ $date }}**.

<x-mail::button :url="$reactivate_url">
Reactivate
</x-mail::button>

@endif

Thanks for being with us,
The {{ config('app.name') }} Team
</x-mail::message>
