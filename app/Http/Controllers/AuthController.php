<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);



        $user = User::where('email', $data['email'])->first();


        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        // issue a personal access token
        $token = $user->createToken('admin')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['ok' => true]);
    }


    public function register(Request $request)
    {
        // 1. Validate incoming request
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:8',
        ]);

        // 2. Combine first/last into "name"
        $name = $validated['first_name'] . ' ' . $validated['last_name'];

        // 3. Create user
        $user = User::create([
            'name'     => $name,
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'admin',   // 👈 default role
            'plan'     => 'trial',   // 👈 default plan
        ]);


        // ✅ Create a 7-day trial right here
        $trialEnds = now()->addDays(7);
        $user->subscription()->create([
            'plan'               => 'Trial',
            'status'             => 'trialing',
            'trial_ends_at'      => $trialEnds,
            'current_period_end' => $trialEnds,
        ]);

        // 4. Generate API token (Sanctum)
        $token = $user->createToken('auth_token')->plainTextToken;


        // No event — send the email directly
        if ($user instanceof MustVerifyEmail) {
            $user->sendEmailVerificationNotification();
        }




        // 5. Return response
        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }


    public function confirmPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Password is incorrect'], 422);
        }

        // (Optional) If you want to persist it, add a nullable datetime column and save it:
        // $user->forceFill(['password_confirmed_at' => now()])->save();

        return response()->json([
            'ok' => true,
            'confirmed_at' => now()->toIso8601String(),
        ]);
    }

}
