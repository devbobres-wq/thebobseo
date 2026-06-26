{{-- resources/views/emails/users/suspended.blade.php --}}
<x-mail::message>
# ⚠️ Account Suspended

Hi {{ $user->first_name ?? \Illuminate\Support\Str::before($user->name, ' ') ?? 'there' }},

Your account on **{{ $app_name }}** has been **suspended**.

<x-mail::panel>
**Until:** {{ \Carbon\Carbon::parse($until)->format('F j, Y \\a\\t g:i A') }}
</x-mail::panel>

If you believe this is a mistake or need assistance, please contact our support team.

<x-mail::button :url="$support_url">
Contact Support
</x-mail::button>

Thanks,
The {{ $app_name }} Team
</x-mail::message>
