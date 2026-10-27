<?php

namespace App\Http\Controllers\Modules\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CompanyProfile\UpdateCompanyProfileRequest;
use App\Repositories\CompanyProfileRepository;

class CompanyProfileController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.general-setting.index');
    }

    public function update(UpdateCompanyProfileRequest $request)
    {
        $companyProfile = CompanyProfileRepository::updateByRequest(
            $request->safe()->except(['logo', 'remove_logo']),
            $request->file('logo'),
            $request->boolean('remove_logo'),
        );

        activity()
            ->causedBy($request->user())
            ->performedOn($companyProfile)
            ->event('updated')
            ->withProperties(['attributes' => $request->safe()->except(['logo'])])
            ->log('Updated company profile');

        return redirect()->route('admin.general-setting.index')->withSuccess(__('Company profile updated successfully.'));
    }
}
