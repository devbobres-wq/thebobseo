<x-mail::message>
@php $status = strtolower($status ?? ''); @endphp

@if($status === 'active')
# 🎉 Subscription Activated

Hi {{ $user->first_name ?? 'there' }},

Your **{{ ucfirst($plan) }} ({{ $interval }})** subscription is now **active**.
Enjoy full access to all features!

<x-mail::panel>
Next renewal: {{ \Carbon\Carbon::parse($renewal_date)->format('F j, Y') }}
</x-mail::panel>

<x-mail::button :url="$manage_url">
Manage Subscription
</x-mail::button>

---

@elseif($status === 'suspended')
# ⚠️ Subscription Suspended

Hi {{ $user->first_name ?? 'there' }},

Your subscription is currently **suspended**, and access may be limited.
This may be due to a payment issue or account hold.

<x-mail::panel>
To restore access, please update your billing or contact support.
</x-mail::panel>

<x-mail::button :url="$manage_url">
Resolve Now
</x-mail::button>

Need help? [Contact Support]({{ $support_url }}).

---

@elseif($status === 'canceled')
# ❌ Subscription Canceled

Hi {{ $user->first_name ?? 'there' }},

Your **{{ ucfirst($plan) }} ({{ $interval }})** subscription has been **canceled**.
You will have access until **{{ \Carbon\Carbon::parse($ends_at)->format('F j, Y') }}**.

<x-mail::button :url="$reactivate_url">
Reactivate Subscription
</x-mail::button>

---

@endif

Thanks for being with us,
The {{ config('app.name') }} Team
</x-mail::message>
