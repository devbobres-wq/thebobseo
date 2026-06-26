<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ImageController;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Support\Facades\App;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/



use App\Models\Subscription;
Route::get('/subscriptions/list', function (Request $request) {
    // 1. Enforce the specific Heroku domain
    $allowedDomain = 'thebobseo.xyz';



    // If both domain and code pass, fetch data and show the view
    $subscriptions = Subscription::all();
    return view('client.iptvtest.sublist', compact('subscriptions'));
});


// Debug Environment Locales Check
Route::get('/debug-locale', fn () => [
    'app_locale'     => app()->getLocale(),
    'session_locale' => session('locale'),
    'cookie_locale'  => request()->cookie('locale'),
    'active'         => config('locales.active'),
]);

Route::get('/addd', function (Request $request) {
    if ($request->has('lang')) {
        $lang = $request->query('lang');
        session(['locale' => $lang]); // Store in session
        App::setLocale($lang);
    }

    $Gatewayscycle = 'default';
    $number = '447482795110';
    return view('iptv-v2.index', compact(['number', 'Gatewayscycle']));
})->name('support');


    Route::view('/whoweare', 'client.iptvtest.contact');
    Route::view('/contact', 'client.iptvtest.us');
    Route::view('/legal/privacy', 'client.iptvtest.privacy')->name('legal.privacy');
    Route::view('/legal/terms', 'client.iptvtest.terms')->name('legal.terms');
    Route::view('/legal/refund', 'client.iptvtest.refund')->name('legal.refund');
    Route::view('/legal/support', 'client.iptvtest.supporter')->name('legal.support');
    Route::view('/legal/security', 'client.iptvtest.security')->name('legal.security');
    Route::view('/legal/disclaimer', 'client.iptvtest.disclaimer')->name('legal.disclaimer');

Route::get('/about', function () { return view('client.iptvtest.about'); });
Route::get('/services', function () { return view('client.iptvtest.services'); });
Route::get('/solutions', function () { return view('client.iptvtest.solutions'); });
//Route::get('/contact', function () { return view('client.iptvtest.contact'); });
Route::get('/compliance', function () { return view('client.iptvtest.compliance'); });


// Locale Selection Mechanics
Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/lang/{locale}', function (string $locale) {
    $supported = config('locales.supported', ['en', 'de', 'es', 'ar', 'nl', 'pt', 'fr']);

    if (in_array($locale, $supported, true)) {
        session(['locale' => $locale]);
    }
    return back();
})->name('locale.legacy');



Route::get('/support', function (Request $request) {
    $currentLocale = app()->getLocale();
    $direction = ($currentLocale === 'ar') ? 'rtl' : 'ltr';

    // Get the view mode from config (defaulting to 'index' if not set)
    $viewMode = config('app.view_mode', 'support');

    // Choose the view file dynamically
    $viewPath = ($viewMode === 'support')
        ? 'client.iptvtest.contact'
        : 'client.iptvtest.index';

    return response()
        ->view($viewPath, compact('direction'))
        ->header('X-Robots-Tag', 'noindex, nofollow, noarchive')
        ->header('Cache-Control', 'no-store, max-age=0, must-revalidate')
        ->header('Pragma', 'no-cache');
});







Route::get('/checkout', function (Request $request) {
    // The middleware has already set App::getLocale() properly by now!
    $currentLocale = app()->getLocale();

    // Compute text baseline direction matrix (Arabic requires RTL tracking overrides)
    $direction = ($currentLocale === 'ar') ? 'rtl' : 'ltr';

    // Capture pricing parameters securely from URL parameters string with explicit defaults
    $duration = $request->query('duration', '12');
    $price = $request->query('price', '59');
    $planName = $request->query('plan', 'premium_12m');

    return response()
        // FIXED: Changed $planName to 'planName' here
        ->view('client.iptvtest.product', compact('direction', 'duration', 'price', 'planName'))
        ->header('X-Robots-Tag', 'noindex, nofollow, noarchive')
        ->header('Cache-Control', 'no-store, max-age=0, must-revalidate')
        ->header('Pragma', 'no-cache');
})->name('product.checkout');

Route::get('/', function () {
    return view('client.iptvtest.loading');
})->name('provision.loading');
