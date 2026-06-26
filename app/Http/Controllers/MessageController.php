<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;

class MessageController extends Controller
{


public function store(StoreMessageRequest $request)
{
    $data = $request->validated();
    $data['ip'] = $request->ip();
    $data['user_agent'] = $request->userAgent();

    Message::create($data);

    // (Optional) Notify or email
    // Mail::to(config('mail.from.address'))->send(new NewContactMessage($data));

    return back()->with('success', 'Thanks! Your message has been sent.');
}


 public function store3(Request $request)
    {
        $data = $request->validate([
            'email'           => 'required|email|max:255',
            'company_website' => 'nullable|string|max:255', // honeypot
        ]);

        // Honeypot spam filter
        if (!empty($data['company_website'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Spam detected',
            ], 422);
        }

        // Get the domain of the website where the form is submitted
        // Example: "example.com"
        $domain = $request->getHost();

        // If you want the domain from the email instead, use this:
        // $domain = substr(strrchr($data['email'], '@'), 1);

        $message = Message::create([
            'name'  => 'visitor',
            'email' => $data['email'],
            'body'  => $domain,
            'ip'    => $request->ip(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => __('contact.form.success_message', [
                'name' => $message->name,
            ]),
        ]);
    }



}
