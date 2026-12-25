<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Incident;

class Shipment extends Model
{
    protected $fillable = [
        'user_id',
        'quote_id',
        'tracking_number',
        'status',

        'sender_name',
        'sender_company',
        'sender_phone',
        'sender_email',
        'sender_delivery_type',
        'sender_address',
        'sender_interior',
        'sender_colony',
        'sender_city',
        'sender_state',
        'sender_postal_code',
        'sender_country',
        'sender_references',
        'sender_rfc',
        'sender_additional_info',

        'receiver_name',
        'receiver_company',
        'receiver_phone',
        'receiver_email',
        'receiver_delivery_type',
        'receiver_address',
        'receiver_interior',
        'receiver_colony',
        'receiver_city',
        'receiver_state',
        'receiver_postal_code',
        'receiver_country',
        'receiver_references',
        'receiver_rfc',
        'receiver_additional_info',

        'package_type',
        'package_content',
        'only_documents',
        'carta_porte_clave',
        'hs_code',
        'weight',
        'length',
        'width',
        'height',
        'declared_value',
        'insured',

        'service_name',
        'service_price',
        'provider_shipment_id',
        'master_tracking_number',
        'label_url',
        'tracking_url',
        'last_synced_at',
        'sync_error',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderByDesc('event_date');
    }

    protected $casts = [
        'last_synced_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    /**
     * Indica si el envío requiere carta porte:
     * transporte terrestre con Senvios o Pullman.
     */
    public function requiresCartaPorte(): bool
    {
        $service = (string) ($this->service_name ?? '');
        $lower = mb_strtolower($service);

        $carrierOk = str_contains($lower, 'senvios') || str_contains($lower, 'pullman');
        if (! $carrierOk) {
            return false;
        }

        $mode = null;
        if ($this->quote) {
            $carrier = null;
            $serviceName = null;
            if (preg_match('/^(.*?)\s*-\s*(.*)$/', $service, $matches)) {
                $carrier = trim($matches[1]);
                $serviceName = trim($matches[2]);
            }

            foreach (($this->quote->carrier_response ?? []) as $option) {
                if ($carrier !== null && $serviceName !== null
                    && ($option['carrier'] ?? null) === $carrier
                    && ($option['service'] ?? null) === $serviceName) {
                    $mode = $option['mode'] ?? null;
                    break;
                }
            }
        }

        if ($mode === null) {
            $mode = str_contains($lower, 'terrestre') ? 'Terrestre' : null;
        }

        return strcasecmp((string) $mode, 'Terrestre') === 0;
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * Indica si el envío usa la etiqueta adherible 4x6 propia (Senvios o Pullman).
     */
    public function usesOwnCarrierLabel(): bool
    {
        $service = mb_strtolower((string) ($this->service_name ?? ''));

        return str_contains($service, 'senvios') || str_contains($service, 'pullman');
    }
}
