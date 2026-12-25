<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalanceException;
use App\Http\Requests\Shipments\StoreShipmentRequest;
use App\Models\CarrierAccount;
use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserPackage;
use App\Services\Carriers\SkydropxService;
use App\Services\Postal\PostalCodeService;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Shipment::query();

        if (! $user->hasRole('super_admin')) {
            $query->where('user_id', $user->id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%' . $search . '%')
                  ->orWhere('sender_name', 'like', '%' . $search . '%')
                  ->orWhere('receiver_name', 'like', '%' . $search . '%');
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($carrier = $request->input('carrier')) {
            $query->where('service_name', 'like', '%' . $carrier . '%');
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $sort = $request->input('sort', 'created_at');
        $dir = $request->input('dir', 'desc');
        if (! in_array($sort, ['tracking_number', 'created_at', 'service_price', 'status'], true)) {
            $sort = 'created_at';
        }
        if (! in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'desc';
        }
        $query->orderBy($sort, $dir);

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $carriers = Shipment::query();
        if (! $user->hasRole('super_admin')) {
            $carriers->where('user_id', $user->id);
        }
        $carriers = $carriers->select('service_name')->distinct()->pluck('service_name')->filter()->values();

        $statusCounts = (clone $query)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $statusCounts->sum();

        $kpis = [
            'total' => $total,
            'guides' => $total,
            'pending_pickup' => (int) ($statusCounts['pending'] ?? 0),
            'in_transit' => (int) ($statusCounts['in_transit'] ?? 0),
            'out_for_delivery' => (int) ($statusCounts['out_for_delivery'] ?? 0),
            'delivered' => (int) ($statusCounts['delivered'] ?? 0),
            'incidents' => (clone $query)->whereHas('incidents')->count(),
        ];

        $shipments = $query->paginate($perPage)->withQueryString();

        return view('shipments.index', compact('shipments', 'carriers', 'kpis'));
    }

    public function export(Request $request)
    {
        $user = $request->user();
        $query = Shipment::query();

        if (! $user->hasRole('super_admin')) {
            $query->where('user_id', $user->id);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', '%' . $search . '%')
                  ->orWhere('sender_name', 'like', '%' . $search . '%')
                  ->orWhere('receiver_name', 'like', '%' . $search . '%');
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($carrier = $request->input('carrier')) {
            $query->where('service_name', 'like', '%' . $carrier . '%');
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $shipments = $query->latest()->get();

        $filename = 'envios_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($shipments) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Guía', 'Remitente', 'Destinatario', 'Servicio', 'Precio', 'Estado', 'Fecha']);
            foreach ($shipments as $s) {
                fputcsv($out, [
                    $s->tracking_number,
                    $s->sender_name,
                    $s->receiver_name,
                    $s->service_name,
                    $s->service_price !== null ? number_format((float) $s->service_price, 2) : '',
                    $s->status,
                    $s->created_at?->format('d/m/Y H:i'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create(Request $request)
    {
        $user = $request->user();

        $addresses = UserAddress::where('user_id', $user->id)->latest()->get();
        $packages = UserPackage::where('user_id', $user->id)->latest()->get();

        // Cualquier dirección guardada se puede usar como origen o destino.
        $senderAddresses = $addresses->sortBy(fn ($a) => $a->type === 'sender' ? 0 : 1)->values();
        $receiverAddresses = $addresses->sortBy(fn ($a) => $a->type === 'receiver' ? 0 : 1)->values();

        $quoteNumber = (string) old('quote_number', $request->query('quote', ''));
        $quote = $quoteNumber !== ''
            ? Quote::where('quote_number', $quoteNumber)
                ->where('user_id', $user->id)
                ->where('status', 'calculated')
                ->first()
            : null;

        $quoteOptions = $quote?->carrier_response ?? [];
        $selectedCarrier = old('service_carrier', $request->query('carrier'));
        $selectedService = old('service_name', $request->query('service'));
        $selectedPrice = old('service_price', $request->query('price'));

        $shipmentType = (string) old('shipment_type', $request->query('shipment_type', ''));

        if (! in_array($shipmentType, ['nacional', 'internacional'], true)) {
            $senderCountry = strtoupper((string) old('sender_country', $request->query('sender_country', 'MX')));
            $receiverCountry = strtoupper((string) old('receiver_country', $request->query('receiver_country', 'MX')));
            $shipmentType = $senderCountry !== $receiverCountry ? 'internacional' : 'nacional';
        }

        $deliveryType = (string) old('receiver_delivery_type', $request->query('delivery_type', 'domicilio'));

        if (! in_array($deliveryType, ['domicilio', 'sucursal'], true)) {
            $deliveryType = 'domicilio';
        }

        if ($selectedPrice === null && $selectedCarrier && $selectedService) {
            foreach ($quoteOptions as $option) {
                if (($option['carrier'] ?? null) === $selectedCarrier && ($option['service'] ?? null) === $selectedService) {
                    $selectedPrice = $option['price'] ?? null;
                    break;
                }
            }
        }

        return view('shipments.create', compact(
            'senderAddresses',
            'receiverAddresses',
            'packages',
            'quoteOptions',
            'selectedCarrier',
            'selectedService',
            'selectedPrice',
            'shipmentType',
            'deliveryType'
        ));
    }

    public function store(StoreShipmentRequest $request, WalletService $wallets)
    {
        $data = $request->validated();
        $user = $request->user();

        $quote = $this->resolveQuoteForShipment(
            $user,
            (string) ($data['quote_number'] ?? ''),
            (string) ($data['service_carrier'] ?? ''),
            (string) ($data['service_name'] ?? '')
        );

        if (! $quote) {
            return back()->withInput()->withErrors([
                'quote_number' => 'La cotización no existe o no te pertenece. Vuelve a cotizar.',
            ]);
        }

        $chosen = $this->findServiceInQuote(
            $quote,
            (string) ($data['service_carrier'] ?? ''),
            (string) ($data['service_name'] ?? '')
        );

        if (! $chosen) {
            return back()->withInput()->withErrors([
                'service_name' => 'El servicio elegido no está en la cotización. Vuelve a cotizar.',
            ]);
        }

        $data['user_id'] = $user->id;
        $data['quote_id'] = $quote->id;
        $data['service_name'] = $chosen['carrier'].' - '.$chosen['service'];
        $data['service_price'] = (float) $chosen['price'];
        $data['insured'] = $request->boolean('insured');

        unset($data['quote_number'], $data['service_carrier'], $data['shipment_type']);

        $data['tracking_number'] = $this->generateTrackingNumber();
        $data['status'] = 'pending';

        $controlFields = [
            'save_sender', 'update_sender', 'sender_address_id',
            'save_receiver', 'update_receiver', 'receiver_address_id',
            'save_package', 'update_package', 'package_id',
        ];

        $shipmentData = collect($data)->except($controlFields)->all();
        $price = (float) $shipmentData['service_price'];

        // Si el servicio viene de Skydropx, crea el envío en su API antes de
        // guardar y cobrar. Si falla, no se crea nada ni se debita saldo.
        if ($this->isSkydropxQuoteOption($chosen)) {
            try {
                $skydropx = $this->createSkydropxShipment($chosen, $shipmentData);
            } catch (\Throwable $e) {
                logger()->error('Skydropx no pudo crear el envío: '.$e->getMessage());

                return back()->withInput()->withErrors([
                    'service_name' => 'Skydropx no pudo crear el envío: '.$e->getMessage(),
                ]);
            }

            $shipmentData['provider_shipment_id'] = ($skydropx['id'] ?? '') !== '' ? $skydropx['id'] : null;
            $shipmentData['master_tracking_number'] = $skydropx['master_tracking_number'] ?? null;
            $shipmentData['label_url'] = $skydropx['label_url'] ?? null;
            $shipmentData['tracking_url'] = $skydropx['tracking_url_provider'] ?? null;

            if (! empty($skydropx['tracking_number'])) {
                $shipmentData['tracking_number'] = $skydropx['tracking_number'];
            }
        }

        try {
            $shipment = DB::transaction(function () use ($shipmentData, $price, $data, $request, $wallets, $user) {
                $shipment = Shipment::create($shipmentData);

                $shipment->events()->create([
                    'status' => 'pending',
                    'description' => 'Envío creado. Guía generada y pendiente de recolección.',
                    'location' => trim(($shipment->sender_city ?? '').' '.($shipment->sender_state ?? '')) ?: null,
                    'event_date' => now(),
                ]);

                if ($price > 0) {
                    $wallets->debit(
                        $request->user(),
                        $price,
                        'Envío '.$shipment->tracking_number.($shipment->service_name ? ' · '.$shipment->service_name : ''),
                        ['shipment_id' => $shipment->id, 'tracking_number' => $shipment->tracking_number],
                        $shipment->id
                    );
                }

                if (($data['save_sender'] ?? false) || ($data['update_sender'] ?? false)) {
                    $this->saveAddress($user, 'sender', $shipmentData, (bool) ($data['update_sender'] ?? false), $data['sender_address_id'] ?? null);
                }

                if (($data['save_receiver'] ?? false) || ($data['update_receiver'] ?? false)) {
                    $this->saveAddress($user, 'receiver', $shipmentData, (bool) ($data['update_receiver'] ?? false), $data['receiver_address_id'] ?? null);
                }

                if (($data['save_package'] ?? false) || ($data['update_package'] ?? false)) {
                    $this->savePackage($user, $shipmentData, (bool) ($data['update_package'] ?? false), $data['package_id'] ?? null);
                }

                return $shipment;
            });
        } catch (InsufficientBalanceException $e) {
            return back()->withInput()->withErrors([
                'saldo' => 'Saldo insuficiente: necesitas $'.number_format($e->required, 2).' MXN y tienes $'.number_format($e->available, 2).' MXN. Recarga tu saldo para crear el envío.',
            ]);
        }

        return redirect()->route('shipments.show', $shipment);
    }

    public function show(Request $request, Shipment $shipment)
    {
        $user = $request->user();

        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $shipment->load('events', 'quote');

        return view('shipments.show', compact('shipment'));
    }

    /**
     * Guarda o actualiza una dirección del usuario (remitente o destinatario).
     */
    protected function saveAddress(User $user, string $type, array $data, bool $update, $addressId): void
    {
        $attributes = [
            'type' => $type,
            'name' => (string) ($data["{$type}_name"] ?? ''),
            'company' => $data["{$type}_company"] ?? null,
            'phone' => $data["{$type}_phone"] ?? null,
            'email' => $data["{$type}_email"] ?? null,
            'rfc' => $data["{$type}_rfc"] ?? null,
            'delivery_type' => $data["{$type}_delivery_type"] ?? 'domicilio',
            'country' => $data["{$type}_country"] ?? 'MX',
            'address' => $data["{$type}_address"] ?? null,
            'interior' => $data["{$type}_interior"] ?? null,
            'postal_code' => $data["{$type}_postal_code"] ?? null,
            'colony' => $data["{$type}_colony"] ?? null,
            'city' => $data["{$type}_city"] ?? null,
            'state' => $data["{$type}_state"] ?? null,
            'references' => $data["{$type}_references"] ?? null,
            'additional_info' => $data["{$type}_additional_info"] ?? null,
        ];

        if ($update && $addressId) {
            $address = UserAddress::where('user_id', $user->id)
                ->where('type', $type)
                ->find($addressId);

            if ($address) {
                $address->update($attributes);

                return;
            }
        }

        $existing = UserAddress::where('user_id', $user->id)
            ->where('type', $type)
            ->where('name', $attributes['name'])
            ->where('postal_code', $attributes['postal_code'])
            ->where('address', $attributes['address'])
            ->first();

        if ($existing) {
            $existing->update($attributes);

            return;
        }

        UserAddress::create($attributes + ['user_id' => $user->id]);
    }

    /**
     * Guarda o actualiza un paquete frecuente del usuario.
     */
    protected function savePackage(User $user, array $data, bool $update, $packageId): void
    {
        $name = trim((string) ($data['package_content'] ?? '')) ?: 'Paquete';

        $attributes = [
            'name' => Str::limit($name, 120, ''),
            'package_type' => $data['package_type'] ?? null,
            'content' => $data['package_content'] ?? null,
            'only_documents' => (bool) ($data['only_documents'] ?? false),
            'carta_porte_clave' => $data['carta_porte_clave'] ?? null,
            'hs_code' => $data['hs_code'] ?? null,
            'weight' => $data['weight'] ?? null,
            'length' => $data['length'] ?? null,
            'width' => $data['width'] ?? null,
            'height' => $data['height'] ?? null,
        ];

        if ($update && $packageId) {
            $package = UserPackage::where('user_id', $user->id)->find($packageId);

            if ($package) {
                $package->update($attributes);

                return;
            }
        }

        $existing = UserPackage::where('user_id', $user->id)
            ->where('name', $attributes['name'])
            ->first();

        if ($existing) {
            $existing->update($attributes);

            return;
        }

        UserPackage::create($attributes + ['user_id' => $user->id]);
    }

    /**
     * Indica si la opción elegida se cotizó por Skydropx.
     */
    protected function isSkydropxQuoteOption(array $option): bool
    {
        $metadata = $option['metadata'] ?? [];

        return ($metadata['quote_source'] ?? null) === 'skydropx'
            && ! empty($metadata['skydropx_rate_id']);
    }

    /**
     * Crea el envío en Skydropx con el rate_id y quotation_id de la cotización.
     */
    protected function createSkydropxShipment(array $option, array $shipmentData): array
    {
        $metadata = $option['metadata'] ?? [];
        $account = null;

        if (! empty($metadata['carrier_account_id'])) {
            $account = CarrierAccount::where('carrier', 'skydropx')->find((int) $metadata['carrier_account_id']);
        }

        $account ??= CarrierAccount::where('carrier', 'skydropx')->where('is_active', true)->first();

        if (! $account) {
            throw new \RuntimeException('No hay una cuenta Skydropx activa.');
        }

        $payload = $this->withResolvedPostalData($shipmentData);
        $payload['rate_id'] = (string) $metadata['skydropx_rate_id'];

        return (new SkydropxService($account))->createShipment($payload);
    }

    /**
     * Completa ciudad, estado y colonia con el código postal si el formulario no los trae.
     */
    protected function withResolvedPostalData(array $shipmentData): array
    {
        $postal = app(PostalCodeService::class);

        foreach (['sender', 'receiver'] as $prefix) {
            $zip = trim((string) ($shipmentData[$prefix.'_postal_code'] ?? ''));
            $country = strtoupper(trim((string) ($shipmentData[$prefix.'_country'] ?? 'MX'))) ?: 'MX';

            if ($zip === '' || (! blank($shipmentData[$prefix.'_city'] ?? null)
                && ! blank($shipmentData[$prefix.'_state'] ?? null)
                && ! blank($shipmentData[$prefix.'_colony'] ?? null))) {
                continue;
            }

            try {
                $lookup = $postal->lookup($zip, $country);
            } catch (\Throwable $e) {
                $lookup = null;
            }

            if (! is_array($lookup)) {
                continue;
            }

            if (blank($shipmentData[$prefix.'_state'] ?? null) && ! empty($lookup['state'])) {
                $shipmentData[$prefix.'_state'] = $lookup['state'];
            }

            if (blank($shipmentData[$prefix.'_city'] ?? null)) {
                $city = $lookup['city'] ?? $lookup['municipality'] ?? null;
                if (! empty($city)) {
                    $shipmentData[$prefix.'_city'] = $city;
                }
            }

            if (blank($shipmentData[$prefix.'_colony'] ?? null) && ! empty($lookup['colonies'][0])) {
                $shipmentData[$prefix.'_colony'] = $lookup['colonies'][0];
            }
        }

        return $shipmentData;
    }

    /**
     * Devuelve la cotización del usuario. Si no llega el folio (por ejemplo,
     * al enviar el formulario sin el parámetro en la URL), la busca por el
     * servicio elegido entre las cotizaciones calculadas más recientes.
     */
    protected function resolveQuoteForShipment(User $user, string $quoteNumber, string $carrier, string $service): ?Quote
    {
        $base = Quote::where('user_id', $user->id)->where('status', 'calculated');

        if (trim($quoteNumber) !== '') {
            return (clone $base)->where('quote_number', trim($quoteNumber))->first();
        }

        if (trim($carrier) === '' || trim($service) === '') {
            return null;
        }

        $quotes = (clone $base)->latest()->get();

        foreach ($quotes as $quote) {
            if ($this->findServiceInQuote($quote, $carrier, $service)) {
                return $quote;
            }
        }

        return null;
    }

    /**
     * Busca el servicio elegido dentro de los resultados guardados de la cotización.
     */
    protected function findServiceInQuote(Quote $quote, string $carrier, string $service): ?array
    {
        foreach (($quote->carrier_response ?? []) as $result) {
            if (($result['carrier'] ?? null) === $carrier && ($result['service'] ?? null) === $service) {
                return $result;
            }
        }

        return null;
    }

    protected function generateTrackingNumber(): string
    {
        do {
            $number = 'SNV'.strtoupper(Str::random(9));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }
}
