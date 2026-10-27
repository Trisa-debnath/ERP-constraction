<?php

namespace Database\Seeders\Company;

use App\Models\GeneralSetting;
use Illuminate\Database\Seeder;

class GeneralSettingSeeder extends Seeder
{
    public function run(): void
    {
        $setting = GeneralSetting::query()->firstOrNew(['id' => 1]);

        $setting->fill([
            'website_name' => 'CapitalIcon Construction ERP',
            'phone_code' => '+880',
            'phone' => '09613-440011',
            'whatsapp_code' => '+880',
            'whatsapp' => '01713000077',
            'email' => 'info@capitaliconconstruction.com',
            'address' => 'CapitalIcon Tower, Plot 14, Road 7, Nikunja 2, Dhaka 1229, Bangladesh',
        ]);

        $setting->save();
    }
}
