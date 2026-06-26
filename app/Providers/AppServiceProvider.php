<?php

namespace App\Providers;


use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use App\Models\GlobalSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }



    public function boot(): void
    {




        // Don’t hit DB/cache during artisan/composer/queues boot
            if ($this->app->runningInConsole()) {
                return;
            }



                if (app()->environment('production')) {
                    URL::forceScheme('https');
                }




}

}
