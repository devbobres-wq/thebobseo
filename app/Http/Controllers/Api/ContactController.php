<?php

// app/Http/Controllers/Api/ContactController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Server-side validation
        $data = $request->validate([
            'name'    => ['required','string','max:255'],
            'email'   => ['required','email','max:255'],
            'phone'   => ['nullable','string','max:50'], // maps from your "number" field
            'subject' => ['nullable','string','max:255'],
            'body'    => ['required','string'],
        ]);

        // Add meta if you like
        $data['ip'] = $request->ip();
        $data['user_agent'] = $request->userAgent();

        $message = Message::create($data);

        return response()->json([
            'message' => __('Thanks! Your message has been sent.'),
            'data'    => $message,
        ], Response::HTTP_CREATED);
    }



    public function store2(Request $request)
{
    $data = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'message' => 'required|string',
        'company_website' => 'nullable|string|max:255', // honeypot
        'consent' => 'accepted',
    ]);

    // Honeypot spam filter
    if (!empty($data['company_website'])) {
        return back()->withErrors(['spam' => 'Spam detected'])->withInput();
    }

    Message::create([
        'name'  => $data['name'],
        'email' => $data['email'],
        'body'  => $data['message'],
        'ip'    => $request->ip(),
        'user_agent' => $request->userAgent(),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => __('contact.form.success_message', [
            'name' => $data['name'],
        ]),
    ]);
}

}
