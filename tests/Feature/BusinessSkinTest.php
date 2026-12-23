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

    public function test_appearance_routes_are_404_for_super_admin_when_flag_is_off(): void
    {
        config(['senvios.features.business_skin' => false]);

        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($admin)->get('/admin/apariencia')->assertNotFound();
    }
}
