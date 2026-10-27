<?php

namespace App\Providers;

use App\Models\UserNotification;
use App\Repositories\LanguageRepository;
use App\View\Composers\WebsiteLayoutComposer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer(['admin.layouts.master'], WebsiteLayoutComposer::class);
        view()->composer(['admin.layouts.master'], function ($view) {
            $unreadNotificationCount = 0;
            $recentOperationalNotifications = collect();

            if (auth()->check() && Schema::hasTable('notifications')) {
                $recentOperationalNotifications = UserNotification::query()
                    ->with('site')
                    ->where('user_id', auth()->id())
                    ->latest('created_at')
                    ->limit(5)
                    ->get();

                $unreadNotificationCount = UserNotification::query()
                    ->where('user_id', auth()->id())
                    ->whereNull('read_at')
                    ->count();
            }

            $view->with('recentOperationalNotifications', $recentOperationalNotifications);
            $view->with('unreadNotificationCount', $unreadNotificationCount);
        });

        view()->composer('*', function ($view) {
            static $languages;
            static $storageLinkMissing;
            static $mailConfigMissing;

            if ($languages === null) {
                $languages = collect();

                if (Schema::hasTable('languages')) {
                    $languages = Cache::remember('languages', 86400, fn () => LanguageRepository::getAll());
                }
            }
            // 2. Storage Link: Cache forever once it is fixed
            $storageLinkMissing = Cache::get('storage_link_missing');
            if ($storageLinkMissing !== false) {
                $storageLinkMissing = ! file_exists(public_path('storage'));

                // If it is finally fixed (!file_exists is false), cache it FOREVER.
                // This means we never run file_exists() again.
                if ($storageLinkMissing === false) {
                    Cache::forever('storage_link_missing', false);
                }
            }

            // 4. Mail config: check MAIL_HOST env (cheap, no DB/IO needed)
            // $mailConfigMissing = empty(env('MAIL_HOST') && env('MAIL_USERNAME') && env('MAIL_PASSWORD') && env('MAIL_FROM_ADDRESS') && env('MAIL_FROM_NAME') && env('MAIL_ENCRYPTION'));

            $view->with('languages', $languages);
            $view->with('storageLink', $storageLinkMissing);
            // $view->with('mailConfigMissing', $mailConfigMissing);

        });
    }
}
