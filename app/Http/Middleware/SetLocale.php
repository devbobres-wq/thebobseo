<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['en', 'de', 'es', 'ar', 'nl', 'pt', 'fr'];

        // 1. URL Path Campaign Interceptor (?lang=fr)
        if ($request->has('lang')) {
            $urlLocale = $request->query('lang');

            if (in_array($urlLocale, $supportedLocales, true)) {
                // Save it to session permanently
                session(['locale' => $urlLocale]);
                App::setLocale($urlLocale);

                // Clean up the URL address bar: Redirect to the same URL without ?lang=
                $query = $request->except('lang');
                $cleanUrl = $request->url() . ($query ? '?' . http_build_query($query) : '');

                return redirect($cleanUrl);
            }
        }

        // 2. Continuous Session Fallback (keeps language active across links)
        if (session()->has('locale')) {
            App::setLocale(session('locale'));
            return $next($request);
        }

        // 3. Automatic Browser Header Check (if no session or path param exists)
        $browserLocale = $request->getPreferredLanguage($supportedLocales);

        if (!$browserLocale) {
            $rawHeader = $request->header('Accept-Language');
            if ($rawHeader) {
                $primary = substr(explode(',', $rawHeader)[0], 0, 2);
                if (in_array($primary, $supportedLocales, true)) {
                    $browserLocale = $primary;
                }
            }
        }

        // 4. Default Application Assignment
        $finalLocale = $browserLocale ?: config('app.fallback_locale', 'en');

        App::setLocale($finalLocale);
        session(['locale' => $finalLocale]);

        return $next($request);
    }
}
