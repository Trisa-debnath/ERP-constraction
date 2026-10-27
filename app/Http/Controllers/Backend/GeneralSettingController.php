<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Setting\GeneralSettingCreateUpdateRequest;
use App\Repositories\CompanyProfileRepository;
use App\Repositories\GeneralSettingRepository;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $generalSetting = GeneralSettingRepository::getSingleton();
        $companyProfile = CompanyProfileRepository::singleton();

        return view('admin.general-setting.index', compact('generalSetting', 'companyProfile'));
    }

    public function update(GeneralSettingCreateUpdateRequest $request)
    {
        GeneralSettingRepository::updateOrCreateByRequest($request);

        return back()->with('success', __('General settings updated successfully.'));
    }
}
