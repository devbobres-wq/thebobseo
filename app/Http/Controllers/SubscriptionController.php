<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Run your processing validation rules engine manually to prevent redirection loops
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'duration' => 'required|in:1,3,6,12',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->all()
            ], 422);
        }

        // 2. Persist safely inside your storage layer
        $subscription = Subscription::create([
            'email' => $request->input('email'),
            'duration_months' => $request->input('duration'),
            'status' => 'pending',
        ]);

        // 3. Return an authentic HTTP 200/201 JSON structured signal back
        return response()->json([
            'success' => true,
            'message' => 'Plan provision sequence successfully initialized.'
        ], 201);
    }
}