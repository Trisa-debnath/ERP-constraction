<?php

namespace App\View\Composers;

use App\Repositories\CompanyProfileRepository;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class WebsiteLayoutComposer
{
    public function compose(View $view): void
    {
        $companyProfile = Cache::remember('company_profile_website', 30, function () {
            if (! Schema::hasTable('company_profiles')) {
                return null;
            }

            return CompanyProfileRepository::singleton();
        });

        $generalSetting = Cache::remember('general_setting_website', 30, function () {
            if (! Schema::hasTable('general_settings')) {
                return null;
            }

            return GeneralSettingRepository::query()
                ->with(['logoMedia', 'faviconMedia'])
                ->first();
        });

        $view->with('companyProfile', $companyProfile);
        $view->with('generalSetting', $generalSetting);
    }
}
