<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\SiteStore;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiteStoreLookupController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray(), __('A valid site is required.'));
        }

        $siteId = (int) $validator->validated()['site_id'];

        // Destination site pickers (e.g. material transfers) intentionally allow any active
        // site, not just ones the user has explicit access to, so they skip the access check.
        if ($request->boolean('ignore_access')) {
            if (! Site::query()->active()->whereKey($siteId)->exists()) {
                return $this->forbiddenResponse(__('The selected site is not active.'));
            }
        } 
        // elseif (! SiteRepository::accessibleQuery($request->user())->whereKey($siteId)->exists()) {
        //     return $this->forbiddenResponse(__('You do not have access to the selected site.'));
        // }

        $stores = SiteStore::query()
            ->where('site_id', $siteId)
            ->orderBy('store_name')
            ->get()
            ->map(fn (SiteStore $store) => [
                'id' => $store->id,
                'name' => $store->store_name,
                'code' => $store->store_code,
                'text' => trim($store->store_name.' ('.$store->store_code.')'),
            ])
            ->values();

        return $this->successResponse(__('Stores fetched successfully.'), data: [
            'data' => $stores,
        ]);
    }
}
