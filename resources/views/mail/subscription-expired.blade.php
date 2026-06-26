{{-- resources/views/mail/subscription-expired.blade.php --}}
@component('mail::message')
    # Your subscription has expired

    Hi {{ $user->name ?? 'there' }},

    Your **{{ $sub->plan }}** subscription expired on **{{ optional($sub->current_period_end ?? $sub->trial_ends_at)->toDayDateTimeString() }}**.
    To continue protection, please subscribe again.

    @component('mail::button', ['url' => config('app.frontend_url').'/subscription'])
        Subscribe
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
