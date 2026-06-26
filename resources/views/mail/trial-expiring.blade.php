{{-- resources/views/mail/trial-expiring.blade.php --}}
@component('mail::message')
    # Your trial is ending soon

    Hi {{ $user->name ?? 'there' }},

    Your **{{ $sub->plan }}** trial will end on **{{ optional($sub->trial_ends_at)->toDayDateTimeString() }}**.

    @component('mail::button', ['url' => config('app.frontend_url').'/subscription'])
        Upgrade now
    @endcomponent

    Thanks,<br>
    {{ config('app.name') }}
@endcomponent
