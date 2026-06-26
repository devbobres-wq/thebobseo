{{-- resources/views/emails/users/unsuspended.blade.php --}}
<x-mail::message>
# ✅ Account Restored

Hi {{ $user->first_name ?? \Illuminate\Support\Str::before($user->name, ' ') ?? 'there' }},

Your account on **{{ $app_name }}** has been **restored**. You can sign in and continue using the service.

<x-mail::button :url="$signin_url">
Sign in
</x-mail::button>

If you didn’t expect this change or need help, [contact support]({{ $support_url }}).

Thanks,
The {{ $app_name }} Team
</x-mail::message>
