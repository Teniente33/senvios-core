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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
            ->assertSee('Wallet')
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

    public function test_paypal_recharge_creates_real_order_and_captures_on_return(): void
    {
        Cache::flush();
        config()->set('services.paypal.mode', 'sandbox');
        config()->set('services.paypal.client_id', 'pp-client');
        config()->set('services.paypal.client_secret', 'pp-secret');
        config()->set('services.paypal.webhook_id', 'wh-1');

        $user = User::factory()->create();

        Http::fake([
            'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok', 'expires_in' => 3600], 200),
            'api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'id' => 'ORDER-1',
                'status' => 'CREATED',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=ORDER-1']],
            ], 201),
            'api-m.sandbox.paypal.com/v2/checkout/orders/ORDER-1/capture' => Http::response([
                'id' => 'ORDER-1',
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'id' => 'CAP-1',
                        'status' => 'COMPLETED',
                        'amount' => ['currency_code' => 'MXN', 'value' => '1000.00'],
                    ]]],
                ]],
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 1000, 'method' => 'paypal'])
            ->assertOk()
            ->assertJsonPath('redirect_url', 'https://www.sandbox.paypal.com/checkoutnow?token=ORDER-1');

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('ORDER-1', data_get($recharge->provider_payload, 'paypal.order_id'));
        $this->assertSame('pending', $recharge->status);

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id.'?paypal=return&token=ORDER-1&PayerID=XYZ')
            ->assertOk()
            ->assertSee('Recarga confirmada');

        $recharge->refresh();

        $this->assertSame('paid', $recharge->status);
        $this->assertSame('965.16', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseCount('wallet_transactions', 1);
    }

    public function test_paypal_webhook_credits_captured_payment(): void
    {
        Cache::flush();
        config()->set('services.paypal.mode', 'sandbox');
        config()->set('services.paypal.client_id', 'pp-client');
        config()->set('services.paypal.client_secret', 'pp-secret');
        config()->set('services.paypal.webhook_id', 'wh-1');

        $user = User::factory()->create();

        Http::fake([
            'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok', 'expires_in' => 3600], 200),
            'api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'id' => 'ORDER-2',
                'status' => 'CREATED',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=ORDER-2']],
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 500, 'method' => 'paypal'])->assertOk();

        $recharge = WalletRecharge::firstOrFail();

        Http::fake([
            'api-m.sandbox.paypal.com/v1/notifications/verify-webhook-signature' => Http::response(['verification_status' => 'SUCCESS'], 200),
        ]);

        $headers = [
            'PAYPAL-AUTH-ALGO' => 'SHA256withRSA',
            'PAYPAL-CERT-URL' => 'https://api.sandbox.paypal.com/cert',
            'PAYPAL-TRANSMISSION-ID' => 'tx-1',
            'PAYPAL-TRANSMISSION-SIG' => 'sig',
            'PAYPAL-TRANSMISSION-TIME' => '2026-12-19T00:00:00Z',
        ];

        $this->postJson('/webhooks/paypal', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-2',
                'amount' => ['currency_code' => 'MXN', 'value' => '500.00'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'ORDER-2']],
            ],
        ], $headers)->assertOk()->assertJsonPath('ok', true);

        $this->assertSame('paid', $recharge->fresh()->status);
        $this->assertSame('480.26', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_mercadopago_checkout_creates_preference_and_webhook_credits(): void
    {
        config()->set('services.mercadopago.mode', 'sandbox');
        config()->set('services.mercadopago.access_token', 'mp-token');
        config()->set('services.mercadopago.public_key', 'mp-public');
        config()->set('services.mercadopago.webhook_secret', 'mp-secret');

        $user = User::factory()->create();

        Http::fake([
            'api.mercadopago.com/checkout/preferences' => Http::response([
                'id' => 'PREF-1',
                'init_point' => 'https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=PREF-1',
                'sandbox_init_point' => 'https://sandbox.mercadopago.com.mx/checkout/v1/redirect?pref_id=PREF-1',
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 1000, 'method' => 'mercadopago'])
            ->assertOk()
            ->assertJsonPath('redirect_url', 'https://sandbox.mercadopago.com.mx/checkout/v1/redirect?pref_id=PREF-1');

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('PREF-1', data_get($recharge->provider_payload, 'mercadopago.preference_id'));

        Http::fake([
            'api.mercadopago.com/v1/payments/555' => Http::response([
                'id' => 555,
                'status' => 'approved',
                'external_reference' => $recharge->recharge_number,
                'transaction_amount' => 1000,
            ], 200),
        ]);

        $ts = '1700000000';
        $v1 = hash_hmac('sha256', "id:555;request-id:req-1;ts:{$ts};", 'mp-secret');

        $this->postJson('/webhooks/mercadopago?data.id=555&type=payment', [
            'type' => 'payment',
            'action' => 'payment.updated',
            'data' => ['id' => '555'],
        ], [
            'x-signature' => "ts={$ts},v1={$v1}",
            'x-request-id' => 'req-1',
        ])->assertOk()->assertJsonPath('ok', true);

        $this->assertSame('paid', $recharge->fresh()->status);
        $this->assertSame('974.50', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_mercadopago_webhook_rejects_invalid_signature(): void
    {
        config()->set('services.mercadopago.mode', 'sandbox');
        config()->set('services.mercadopago.access_token', 'mp-token');
        config()->set('services.mercadopago.webhook_secret', 'mp-secret');

        $user = User::factory()->create();
        Http::fake([
            'api.mercadopago.com/checkout/preferences' => Http::response([
                'id' => 'PREF-1',
                'init_point' => 'https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=PREF-1',
                'sandbox_init_point' => 'https://sandbox.mercadopago.com.mx/checkout/v1/redirect?pref_id=PREF-1',
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 1000, 'method' => 'mercadopago'])->assertOk();

        $this->postJson('/webhooks/mercadopago?data.id=555&type=payment', [
            'type' => 'payment',
            'data' => ['id' => '555'],
        ], [
            'x-signature' => 'ts=1700000000,v1=firma-mala',
            'x-request-id' => 'req-1',
        ])->assertStatus(401);

        $this->assertSame('pending', WalletRecharge::firstOrFail()->status);
    }

    public function test_oxxo_real_recharge_creates_mercadopago_payment_and_credits_when_paid(): void
    {
        config()->set('services.mercadopago.mode', 'sandbox');
        config()->set('services.mercadopago.access_token', 'mp-token');
        config()->set('services.mercadopago.public_key', 'mp-public');

        $user = User::factory()->create();

        Http::fake([
            'api.mercadopago.com/v1/payments' => Http::response([
                'id' => 777,
                'status' => 'pending',
                'status_detail' => 'pending_waiting_payment',
                'payment_method_id' => 'oxxo',
                'transaction_amount' => 1000,
                'payment_method_reference_id' => '9876543210123456',
                'date_of_expiration' => '2026-12-25T23:59:59.000-06:00',
                'transaction_details' => [
                    'external_resource_url' => 'https://www.mercadopago.com.mx/payments/777/ticket',
                    'barcode' => ['content' => '1234567890123'],
                ],
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 1000, 'method' => 'oxxo'])
            ->assertOk()
            ->assertJsonPath('oxxo_reference', '9876543210123456')
            ->assertJsonPath('oxxo_url', 'https://www.mercadopago.com.mx/payments/777/ticket')
            ->assertJsonPath('fee', 45.2)
            ->assertJsonPath('credits', 954.8);

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('pending', $recharge->status);
        $this->assertSame('777', data_get($recharge->provider_payload, 'oxxo.payment_id'));
        $this->assertSame('9876543210123456', $recharge->reference);

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id)
            ->assertOk()
            ->assertSee('Abrir cupón OXXO')
            ->assertSee('9876543210123456');

        Http::fake([
            'api.mercadopago.com/v1/payments/777' => Http::response([
                'id' => 777,
                'status' => 'approved',
                'external_reference' => $recharge->recharge_number,
                'transaction_amount' => 1000,
                'payment_method_id' => 'oxxo',
            ], 200),
        ]);

        $this->actingAs($user)->getJson('/wallet/recharges/'.$recharge->id.'/status')
            ->assertOk()
            ->assertJsonPath('status', 'paid');

        $this->assertSame('954.80', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
    }

    public function test_card_recharge_charges_with_mercadopago_token_and_credits(): void
    {
        config()->set('services.mercadopago.mode', 'sandbox');
        config()->set('services.mercadopago.access_token', 'mp-token');
        config()->set('services.mercadopago.public_key', 'mp-public');

        $user = User::factory()->create();

        Http::fake([
            'api.mercadopago.com/v1/payments' => Http::response([
                'id' => 888,
                'status' => 'approved',
                'status_detail' => 'accredited',
                'payment_method_id' => 'visa',
                'transaction_amount' => 1000,
                'installments' => 1,
            ], 201),
        ]);

        $response = $this->actingAs($user)->postJson('/wallet/recharges', [
            'amount' => 1000,
            'method' => 'tarjeta',
            'token' => 'tok_123',
            'payment_method_id' => 'visa',
            'installments' => 1,
            'identification_type' => 'RFC',
            'identification_number' => 'ABC010101AAA',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', 'paid')
            ->assertJsonPath('credits', 974.5);

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('paid', $recharge->status);
        $this->assertNotNull($recharge->paid_at);
        $this->assertSame('888', data_get($recharge->provider_payload, 'tarjeta.payment_id'));
        $this->assertStringNotContainsString('tok_123', json_encode($recharge->provider_payload));
        $this->assertSame('974.50', Wallet::where('user_id', $user->id)->firstOrFail()->balance);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.mercadopago.com/v1/payments'
                && $request['token'] === 'tok_123'
                && $request['transaction_amount'] == 1000
                && $request['payer']['identification']['number'] === 'ABC010101AAA';
        });
    }

    public function test_rejected_card_payment_does_not_create_pending_recharge(): void
    {
        config()->set('services.mercadopago.mode', 'sandbox');
        config()->set('services.mercadopago.access_token', 'mp-token');

        $user = User::factory()->create();

        Http::fake([
            'api.mercadopago.com/v1/payments' => Http::response([
                'id' => 889,
                'status' => 'rejected',
                'status_detail' => 'cc_rejected_insufficient_amount',
                'payment_method_id' => 'visa',
            ], 201),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', [
            'amount' => 1000,
            'method' => 'tarjeta',
            'token' => 'tok_456',
            'payment_method_id' => 'visa',
            'installments' => 1,
        ])->assertStatus(422)->assertJsonPath('message', 'Fondos insuficientes en la tarjeta.');

        $this->assertDatabaseCount('wallet_recharges', 0);
        $this->assertDatabaseCount('wallet_transactions', 0);
    }

    public function test_stripe_checkout_creates_session_and_webhook_credits(): void
    {
        config()->set('services.stripe.secret', 'sk_test_123');
        config()->set('services.stripe.publishable', 'pk_test_123');
        config()->set('services.stripe.webhook_secret', 'whsec_test');
        config()->set('services.stripe.base_url', 'https://api.stripe.com');

        $user = User::factory()->create();

        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_1',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_1',
                'payment_status' => 'unpaid',
                'status' => 'open',
                'payment_intent' => 'pi_test_1',
            ], 200),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 1000, 'method' => 'stripe'])
            ->assertOk()
            ->assertJsonPath('method', 'stripe')
            ->assertJsonPath('deposit', 1000)
            ->assertJsonPath('fee', 39)
            ->assertJsonPath('credits', 961)
            ->assertJsonPath('redirect_url', 'https://checkout.stripe.com/c/pay/cs_test_1');

        $recharge = WalletRecharge::firstOrFail();

        $this->assertSame('stripe', $recharge->method);
        $this->assertSame('pending', $recharge->status);
        $this->assertSame('cs_test_1', data_get($recharge->provider_payload, 'stripe.session_id'));

        Http::assertSent(fn ($request) => $request->url() === 'https://api.stripe.com/v1/checkout/sessions'
            && $request->hasHeader('Authorization', 'Bearer sk_test_123')
            && $request['line_items'][0]['price_data']['unit_amount'] === 100000
            && $request['client_reference_id'] === $recharge->recharge_number);

        Http::fake([
            'api.stripe.com/v1/checkout/sessions/cs_test_1' => Http::response([
                'id' => 'cs_test_1',
                'status' => 'complete',
                'payment_status' => 'paid',
                'amount_total' => 100000,
                'currency' => 'mxn',
                'client_reference_id' => $recharge->recharge_number,
            ], 200),
        ]);

        $event = [
            'id' => 'evt_test_1',
            'type' => 'checkout.session.completed',
            'data' => ['object' => [
                'id' => 'cs_test_1',
                'client_reference_id' => $recharge->recharge_number,
                'payment_status' => 'paid',
            ]],
        ];
        $payload = json_encode($event);
        $ts = (string) time();
        $signature = hash_hmac('sha256', $ts.'.'.$payload, 'whsec_test');

        $this->call('POST', '/webhooks/stripe', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => 't='.$ts.',v1='.$signature,
        ], $payload)->assertOk()->assertJsonPath('ok', true);

        $this->assertSame('paid', $recharge->fresh()->status);
        $this->assertSame('961.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
        $this->assertDatabaseCount('wallet_transactions', 1);
    }

    public function test_stripe_webhook_rejects_invalid_signature(): void
    {
        config()->set('services.stripe.secret', 'sk_test_123');
        config()->set('services.stripe.webhook_secret', 'whsec_test');

        $this->postJson('/webhooks/stripe', [
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['id' => 'cs_test_1']],
        ], ['Stripe-Signature' => 't=1700000000,v1=firma-mala'])->assertStatus(401);

        $this->assertDatabaseCount('wallet_recharges', 0);
    }

    public function test_stripe_return_confirms_paid_session(): void
    {
        config()->set('services.stripe.secret', 'sk_test_123');
        config()->set('services.stripe.base_url', 'https://api.stripe.com');

        $user = User::factory()->create();

        Http::fake([
            'api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_2',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_2',
                'payment_status' => 'unpaid',
                'status' => 'open',
            ], 200),
        ]);

        $this->actingAs($user)->postJson('/wallet/recharges', ['amount' => 500, 'method' => 'stripe'])->assertOk();
        $recharge = WalletRecharge::firstOrFail();

        Http::fake([
            'api.stripe.com/v1/checkout/sessions/cs_test_2' => Http::response([
                'id' => 'cs_test_2',
                'status' => 'complete',
                'payment_status' => 'paid',
                'amount_total' => 50000,
                'currency' => 'mxn',
                'client_reference_id' => $recharge->recharge_number,
            ], 200),
        ]);

        $this->actingAs($user)->get('/wallet/recharges/'.$recharge->id.'?stripe=success&session_id=cs_test_2')
            ->assertOk()
            ->assertSee('Recarga confirmada');

        $recharge->refresh();

        $this->assertSame('paid', $recharge->status);
        $this->assertSame('479.00', Wallet::where('user_id', $user->id)->firstOrFail()->balance);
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
        CarrierAccount::firstOrCreate(['name' => 'Senvios Principal'], ['carrier' => 'senvios', 'is_active' => true]);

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
            'service_carrier' => 'Senvios Principal',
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
            'service_carrier' => 'Senvios Principal',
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
