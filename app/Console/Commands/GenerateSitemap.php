<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml';

    public function handle()
    {
        $now = now()->startOfDay();

        $named = [
            'about',
            'contact',
            'pricing',
            'service',       // /solutions
            'faq',
            'documentation',
        ];

        $sitemap = Sitemap::create()
            ->add(
                Url::create(url('/'))
                    ->setLastModificationDate($now)
                    ->setChangeFrequency('daily')
                    ->setPriority(1.0)
            );

        foreach ($named as $name) {
            $sitemap->add(
                Url::create(route($name))
                    ->setLastModificationDate($now)
                    ->setChangeFrequency('monthly')
                    ->setPriority(0.7)
            );
        }

        $path = public_path('sitemap.xml');
        $sitemap->writeToFile($path);

        $this->info("Sitemap written to {$path}");
        return self::SUCCESS;
    }
}
