<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\SupportCollection;

class LocaleController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|in:en,de,es,ar,nl,pt,fr'
        ]);

        // Save the chosen language string into the persistent session
        session(['locale' => $request->locale]);

        return redirect()->back();
    }
}