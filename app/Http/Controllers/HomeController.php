<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GlobalSetting;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
public function __invoke()
{
    $settings = Cache::remember('global_settings', now()->addMinutes(10), function () {
        return GlobalSetting::query()->first();
    });

    abort_unless($settings, 500, 'Global settings not configured.');

    // 1️⃣ Get current domain
    $host = request()->getHost(); // e.g. www.bestcloaking.com

    // 2️⃣ Remove "www."
    $domain = preg_replace('/^www\./', '', $host); // bestcloaking.com

    // 3️⃣ Remove TLD (.com, .net, etc.)
    $name = preg_replace('/\.[a-z.]+$/i', '', $domain); // bestcloaking

    // 4️⃣ Insert a space before the word "cloaking"
    // Result: best cloaking
    $name = preg_replace('/cloaking/i', ' cloaking', $name);

    // 5️⃣ Uppercase first letters
    $name = ucwords(trim($name));

    // 6️⃣ Override company_name with final domain name
    $settings->company_name = $name;

    return view('client.cloakinghouse.index', compact('settings'));
}



}
