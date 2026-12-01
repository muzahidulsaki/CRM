<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_populates_all_module_permissions(): void
    {
        $this->assertSame(count(PermissionCatalog::all()), Permission::count());

        foreach (array_keys(PermissionCatalog::moduleLabels()) as $module) {
            $this->assertTrue(Permission::where('module', $module)->exists(), "Missing module: {$module}");
        }
    }

    public function test_admin_can_view_roles_and_update_permissions(): void
    {
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $staffRole = Role::create(['name' => 'Staff', 'slug' => 'staff']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $response = $this->actingAs($admin)->get(route('roles.index'));
        $response->assertOk();
        $response->assertSee('Orders &amp; Service Report', false);
        $response->assertSee('View Net Profit Report');

        $permIds = Permission::whereIn('slug', ['dashboard.view', 'net_profit.view'])->pluck('id')->all();

        $updateResponse = $this->actingAs($admin)->put(route('roles.update', $staffRole), [
            'name' => $staffRole->name,
            'description' => $staffRole->description,
            'permissions' => $permIds,
        ]);

        $updateResponse->assertRedirect(route('roles.index', ['role' => $staffRole->id]));
        $this->assertEqualsCanonicalizing($permIds, $staffRole->fresh()->permissions->pluck('id')->all());
    }

    public function test_permission_middleware_enforces_module_access(): void
    {
        $staffRole = Role::create(['name' => 'Operator', 'slug' => 'operator']);
        $user = User::factory()->create(['role_id' => $staffRole->id]);

        // Without permission -> 403
        $this->actingAs($user)->get(route('roles.index'))->assertForbidden();
        $this->actingAs($user)->get(route('net-profit.index'))->assertForbidden();
        $this->actingAs($user)->get(route('our-ads.index'))->assertForbidden();

        // Grant only our_ads.view -> allowed on our-ads, still forbidden on net-profit
        $staffRole->givePermission('our_ads.view');
        $user->unsetRelation('role');

        $this->actingAs($user)->get(route('our-ads.index'))->assertOk();
        $this->actingAs($user)->get(route('net-profit.index'))->assertForbidden();
    }
}
