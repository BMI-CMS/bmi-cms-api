<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'property_name' => 'token_expiration',
            'value' => '120',
        ]);

        Setting::create([
            'property_name' => 'visit_count',
            'value' => '3',
        ]);

        Setting::create([
            'property_name' => 'cutoff_threshold',
            'value' => '25000',
        ]);

        Setting::create([
            'property_name' => 'cutoff_time',
            'value' => '16:30:00',
        ]);
    }
}
