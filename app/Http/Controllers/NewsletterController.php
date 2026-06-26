<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsletterSubscription;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        // Validate email
        $data = $request->validate([
            'email' => ['required', 'email:rfc,dns', 'max:255'],
        ]);

        $email = mb_strtolower($data['email']);

        // Idempotent subscribe: create if not exists, else reuse
        $sub = NewsletterSubscription::firstOrCreate(
            ['email' => $email],
            [
                'source' => 'footer',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => $sub->wasRecentlyCreated
                ? __('footer.contact.newsletter_success', ['email' => $email])
                : __('footer.contact.newsletter_already', ['email' => $email]),
        ]);
    }
}
