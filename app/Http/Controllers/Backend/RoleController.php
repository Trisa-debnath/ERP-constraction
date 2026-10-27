<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ConstructionRole;
use App\DataTables\RoleDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Role\RoleRequest;
use App\Repositories\RoleRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    /**
     * Build grouped and human-readable permissions based on ACL config order.
     */
    private function preparePermissionsGrouped()
    {
        $permissionsGrouped = RoleRepository::getAllPermissionsGrouped();
        $customReadableNames = config('acl.customerReadableNames', []);

        $aclPermissions = config('acl.permissions.'.ConstructionRole::SuperAdministrator->value, []);
        $orderedKeys = array_keys($aclPermissions);

        $permissionsGrouped = $permissionsGrouped
            ->filter(function ($permissions, $key) use ($orderedKeys) {
                return in_array($key, $orderedKeys, true);
            })
            ->sortBy(function ($value, $key) use ($orderedKeys) {
                $index = array_search($key, $orderedKeys, true);

                return $index === false ? 999 : $index;
            });

        return $permissionsGrouped->map(function ($permissions, $groupKey) use ($customReadableNames, $aclPermissions) {
            $configOrder = $aclPermissions[$groupKey] ?? [];

            $sortedPermissions = $permissions
                ->filter(function ($permission) use ($groupKey, $configOrder) {
                    $prefix = 'admin'.'.'.$groupKey.'.';
                    $shortAction = Str::replaceFirst($prefix, '', $permission['name']);

                    return in_array($shortAction, $configOrder, true);
                })
                ->sortBy(function ($permission) use ($groupKey, $configOrder) {
                    $prefix = 'admin'.'.'.$groupKey.'.';
                    $shortAction = Str::replaceFirst($prefix, '', $permission['name']);
                    $index = array_search($shortAction, $configOrder, true);

                    return $index === false ? 999 : $index;
                })->values();

            return $sortedPermissions->map(function ($permission) use ($customReadableNames) {
                $prefix = 'admin'.'.'.$permission['group'].'.';
                $shortAction = Str::replaceFirst($prefix, '', $permission['name']);
                $specificKey = $permission['group'].'.'.$shortAction;

                if (isset($customReadableNames[$specificKey])) {
                    $permission['name'] = $customReadableNames[$specificKey];
                } elseif (isset($customReadableNames[$shortAction])) {
                    $permission['name'] = $customReadableNames[$shortAction];
                } else {
                    $permission['name'] = str_replace('.', ' ', $shortAction);
                }

                return $permission;
            });
        })->mapWithKeys(function ($permissions, $groupKey) {
            return [ucwords(str_replace('.', ' ', $groupKey)) => $permissions];
        });
    }

    /**
     * Display a listing of roles with permissions.
     * 📍 Route: [GET|HEAD] /roles
     */
    public function index(RoleDataTable $dataTable)
    {
        return $dataTable->render('admin.role.index');
    }

    /**
     * Show role creation page with grouped permissions.
     */
    public function create()
    {
        $permissionsGrouped = $this->preparePermissionsGrouped();

        return view('admin.role.create', compact('permissionsGrouped'));
    }

    /**
     * Show role edit page with grouped permissions.
     */
    public function edit($id)
    {
        $role = RoleRepository::findWithPermissions($id);
        $permissionsGrouped = $this->preparePermissionsGrouped();
        $selectedPermissionIds = $role->permissions->pluck('id')->toArray();
        $canManageSystemRoles = Auth::check() && (
            Auth::user()->hasRole(ConstructionRole::SuperAdministrator->value) ||
            Auth::user()->can('admin.roles.update')
        );
        $isSystemLocked = $role->is_system && ! $canManageSystemRoles;

        return view('admin.role.edit', compact('role', 'permissionsGrouped', 'selectedPermissionIds', 'isSystemLocked'));
    }

    /**
     * Store a newly created role
     * 📍 Route: [POST] /roles
     */
    public function store(RoleRequest $request)
    {
        try {
            $permissionIds = $request->input('permissions', []);
            $role = RoleRepository::createWithPermissions($request->validated(), $permissionIds);

            activity()
                ->causedBy($request->user())
                ->performedOn($role)
                ->event('created')
                ->withProperties(['permissions' => $role->permissions->pluck('name')->all()])
                ->log('Created role');

            return to_route('admin.roles.index')->withSuccess(__('Role created successfully'));
        } catch (\Exception $e) {
            return back()->withError($e->getMessage())->withInput();
        }
    }

    /**
     * Update the specified role
     * 📍 Route: [PUT] /roles/{role}
     */
    public function update(RoleRequest $request, $id)
    {

        if ($id == 1) {
            return back()->withError(__('can can update Super Administrator'));
        }

        try {
            $permissionIds = $request->input('permissions', []);
            $role = RoleRepository::updateWithPermissions($id, $request->validated(), $permissionIds);

            activity()
                ->causedBy($request->user())
                ->performedOn($role)
                ->event('updated')
                ->withProperties(['permissions' => $role->permissions->pluck('name')->all()])
                ->log('Updated role');

            // Handle AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('Role updated successfully'),
                ]);
            }

            return back()->withSuccess(__('Role updated successfully'));
            // return to_route('admin.roles.index')->withSuccess(__('Role updated successfully'));
        } catch (\Exception $e) {
            // Handle AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withError($e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified role
     * 📍 Route: [DELETE] /roles/{role}
     */
    public function destroy($id)
    {
        $role = RoleRepository::findOrFail($id);
        $result = RoleRepository::safeDelete($id);

        if ($result['success']) {
            activity()
                ->causedBy(request()->user())
                ->performedOn($role)
                ->event('deleted')
                ->log('Deleted role');

            return to_route('admin.roles.index')->withSuccess($result['message']);
        } else {
            return back()->withError($result['message']);
        }
    }

    /**
     * Get permissions for a specific role (AJAX)
     * 📍 Route: [GET|HEAD] /roles/{role}/permissions
     */
    public function getPermissions($id)
    {
        try {
            $role = RoleRepository::findWithPermissions($id);
            $permissionIds = $role->permissions->pluck('id')->toArray();

            return response()->json([
                'success' => true,
                'role' => [
                    'id' => $role->id,
                    'name' => $role->name,
                ],
                'permissions' => $permissionIds,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }
}
