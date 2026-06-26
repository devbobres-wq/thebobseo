<?php


use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// (optional example job that ships with Laravel)

// 👇 Your subscription reminders schedule

// Examples if you want different cadence while testing:
// Schedule::command('subs:reminders')->everyMinute();
// Schedule::command('subs:reminders --trial-window=2 --expiring-window=3')->hourly();


// routes/console.php or a command
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

Artisan::command('seo:build-sitemap', function () {
    $sitemap = Sitemap::create()
      ->add(Url::create('/')->setChangeFrequency('daily')->setPriority(1.0));

    // Add static pages
    foreach (['/about','/contact'] as $path) {
      $sitemap->add(Url::create($path)->setChangeFrequency('monthly')->setPriority(0.7));
    }

    // Add posts/products dynamically (example)
    \App\Models\Post::query()->latest()->each(function($post) use ($sitemap){
      $sitemap->add(
        Url::create(route('posts.show',$post))
           ->setLastModificationDate($post->updated_at)
           ->setChangeFrequency('weekly')
           ->setPriority(0.8)
      );
    });

    $sitemap->writeToFile(public_path('sitemap.xml'));
})->describe('Build sitemap.xml');
