<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\Roles;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminEmployeeRepository extends Repository
{
    public static function model()
    {
        return User::class;
    }

    /**
     * Non-customer, non-driver, non-restaurant users (admin-side only).
     */
    public static function queryEmployees(): Builder
    {
        $excludedRoles = [
            Roles::Customer->value,
            Roles::Driver->value,
            Roles::Restaurant->value,
        ];

        return self::query()
            ->whereHas('roles', function ($q) use ($excludedRoles) {
                $q->whereNotIn('name', $excludedRoles);
            })
            ->with('roles');
    }

    /**
     * Roles that are assignable in the employee panel (admin-side only).
     */
    public static function assignableRoles(): \Illuminate\Database\Eloquent\Collection
    {
        $excludedRoles = [
            Roles::Customer->value,
            Roles::Driver->value,
            Roles::Restaurant->value,
            Roles::Admin->value
        ];

        return Role::query()->where('guard_name', 'web')
            ->whereNotIn('name', $excludedRoles)
            ->orderBy('name')
            ->get();
    }

    public static function storeByRequest($request): User
    {
        return DB::transaction(function () use ($request) {
            $user = UserRepository::storeByRequest($request);
            $user->syncRoles([$request->role]);
            return $user;
        });
    }

    public static function updateByRequest($request, int $id): User
    {
        return DB::transaction(function () use ($request, $id) {
            $employee = self::queryEmployees()->findOrFail($id);

            $payload = [
                'name'       => (string) $request->name,
                'email'      => (string) $request->email,
                'is_active'  => (bool) ($request->is_active ?? true),
            ];

            if ($request->filled('password')) {
                $payload['password'] = $request->password;
            }

            $employee->update($payload);

            if ($request->filled('role')) {
                $employee->syncRoles([$request->role]);
            }

            return $employee->fresh();
        });
    }
}
