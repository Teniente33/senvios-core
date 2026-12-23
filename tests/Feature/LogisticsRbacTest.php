<?php

namespace Tests\Feature;

use App\Models\OrganizationModule;
use App\Models\User;
use App\Services\Logistics\LogisticsAccess;
use App\Services\Logistics\LogisticsPermissions;
use Database\Seeders\LogisticsRolesAndPermissionsSeeder;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LogisticsRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndUsersSeeder::class);
        $this->seed(LogisticsRolesAndPermissionsSeeder::class);
    }

    private function makeUser(string $role, ?string $company = null): User
    {
        $user = User::factory()->create(['company' => $company]);
        $user->assignRole($role);
        return $user;
    }

    public function test_flag_off_returns_404_for_everyone(): void
    {
        config(['senvios.features.logistics' => false]);
        $admin = $this->makeUser('super_admin', 'Org A');
        OrganizationModule::create(['organization' => 'Org A', 'module' => 'logistics', 'enabled' => true]);

        $this->actingAs($admin)->get('/logistica')->assertNotFound();
        $this->actingAs($admin)->get('/admin/logistica')->assertNotFound();
    }

    public function test_org_not_enabled_returns_404(): void
    {
        config(['senvios.features.logistics' => true]);
        $user = $this->makeUser('agente_punto_venta', 'Org A');

        $this->actingAs($user)->get('/logistica')->assertNotFound();
    }

    public function test_user_with_permission_and_enabled_org_can_access(): void
    {
        config(['senvios.features.logistics' => true]);
        OrganizationModule::create(['organization' => 'Org A', 'module' => 'logistics', 'enabled' => true]);
        $user = $this->makeUser('agente_punto_venta', 'Org A');

        $this->actingAs($user)->get('/logistica')->assertOk();
    }

    public function test_user_without_permission_cannot_access_even_if_org_enabled(): void
    {
        config(['senvios.features.logistics' => true]);
        OrganizationModule::create(['organization' => 'Org A', 'module' => 'logistics', 'enabled' => true]);
        $user = $this->makeUser('cliente', 'Org A');

        $this->actingAs($user)->get('/logistica')->assertNotFound();
    }

    public function test_multi_tenant_isolation(): void
    {
        config(['senvios.features.logistics' => true]);
        OrganizationModule::create(['organization' => 'Org A', 'module' => 'logistics', 'enabled' => true]);
        $userA = $this->makeUser('almacenista', 'Org A');
        $userB = $this->makeUser('almacenista', 'Org B');

        $this->actingAs($userA)->get('/logistica')->assertOk();
        $this->actingAs($userB)->get('/logistica')->assertNotFound();
    }

    public function test_super_admin_can_enable_logistics_for_organization(): void
    {
        config(['senvios.features.logistics' => true]);
        $admin = $this->makeUser('super_admin');

        $this->actingAs($admin)->post('/admin/logistica', [
            'organization' => 'Org Z',
            'enabled' => '1',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('organization_modules', [
            'organization' => 'Org Z',
            'module' => 'logistics',
            'enabled' => 1,
        ]);
    }

    public function test_super_admin_bypasses_org_enablement(): void
    {
        config(['senvios.features.logistics' => true]);
        $admin = $this->makeUser('super_admin', 'Org X');

        $this->actingAs($admin)->get('/logistica')->assertOk();
    }

    public function test_existing_roles_are_preserved(): void
    {
        foreach (['super_admin', 'admin_empresa', 'sucursal_admin', 'operador', 'cajero', 'cliente', 'repartidor', 'partner'] as $role) {
            $this->assertTrue(Role::where('name', $role)->exists(), "Missing role $role");
        }
    }

    public function test_new_logistics_roles_exist(): void
    {
        foreach (['administrador_logistico', 'supervisor_terminal', 'agente_punto_venta', 'operador_despacho', 'almacenista', 'auditor_logistico'] as $role) {
            $this->assertTrue(Role::where('name', $role)->exists(), "Missing role $role");
        }
    }

    public function test_role_permission_matrix_is_applied(): void
    {
        $access = app(LogisticsAccess::class);
        // repartidor gets lastmile.manage
        $role = Role::findByName('repartidor');
        $this->assertTrue($role->hasPermissionTo('logistics.lastmile.manage'));
        // auditor gets reports.export and no manage
        $auditor = Role::findByName('auditor_logistico');
        $this->assertTrue($auditor->hasPermissionTo('logistics.reports.export'));
        $this->assertFalse($auditor->hasPermissionTo('logistics.dispatch.manage'));
    }
}
