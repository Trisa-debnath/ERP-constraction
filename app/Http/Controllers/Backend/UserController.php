<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\UserDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\User\StoreUserRequest;
use App\Http\Requests\Backend\User\UpdateUserRequest;
use App\Models\User;
use App\Modules\Company\Services\UserManagementService;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('admin.user.index');
    }

    public function create()
    {
        return view('admin.user.create', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = app(UserManagementService::class)->create($request->validated());

        activity()
            ->causedBy($request->user())
            ->performedOn($user)
            ->event('created')
            ->withProperties(['roles' => $user->getRoleNames()->all()])
            ->log('Created user');

        return to_route('admin.users.index')->withSuccess(__('User created successfully.'));
    }

    public function edit(User $user)
    {
        return view('admin.user.edit', [
            'user' => $user->load('roles'),
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        if ($user->id ===1) {
            abort(403, 'Unauthorized action.');
        }
        if ($user->isSuperAdministrator() && ! auth()->user()->isSuperAdministrator()) {
            abort(403, 'Unauthorized action.');
        }

        $user = app(UserManagementService::class)->update($user, $request->validated());

        activity()
            ->causedBy($request->user())
            ->performedOn($user)
            ->event('updated')
            ->withProperties(['roles' => $user->getRoleNames()->all()])
            ->log('Updated user');

        return to_route('admin.users.index')->withSuccess(__('User updated successfully.'));
    }

    public function statusToggle(User $user)
    {
        if (auth()->id() === $user->id) {
            abort(403, 'You cannot change your own account status.');
        }

        if ($user->isSuperAdministrator() && ! auth()->user()->isSuperAdministrator()) {
            abort(403, 'Unauthorized action.');
        }

        $user = app(UserManagementService::class)->toggleActive($user);

        activity()
            ->causedBy(request()->user())
            ->performedOn($user)
            ->event('status-updated')
            ->withProperties(['is_active' => $user->is_active])
            ->log($user->is_active ? 'Activated user' : 'Deactivated user');

        return back()->withSuccess(__('User status updated'));
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            abort(403, 'You cannot delete your own account.');
        }

        if ($user->isSuperAdministrator() && ! auth()->user()->isSuperAdministrator()) {
            abort(403, 'Unauthorized action.');
        }

        activity()
            ->causedBy(request()->user())
            ->performedOn($user)
            ->event('deleted')
            ->log('Deleted user');

        app(UserManagementService::class)->delete($user);

        return back()->withSuccess(__('User deleted successfully'));
    }
}
