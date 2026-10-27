<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\NotificationDataTable;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(NotificationDataTable $dataTable, Request $request)
    {
        return $dataTable->render('admin.notifications.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'types' => NotificationType::options(),
            'readOptions' => [
                'unread' => __('Unread'),
                'read' => __('Read'),
            ],
        ]);
    }

    public function markRead(Request $request, UserNotification $notification)
    {
        $notification = $this->ownedNotification($request, $notification);
        $notification->markAsRead();

        return back()->withSuccess(__('Notification marked as read.'));
    }

    public function markUnread(Request $request, UserNotification $notification)
    {
        $notification = $this->ownedNotification($request, $notification);
        $notification->markAsUnread();

        return back()->withSuccess(__('Notification marked as unread.'));
    }

    public function markAllRead(Request $request)
    {
        UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->withSuccess(__('All notifications marked as read.'));
    }

    private function ownedNotification(Request $request, UserNotification $notification): UserNotification
    {
        return UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($notification->id);
    }
}
