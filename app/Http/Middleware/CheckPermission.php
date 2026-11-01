<?php

namespace App\Http\Middleware;

use App\Enums\ConstructionRole;
use App\Helpers\PermissionCache;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentVersion;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $prefix = 'admin';
        $user = $request->user();

        if ($user->hasRole(ConstructionRole::SuperAdministrator->value)) {
            return $next($request);
        }

        if (str_starts_with((string) $request->route()?->getName(), 'admin.documents.')
            && $user->hasRole(ConstructionRole::SiteOfficeAdmin->value)) {
            return $next($request);
        }

        if (str_starts_with((string) $request->route()?->getName(), 'admin.documents.')
            && ! $user->canViewAllDocuments()) {
            $routeDocument = $request->route('document');
            $routeFolder = $request->route('folder');
            $routeVersion = $request->route('version');

            $documentSiteId = $routeDocument instanceof Document
                ? $routeDocument->site_id
                : Document::query()->whereKey($routeDocument)->value('site_id');

            if ($documentSiteId) {
                abort_unless(
                    $user->siteAccesses()->where('site_id', $documentSiteId)->exists(),
                    404
                );
            }

            $folderSiteId = $routeFolder instanceof DocumentFolder
                ? $routeFolder->site_id
                : DocumentFolder::query()->whereKey($routeFolder)->value('site_id');

            if ($folderSiteId) {
                abort_unless(
                    $user->siteAccesses()->where('site_id', $folderSiteId)->exists(),
                    404
                );
            }

            if ($routeVersion instanceof DocumentVersion) {
                $routeVersion->loadMissing('document');

                abort_unless(
                    $user->siteAccesses()->where('site_id', $routeVersion->document?->site_id)->exists(),
                    404
                );
            } elseif ($routeVersion) {
                $versionSiteId = DocumentVersion::query()
                    ->whereKey($routeVersion)
                    ->join('documents', 'documents.id', '=', 'document_versions.document_id')
                    ->value('documents.site_id');

                if ($versionSiteId) {
                    abort_unless(
                        $user->siteAccesses()->where('site_id', $versionSiteId)->exists(),
                        404
                    );
                }
            }
        }

        $userRoleName = $user->getRoleNames()->first();

        $role = PermissionCache::getRole($userRoleName);
        $rolePermissions = PermissionCache::getRolePermissions($role);
        $userPermissions = PermissionCache::getUserPermissions($user);

        $customPermissions = [
            'broadcasting.auth',
            $prefix.'.logout',
            $prefix.'.profile.edit',
            $prefix.'.profile.update',
            $prefix.'.password.edit',
            $prefix.'.password.update',
            $prefix.'.lookups.site-stores',
            // Notifications: allow all logged-in backoffice roles to read and update their own notifications.
            $prefix.'.notification.unread-count',
            $prefix.'.notification.read',
            $prefix.'.notification.read-all',
            $prefix.'.approvals.requests.workflow-records',
            // Web push: every logged-in user manages their own device subscription.
            $prefix.'.push-subscriptions.store',
            $prefix.'.push-subscriptions.destroy',
            $prefix.'.push-subscriptions.test',
            // Cost Overrun Prediction & Forecasting report
            $prefix.'.reports.cost-forecast.index',
            $prefix.'.reports.cost-forecast.print',
        ];

        $allPermissions = array_merge($userPermissions, $rolePermissions, $customPermissions);
        $allPermissions = array_unique($allPermissions);

        $requestName = $request->route()->getName();

        if (! in_array($requestName, $allPermissions)) {
            // If they are trying to view the CREATE form, check if they have the STORE permission
            if (str_ends_with($requestName, '.create')) {
                $requestName = str_replace('.create', '.store', $requestName);
            }
            // If they are trying to view the EDIT form, check if they have the UPDATE permission
            elseif (str_ends_with($requestName, '.edit')) {
                $requestName = str_replace('.edit', '.update', $requestName);
            }
            // Status toggle endpoints should follow update permission.
            elseif (str_ends_with($requestName, '.statusToggle')) {
                $requestName = str_replace('.statusToggle', '.update', $requestName);
            }
        }

        if ($user->can('admin.tasks.index.employee') && $requestName == 'admin.tasks.index') {
            return $next($request);
        }

        if (! in_array($requestName, $allPermissions)) {
            if ($request->expectsJson() || $request->ajax() || str_starts_with($requestName, 'unisharp.lfm')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to perform this action.',
                ], 403);
            }

            return abort(403, 'Unauthorized action.');
        }

        if (in_array($requestName, $allPermissions)) {
            return $next($request);
        }

        return abort(403);
    }
}
