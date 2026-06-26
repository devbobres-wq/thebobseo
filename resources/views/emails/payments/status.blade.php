<x-mail::message>
@php
    $status = strtolower($status ?? '');
@endphp

@if($status === 'paid')
# 🎉 Payment Successful

Hi {{ $user->first_name ?? 'there' }},

We’ve received your payment of **{{ $amount }} {{ strtoupper($currency) }}** for your **{{ ucfirst($plan) }} ({{ $interval }})** subscription.

<x-mail::panel>
**Next renewal:** {{ \Carbon\Carbon::parse($renewal_date)->format('F j, Y') }}
</x-mail::panel>

<x-mail::button :url="$receipt_url">
View Receipt
</x-mail::button>

<x-mail::button :url="$billing_portal_url" color="secondary">
Manage Billing
</x-mail::button>

---

@elseif($status === 'failed')
# ⚠️ Payment Failed

Hi {{ $user->first_name ?? 'there' }},

We couldn’t process your payment of **{{ $amount }} {{ strtoupper($currency) }}** for your **{{ ucfirst($plan) }} ({{ $interval }})** subscription.

<x-mail::panel>
Please update your payment method to avoid service interruption.
</x-mail::panel>

<x-mail::button :url="$update_payment_url">
Update Payment Method
</x-mail::button>

Need help? [Contact Support]({{ $support_url }}).

---

@elseif($status === 'refunded')
# 💸 Refund Issued

Hi {{ $user->first_name ?? 'there' }},

We’ve issued a refund of **{{ $amount }} {{ strtoupper($currency) }}** for your **{{ ucfirst($plan) }} ({{ $interval }})** subscription.

<x-mail::panel>
Refund Date: {{ \Carbon\Carbon::parse($refund_date ?? now())->format('F j, Y') }}
</x-mail::panel>

<x-mail::button :url="$receipt_url">
View Receipt
</x-mail::button>

Refunds usually take **5–10 business days** to appear on your statement.

---

@endif

Thanks for being with us,
The {{ config('app.name') }} Team
</x-mail::message>
