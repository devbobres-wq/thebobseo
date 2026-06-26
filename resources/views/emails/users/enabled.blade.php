{{-- resources/views/emails/users/enabled.blade.php --}}
<x-mail::message>
# ✅ Account Enabled

Hi {{ $user->first_name ?? \Illuminate\Support\Str::before($user->name, ' ') ?? 'there' }},

Your account on **{{ $app_name }}** has been **enabled**. You can sign in and continue using the service.

<x-mail::button :url="$signin_url">
Sign in
</x-mail::button>

If you didn’t expect this change or need help, [contact support]({{ $support_url }}).

Thanks,
The {{ $app_name }} Team
</x-mail::message>
