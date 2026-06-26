{{-- resources/views/emails/users/disabled.blade.php --}}
<x-mail::message>
# 🔒 Account Disabled

Hi {{ $user->first_name ?? \Illuminate\Support\Str::before($user->name, ' ') ?? 'there' }},

Your account on **{{ $app_name }}** has been **disabled**, so you won’t be able to sign in or use the service.

If you believe this is a mistake or need assistance, please contact our support team.

<x-mail::button :url="$support_url">
Contact Support
</x-mail::button>

Thanks,
The {{ $app_name }} Team
</x-mail::message>
