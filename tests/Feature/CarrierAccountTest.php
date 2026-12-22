<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CarrierAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function makeAdmin(): User
    {
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        return $admin;
    }

    protected function quotePayload(): array
    {
        return [
            'shipment_type' => 'internacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'US',
            'destination_zip' => '77001',
            'weight' => 5,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 200,
        ];
    }

    public function test_admin_can_see_and_add_carrier_accounts(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/admin/carriers')
            ->assertOk()
            ->assertSee('Cuentas de paquetería');

        $this->actingAs($admin)->post('/admin/carriers', [
            'name' => 'DHL Home1',
            'carrier' => 'dhl',
            'api_key' => 'token-secreto-1234',
        ])->assertRedirect();

        $account = CarrierAccount::firstOrFail();

        $this->assertSame('DHL Home1', $account->name);
        $this->assertSame('dhl', $account->carrier);
        $this->assertTrue($account->is_active);
        $this->assertSame('token-secreto-1234', $account->api_key);
        $this->assertNotSame('token-secreto-1234', $account->getRawOriginal('api_key'));
        $this->assertArrayNotHasKey('api_key', $account->toArray());

        $this->actingAs($admin)->get('/admin/carriers')
            ->assertOk()
            ->assertSee('DHL Home1')
            ->assertSee('••••1234')
            ->assertDontSee('token-secreto-1234');
    }

    public function test_store_validates_name_and_known_carrier(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post('/admin/carriers', ['name' => '', 'carrier' => 'inexistente'])
            ->assertSessionHasErrors(['name', 'carrier']);

        $this->assertDatabaseCount('carrier_accounts', 0);
    }

    public function test_normal_user_cannot_manage_carrier_accounts(): void
    {
        $this->makeAdmin();
        $user = User::factory()->create();
        $account = CarrierAccount::create(['name' => 'FedEx', 'carrier' => 'fedex', 'is_active' => true]);

        $this->actingAs($user)->get('/admin/carriers')->assertForbidden();
        $this->actingAs($user)->post('/admin/carriers', ['name' => 'X', 'carrier' => 'dhl'])->assertForbidden();
        $this->actingAs($user)->put('/admin/carriers/'.$account->id, ['name' => 'X', 'carrier' => 'dhl'])->assertForbidden();
        $this->actingAs($user)->post('/admin/carriers/'.$account->id.'/toggle')->assertForbidden();
        $this->actingAs($user)->delete('/admin/carriers/'.$account->id)->assertForbidden();

        $this->assertDatabaseHas('carrier_accounts', ['id' => $account->id, 'is_active' => true]);
    }

    public function test_admin_can_toggle_and_delete_carrier_accounts(): void
    {
        $admin = $this->makeAdmin();
        $account = CarrierAccount::create(['name' => 'FedEx', 'carrier' => 'fedex', 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/carriers/'.$account->id.'/toggle')->assertRedirect();
        $this->assertFalse($account->fresh()->is_active);

        $this->actingAs($admin)->post('/admin/carriers/'.$account->id.'/toggle')->assertRedirect();
        $this->assertTrue($account->fresh()->is_active);

        $this->actingAs($admin)->delete('/admin/carriers/'.$account->id)->assertRedirect();
        $this->assertDatabaseCount('carrier_accounts', 0);
    }

    public function test_admin_can_update_carrier_account_and_keep_api_key_when_empty(): void
    {
        $admin = $this->makeAdmin();
        $account = CarrierAccount::create([
            'name' => 'DHL Home1',
            'carrier' => 'dhl',
            'api_key' => 'token-viejo-9999',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->put('/admin/carriers/'.$account->id, [
            'name' => 'DHL Home Principal',
            'carrier' => 'fedex',
            'api_key' => '',
        ])->assertRedirect(route('admin.carriers.index'));

        $account->refresh();
        $this->assertSame('DHL Home Principal', $account->name);
        $this->assertSame('fedex', $account->carrier);
        $this->assertSame('token-viejo-9999', $account->api_key);

        $this->actingAs($admin)->put('/admin/carriers/'.$account->id, [
            'name' => 'DHL Home Principal',
            'carrier' => 'fedex',
            'api_key' => 'token-nuevo-5555',
        ])->assertRedirect(route('admin.carriers.index'));

        $this->assertSame('token-nuevo-5555', $account->fresh()->api_key);

        $this->actingAs($admin)->put('/admin/carriers/'.$account->id, [
            'name' => '',
            'carrier' => 'inexistente',
        ])->assertSessionHasErrors(['name', 'carrier']);
    }

    public function test_quote_uses_all_active_accounts_and_returns_best_price_first(): void
    {
        $user = User::factory()->create();

        CarrierAccount::create(['name' => 'DHL Home1', 'carrier' => 'dhl', 'is_active' => true]);
        CarrierAccount::create(['name' => 'DHL Home2', 'carrier' => 'dhl', 'is_active' => true]);
        CarrierAccount::create(['name' => 'FedEx', 'carrier' => 'fedex', 'is_active' => true]);
        CarrierAccount::create(['name' => 'UPS Apagada', 'carrier' => 'ups', 'is_active' => false]);

        $response = $this->actingAs($user)->postJson('/quotes/calculate', $this->quotePayload());

        $response->assertOk()->assertJsonPath('success', true);

        $results = $response->json('results');
        $carriers = array_column($results, 'carrier');

        $this->assertContains('DHL Home1', $carriers);
        $this->assertContains('DHL Home2', $carriers);
        $this->assertContains('FedEx', $carriers);
        $this->assertNotContains('UPS Apagada', $carriers);

        $prices = array_column($results, 'price');
        $sorted = $prices;
        sort($sorted);
        $this->assertSame($sorted, $prices);

        $this->assertSame('DHL Home1', $results[0]['carrier']);
    }
}
