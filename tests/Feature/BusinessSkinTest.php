<?php

namespace Tests\Feature;

use App\Models\OrganizationSkin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BusinessSkinTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    }

    public function test_feature_flag_off_forces_classic_and_hides_appearance(): void
    {
        config(['senvios.features.business_skin' => false]);

        $user = User::factory()->create(['company' => 'Despacho Demo']);
        $user->forceFill(['skin' => 'business'])->save();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('skin-business', false)
            ->assertDontSee('css/senvios-business.css', false);

        $this->actingAs($user)->get('/cuenta/apariencia')->assertNotFound();
        $this->actingAs($user)->post('/cuenta/apariencia', ['skin' => 'business'])->assertNotFound();
    }

    public function test_business_skin_is_off_by_default_in_config(): void
    {
        $this->assertFalse((bool) config('senvios.features.business_skin'));
    }

    public function test_classic_is_default_when_flag_enabled_and_user_has_no_preference(): void
    {
        config(['senvios.features.business_skin' => true]);

        $user = User::factory()->create(['company' => null]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('data-skin="classic"', false)
            ->assertDontSee('skin-business', false)
            ->assertDontSee('css/senvios-business.css', false);
    }

    public function test_user_can_select_business_and_return_to_classic(): void
    {
        config(['senvios.features.business_skin' => true]);

        $user = User::factory()->create(['company' => null]);

        $this->actingAs($user)->get('/cuenta/apariencia')
            ->assertOk()
            ->assertSee('Senvios Classic')
            ->assertSee('Senvios Business');

        $this->actingAs($user)
            ->post('/cuenta/apariencia', ['skin' => 'business'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('business', $user->fresh()->skin);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('data-skin="business"', false)
            ->assertSee('skin-business', false)
            ->assertSee('css/senvios-business.css', false);

        $this->actingAs($user)
            ->post('/cuenta/apariencia', ['skin' => 'classic'])
            ->assertRedirect();

        $this->assertSame('classic', $user->fresh()->skin);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('skin-business', false);
    }

    public function test_user_inherits_organization_skin_and_can_override_it(): void
    {
        config(['senvios.features.business_skin' => true]);
        OrganizationSkin::create(['organization' => 'Despacho Norte', 'skin' => 'business']);

        $member = User::factory()->create(['company' => 'Despacho Norte']);
        $other = User::factory()->create(['company' => 'Otra Empresa']);

        $this->actingAs($member)->get('/dashboard')
            ->assertOk()
            ->assertSee('skin-business', false);

        $this->actingAs($other)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('skin-business', false);

        // El usuario puede sobrescribir la organización y volver a heredar
        $this->actingAs($member)->post('/cuenta/apariencia', ['skin' => 'classic'])->assertRedirect();
        $this->actingAs($member)->get('/dashboard')->assertDontSee('skin-business', false);

        $this->actingAs($member)->post('/cuenta/apariencia', ['skin' => 'inherit'])->assertRedirect();
        $this->assertNull($member->fresh()->skin);
        $this->actingAs($member)->get('/dashboard')->assertSee('skin-business', false);
    }

    public function test_only_super_admin_can_set_organization_skin(): void
    {
        config(['senvios.features.business_skin' => true]);

        $normal = User::factory()->create(['company' => 'Despacho Norte']);
        $admin = User::factory()->create(['company' => 'Despacho Norte']);
        $admin->assignRole('super_admin');

        $this->actingAs($normal)->get('/admin/apariencia')->assertForbidden();
        $this->actingAs($normal)->post('/admin/apariencia', [
            'organization' => 'Despacho Norte',
            'skin' => 'business',
        ])->assertForbidden();

        $this->actingAs($admin)->get('/admin/apariencia')
            ->assertOk()
            ->assertSee('Despacho Norte');

        $this->actingAs($admin)->post('/admin/apariencia', [
            'organization' => 'Despacho Norte',
            'skin' => 'business',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertSame('business', OrganizationSkin::where('organization', 'Despacho Norte')->value('skin'));

        $this->actingAs($normal)->get('/dashboard')->assertSee('skin-business', false);
        $this->actingAs($admin)->get('/dashboard')->assertSee('skin-business', false);
    }

    public function test_appearance_routes_are_404_for_super_admin_when_flag_is_off(): void
    {
        config(['senvios.features.business_skin' => false]);

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($admin)->get('/admin/apariencia')->assertNotFound();
    }
}
