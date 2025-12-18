<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PriceOptionSet;
use App\Models\PriceOption;
use Illuminate\Support\Str;

class PriceOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sets = [
            'led_interior'      => ['Led Interior', ['Ac','Transmisi','Power Window','Cruise Control','Ambientlight','Foot','Plasfon','Paket Led Interior']],
            'paket_speedometer' => ['Paket Speedometer', ['Basic','Silver','Gold','Platinum']],
            'jarum_indiglow'    => ['Jarum Indiglow', ['Bbm - Temp','Kmh - Rpm']],
            'lcd'               => ['Lcd', ['Positif/backled','Negatif/backlight']],
            'series'            => ['Series', ['S Series','R Series','F Series','Special Edition']],
            'custom_design'     => ['Custom Design', ['Reguler','Special Edition']],
        ];

        foreach ($sets as $key => [$name, $options]) {
            PriceOptionSet::updateOrCreate(['key' => $key], ['name' => $name]);
            foreach ($options as $i => $opt) {
                PriceOption::updateOrCreate(
                    ['set_key' => $key, 'slug' => Str::slug($opt)],
                    ['name' => $opt, 'sort' => $i+1, 'is_active' => true]
                );
            }
        }
    }
}
