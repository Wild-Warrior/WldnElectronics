<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tasks')->insert([
            ['title' => 'Studio Pro Headphones', 'description' => 'Premium over-ear headphones with ANC and 30-hour battery.', 'category' => 'audio',    'price' => 1250000, 'emoji' => '🎧', 'stock' => 12],
            ['title' => 'Mechanical Keyboard TKL', 'description' => 'Tenkeyless mechanical keyboard with Cherry MX Red switches.', 'category' => 'input',   'price' => 895000,  'emoji' => '⌨️', 'stock' => 8],
            ['title' => 'Ergonomic Gaming Mouse', 'description' => '16000 DPI optical sensor with 7 programmable buttons.', 'category' => 'input',   'price' => 650000,  'emoji' => '🖱️', 'stock' => 25],
            ['title' => 'USB-C Hub Pro 10-in-1', 'description' => '10-in-1 USB-C hub with 4K HDMI and 100W PD charging.', 'category' => 'charging', 'price' => 425000,  'emoji' => '🔌', 'stock' => 30],
            ['title' => '4K Portable Monitor',   'description' => '15.6" 4K IPS portable monitor with USB-C power delivery.', 'category' => 'display',  'price' => 2850000, 'emoji' => '🖥️', 'stock' => 5],
            ['title' => 'Portable SSD 1TB',      'description' => 'USB 3.2 portable SSD up to 1050MB/s read speed.',  'category' => 'storage',  'price' => 980000,  'emoji' => '🗄️', 'stock' => 22],
        ]);
    }
}