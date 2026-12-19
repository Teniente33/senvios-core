<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Services\Wallet\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.stp.mode', 'sandbox');
        config()->set('services.stp.webhook_secret', 'test-secret');
        config()->set('services.stp.clabe', null);
        config()->set('services.stp.min_recharge', 100);
        config()->set('services.stp.max_recharge', 100000);
    }

    protected function makeAdmin(): User
    {
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        return $admin;
    }

    public function test_authenticated_user_sees_wallet_with_balance_and_recharge_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/wallet')
            ->assertOk()
            ->assertSee('Mi saldo')
            ->assertSee('Recargar saldo')
            ->assertSee('$0.00');
    }

    public function test_user_can_create_spei_recharge_and_see_instructions(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/wallet/recharges', [
            'amount' => 500,
            'method' => 'spei',
        ]);

        $recharge = WalletRecharge::firstOrFail();

        $response->assertRedirect('/wallet/recharges/'.$recharge->id);
        $this->assertSame('pending', $recharge->status);
        $this->assertSame('spei', $recharge->method);
        $this->assertSame('500.00', $recharge->amount);
        $this->assertNotEmpty($recharge->clabe);
        $this->assertMatchesRegularExpression('/^\d{10}$/', $recharge->reference);

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id)
            ->assertOk()
            ->assertSee($recharge->clabe)
            ->assertSee($recharge->reference)
            ->assertSee('500.00');

        // Crear una recarga no genera movimientos ni saldo hasta que se paga.
        $this->assertDatabaseCount('wallet_transactions', 0);
        $this->assertSame('0.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_recharge_rejects_amount_out_of_range(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 50, 'method' => 'spei'])
            ->assertSessionHasErrors('amount');

        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500000, 'method' => 'spei'])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('wallet_recharges', 0);
    }

    public function test_user_cannot_see_or_simulate_another_users_recharge(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post('/wallet/recharges', ['amount' => 500, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $this->actingAs($other)->get('/wallet/recharges/'.$recharge->id)->assertForbidden();
        $this->actingAs($other)->get('/wallet/recharges/'.$recharge->id.'/status')->assertForbidden();
        $this->actingAs($other)->post('/wallet/recharges/'.$recharge->id.'/simulate')->assertForbidden();
    }

    public function test_recharge_rejects_unknown_method(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500, 'method' => 'bitcoin'])
            ->assertSessionHasErrors('method');

        $this->assertDatabaseCount('wallet_recharges', 0);
    }

    public function test_spei_assigns_account_and_clabe_per_wallet(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/wallet')
            ->assertOk()
            ->assertSee('Shipkraken SAPI DE CV')
            ->assertSee('SHI171108R23');

        $wallet = Wallet::where('user_id', $user->id)->firstOrFail();

        $this->assertMatchesRegularExpression('/^646180\d{12}$/', $wallet->stp_clabe);
        $this->assertMatchesRegularExpression('/^\d{10}$/', $wallet->stp_account_number);
    }

    public function test_oxxo_recharge_generates_reference_and_discounts_fee(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/wallet/recharges', [
            'amount' => 1000,
            'method' => 'oxxo',
        ]);

        $response->assertOk()
            ->assertJsonPath('method', 'oxxo')
            ->assertJsonPath('deposit', 1000)
            ->assertJsonPath('fee', 45.2)
            ->assertJsonPath('credits', 954.8);

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('oxxo', $recharge->method);
        $this->assertSame('954.80', $recharge->amount);
        $this->assertMatchesRegularExpression('/^\d{16}$/', $recharge->reference);
        $this->assertSame($recharge->reference, $recharge->oxxoData()['reference']);

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id)
            ->assertOk()
            ->assertSee($recharge->reference)
            ->assertSee('OXXO');
    }

    public function test_paypal_recharge_applies_fee_and_accepts_low_minimum(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/wallet/recharges', [
            'amount' => 10,
            'method' => 'paypal',
        ])->assertOk()->assertJsonPath('fee', 4.94)->assertJsonPath('credits', 5.06);
    }

    public function test_codi_recharge_creates_codi_order(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/wallet/recharges', [
            'amount' => 1000,
            'method' => 'codi',
        ]);

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('codi', $recharge->method);
        $this->assertTrue($recharge->isCodi());
        $this->assertNotEmpty($recharge->codiData());

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id)
            ->assertOk()
            ->assertSee('CoDi')
            ->assertSee($recharge->reference);
    }

    public function test_simulated_recharge_credits_wallet_only_once(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $this->actingAs($user)->post('/wallet/recharges/'.$recharge->id.'/simulate')
            ->assertRedirect('/wallet/recharges/'.$recharge->id);
        $this->actingAs($user)->post('/wallet/recharges/'.$recharge->id.'/simulate');

        $recharge->refresh();

        $this->assertSame('paid', $recharge->status);
        $this->assertNotNull($recharge->paid_at);
        $this->assertSame('500.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseCount('wallet_transactions', 1);
        $this->assertSame('500.00', WalletTransaction::firstOrFail()->balance_after);
        $this->assertSame('credit', WalletTransaction::firstOrFail()->type);

        $this->actingAs($user)->get('/wallet')->assertOk()->assertSee('$500.00');

        $this->actingAs($user)->getJson('/wallet/recharges/'.$recharge->id.'/status')
            ->assertOk()
            ->assertJsonPath('status', 'paid');
    }

    public function test_stp_webhook_credits_wallet_with_valid_signature(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 750, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $payload = json_encode([
            'referencia' => $recharge->reference,
            'estatus' => 'LIQUIDADO',
            'monto' => 750.00,
        ]);

        $signature = hash_hmac('sha256', $payload, 'test-secret');

        $this->call('POST', '/webhooks/stp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_STP_SIGNATURE' => $signature,
        ], $payload)->assertOk()->assertJsonPath('ok', true);

        $this->assertSame('paid', $recharge->fresh()->status);
        $this->assertSame('750.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'wallet_recharge_id' => $recharge->id,
            'type' => 'credit',
            'amount' => 750.00,
        ]);

        // Un segundo aviso del mismo pago no duplica el saldo.
        $this->call('POST', '/webhooks/stp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_STP_SIGNATURE' => $signature,
        ], $payload)->assertOk();

        $this->assertSame('750.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_stp_webhook_rejects_invalid_signature(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $this->postJson('/webhooks/stp', [
            'referencia' => $recharge->reference,
            'estatus' => 'LIQUIDADO',
            'monto' => 500,
        ], ['X-STP-Signature' => 'firma-mala'])->assertStatus(401);

        $this->assertSame('pending', $recharge->fresh()->status);
        $this->assertSame('0.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_webhook_rejects_lower_amount(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $payload = json_encode([
            'referencia' => $recharge->reference,
            'estatus' => 'LIQUIDADO',
            'monto' => 100,
        ]);
        $signature = hash_hmac('sha256', $payload, 'test-secret');

        $this->call('POST', '/webhooks/stp', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_STP_SIGNATURE' => $signature,
        ], $payload)->assertStatus(422);

        $this->assertSame('pending', $recharge->fresh()->status);
        $this->assertDatabaseCount('wallet_transactions', 0);
    }

    public function test_admin_can_confirm_recharge_and_credit_manual_balance(): void
    {
        $admin = $this->makeAdmin();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/wallet/recharges', ['amount' => 500, 'method' => 'spei']);
        $recharge = WalletRecharge::firstOrFail();

        $this->actingAs($admin)->get('/admin/wallet')
            ->assertOk()
            ->assertSee($recharge->recharge_number);

        $this->actingAs($admin)->post('/admin/wallet/recharges/'.$recharge->id.'/confirm')
            ->assertRedirect();

        $this->assertSame('paid', $recharge->fresh()->status);
        $this->assertSame('500.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);

        $this->actingAs($admin)->post('/admin/wallet/credit', [
            'user_id' => $user->id,
            'amount' => 300,
            'concept' => 'Transferencia conciliada',
        ])->assertRedirect();

        $this->assertSame('800.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'type' => 'credit',
            'amount' => 300.00,
            'balance_after' => 800.00,
        ]);
    }

    public function test_normal_user_cannot_access_admin_wallet(): void
    {
        $this->makeAdmin();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/wallet')->assertForbidden();
        $this->actingAs($user)->post('/admin/wallet/credit', [
            'user_id' => $user->id,
            'amount' => 100,
            'concept' => 'Abuso',
        ])->assertForbidden();
    }

    protected function quoteNumberFor(User $user): string
    {
        CarrierAccount::firstOrCreate(['name' => '123Vuela Principal'], ['carrier' => '123vuela', 'is_active' => true]);

        return $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 5,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 200,
        ])->assertOk()->json('quote_number');
    }

    public function test_shipment_creation_debits_wallet(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');
        $quoteNumber = $this->quoteNumberFor($user);

        $response = $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quoteNumber,
            'service_carrier' => '123Vuela Principal',
            'service_name' => 'Terrestre 48h',
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 3.5,
        ]);

        $shipment = Shipment::firstOrFail();

        $response->assertRedirect('/shipments/'.$shipment->id);
        $this->assertSame('320.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'shipment_id' => $shipment->id,
            'type' => 'debit',
            'amount' => 180.00,
            'balance_after' => 320.00,
        ]);
    }

    public function test_shipment_creation_is_blocked_with_insufficient_balance(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 50, 'Saldo inicial');
        $quoteNumber = $this->quoteNumberFor($user);

        $response = $this->actingAs($user)->from('/shipments/create')->post('/shipments', [
            'quote_number' => $quoteNumber,
            'service_carrier' => '123Vuela Principal',
            'service_name' => 'Terrestre 48h',
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 3.5,
        ]);

        $response->assertRedirect('/shipments/create');
        $response->assertSessionHasErrors('saldo');
        $this->assertDatabaseCount('shipments', 0);
        $this->assertSame('50.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);

        $this->actingAs($user)->get('/shipments/create')
            ->assertOk()
            ->assertSee('Saldo insuficiente');
    }
}
