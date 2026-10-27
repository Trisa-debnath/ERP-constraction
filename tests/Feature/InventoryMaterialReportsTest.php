<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

it('renders the stock report page for a permitted user', function () {
    $user = User::factory()->create();

    Permission::query()->create(['name' => 'admin.reports.inventory.stock.index', 'guard_name' => 'web']);
    $user->givePermissionTo('admin.reports.inventory.stock.index');

    $response = $this
        ->actingAs($user)
        ->get(route('admin.reports.inventory.stock.index'));

    $response
        ->assertOk()
        ->assertSee('Stock Report');
});

it('requires a material filter for the material ledger report', function () {
    $user = User::factory()->create();

    Permission::query()->create(['name' => 'admin.reports.inventory.material-ledger.index', 'guard_name' => 'web']);
    $user->givePermissionTo('admin.reports.inventory.material-ledger.index');

    $response = $this
        ->actingAs($user)
        ->from(route('admin.reports.inventory.material-ledger.index'))
        ->get(route('admin.reports.inventory.material-ledger.index'));

    $response
        ->assertRedirect(route('admin.reports.inventory.material-ledger.index'))
        ->assertSessionHasErrors(['material_id']);
});

it('requires report-specific export permission for inventory stock exports', function () {
    $user = User::factory()->create();

    Permission::query()->create(['name' => 'admin.reports.exports.store', 'guard_name' => 'web']);
    $user->givePermissionTo('admin.reports.exports.store');

    $response = $this
        ->actingAs($user)
        ->post(route('admin.reports.exports.store'), [
            'report_type' => 'inventory_stock',
            'format' => 'csv',
            'filters' => [],
        ]);

    $response->assertForbidden();
});
