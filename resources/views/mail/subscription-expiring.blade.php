{{-- resources/views/mail/subscription-expiring.blade.php --}}
@component('mail::message')
    # Your subscription is ending soon

    Hi {{ $user->name ?? 'there' }},

    Your **{{ $sub->plan }}** access ends on **{{ optional($sub->current_period_end)->toDayDateTimeString() }}**.

    @component('mail::button', ['url' => config('app.frontend_url').'/subscription'])
        Manage subscription
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
