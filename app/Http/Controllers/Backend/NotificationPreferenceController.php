<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Notification\UpdateNotificationPreferencesRequest;
use App\Modules\Notifications\Services\NotificationPreferenceService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class NotificationPreferenceController extends Controller
{
    public function __construct(private readonly NotificationPreferenceService $notificationPreferenceService) {}

    public function index(Request $request)
    {
        $scopeSiteId = $request->filled('scope_site_id') ? (int) $request->integer('scope_site_id') : null;

        if ($scopeSiteId) {
            SiteRepository::accessibleFindOrFail($request->user(), $scopeSiteId);
        }

        abort(404);

        return view('admin.notifications.preferences', [
            'scopeSiteId' => $scopeSiteId,
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'types' => $this->notificationPreferenceService->notificationTypes(),
            'implementedChannels' => $this->notificationPreferenceService->implementedChannels(),
            'matrix' => $this->notificationPreferenceService->channelMatrixFor($request->user(), $scopeSiteId),
        ]);
    }

    public function update(UpdateNotificationPreferencesRequest $request)
    {
        $scopeSiteId = $request->validated('scope_site_id');

        if ($scopeSiteId) {
            SiteRepository::accessibleFindOrFail($request->user(), (int) $scopeSiteId);
        }

        $this->notificationPreferenceService->updateFor(
            $request->user(),
            $scopeSiteId ? (int) $scopeSiteId : null,
            $request->validated('preferences')
        );

        return back()->withSuccess(__('Notification preferences updated successfully.'));
    }
}
