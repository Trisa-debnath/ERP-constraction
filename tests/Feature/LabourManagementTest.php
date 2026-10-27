<?php

use App\Enums\ConstructionRole;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\DemoModeMiddleware;
use App\Models\Labourer;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckPermission::class, DemoModeMiddleware::class]);
});

function makeLabourUser(ConstructionRole $role): User
{
    $user = User::factory()->create();
    Role::query()->firstOrCreate(['name' => $role->value, 'guard_name' => 'web']);
    $user->assignRole($role->value);

    return $user;
}

it('creates a casual labourer with KRA PIN and daily rate', function () {
    $admin = makeLabourUser(ConstructionRole::SuperAdministrator);

    $response = $this->actingAs($admin)->post(route('admin.labour.labourers.store'), [
        'labour_code' => 'LAB-001',
        'name' => 'Peter Mwangi',
        'id_no' => '22334455',
        'kra_pin' => 'A123KRA999Z',
        'profession' => 'Mason',
        'skill_type' => 'skilled',
        'phone' => '0700111222',
        'daily_rate' => '1500.50',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('admin.labour.labourers.index'));

    $labourer = Labourer::firstOrFail();
    expect($labourer->name)->toBe('Peter Mwangi');
    expect($labourer->kra_pin)->toBe('A123KRA999Z');
    expect((float) $labourer->daily_rate)->toBe(1500.50);
    expect($labourer->skill_type->value)->toBe('skilled');
    expect($labourer->created_by)->toBe($admin->id);
});

it('validates the daily rate and unique labour code', function () {
    $admin = makeLabourUser(ConstructionRole::SuperAdministrator);
    Labourer::create(['labour_code' => 'LAB-DUP', 'name' => 'X', 'skill_type' => 'unskilled', 'daily_rate' => 0, 'status' => 'active']);

    $this->actingAs($admin)->post(route('admin.labour.labourers.store'), [
        'labour_code' => 'LAB-DUP',
        'name' => 'Duplicate',
        'skill_type' => 'unskilled',
        'daily_rate' => '-5',
        'status' => 'active',
    ])->assertSessionHasErrors(['labour_code', 'daily_rate']);
});
