<?php

namespace Database\Seeders\Company;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = CompanyProfile::query()->firstOrNew(['id' => 1]);

        $profile->fill([
            'company_name' => 'CapitalIcon Construction',
            'registration_number' => 'RJSC-CIC-2020-01724',
            'tax_number' => 'TIN-884421998745',
            'phone_code' => '+880',
            'phone' => '09613-440011',
            'email' => 'info@capitaliconconstruction.com',
            'website' => 'https://capitaliconconstruction.com',
            'address' => 'CapitalIcon Tower, Plot 14, Road 7, Nikunja 2, Dhaka 1229, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'currency_code' => 'BDT',
            'date_format' => 'd M Y',
            'document_footer' => 'CapitalIcon Construction ERP · Quality, safety, and delivery across every project site.',
        ]);

        $profile->save();
    }
}
