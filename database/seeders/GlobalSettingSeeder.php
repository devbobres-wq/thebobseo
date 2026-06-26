<?php

// database/seeders/GlobalSettingSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GlobalSetting;

class GlobalSettingSeeder extends Seeder
{
    public function run(): void
    {
        GlobalSetting::firstOrCreate(['id' => 1], [
            'company_name' => 'Your App',
            'default_currency' => 'USD',
        ]);
    }
}
