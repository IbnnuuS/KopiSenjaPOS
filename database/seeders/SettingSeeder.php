<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'store_name' => 'Kopi Senja',
            'store_address' => 'Jalan Kenangan No. 1',
            'tax_percent' => '10',
            'wifi_ssid' => 'Kopi Senja',
            'wifi_password' => '12345678',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
