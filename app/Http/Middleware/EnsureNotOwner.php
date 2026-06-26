<?php

// app/Http/Middleware/EnsureNotOwner.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $u = $request->user();
        // If user is owner, never allow client area; push them to owner dashboard.
        if ($u && $u->is_owner) {
            return redirect()->route('owner.dashboard');
        }
        return $next($request);
    }
}
