<?php

namespace App\Http\Requests\Shipments;

use App\Services\Customs\SatClaveProdServService;
use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_company' => ['nullable', 'string', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:50'],
            'sender_email' => ['nullable', 'email', 'max:255'],
            'sender_delivery_type' => ['nullable', 'string', 'max:50'],
            'sender_address' => ['nullable', 'string', 'max:255'],
            'sender_interior' => ['nullable', 'string', 'max:50'],
            'sender_colony' => ['nullable', 'string', 'max:255'],
            'sender_city' => ['nullable', 'string', 'max:255'],
            'sender_state' => ['nullable', 'string', 'max:255'],
            'sender_postal_code' => ['nullable', 'string', 'max:10'],
            'sender_country' => ['nullable', 'string', 'max:2'],
            'sender_references' => ['nullable', 'string', 'max:500'],
            'sender_rfc' => ['nullable', 'string', 'max:20'],
            'sender_additional_info' => ['nullable', 'string', 'max:500'],

            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_company' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:50'],
            'receiver_email' => ['nullable', 'email', 'max:255'],
            'receiver_delivery_type' => ['nullable', 'string', 'max:50'],
            'receiver_address' => ['nullable', 'string', 'max:255'],
            'receiver_interior' => ['nullable', 'string', 'max:50'],
            'receiver_colony' => ['nullable', 'string', 'max:255'],
            'receiver_city' => ['nullable', 'string', 'max:255'],
            'receiver_state' => ['nullable', 'string', 'max:255'],
            'receiver_postal_code' => ['nullable', 'string', 'max:10'],
            'receiver_country' => ['nullable', 'string', 'max:2'],
            'receiver_references' => ['nullable', 'string', 'max:500'],
            'receiver_rfc' => ['nullable', 'string', 'max:20'],
            'receiver_additional_info' => ['nullable', 'string', 'max:500'],

            'shipment_type' => ['nullable', 'in:nacional,internacional'],
            'receiver_delivery_type' => ['nullable', 'in:domicilio,sucursal'],
            'package_type' => ['nullable', 'string', 'max:50'],
            'package_content' => ['nullable', 'string', 'max:255', 'required_if:shipment_type,internacional'],
            'only_documents' => ['nullable', 'boolean'],
            'carta_porte_clave' => [
                'nullable',
                'string',
                'regex:/^\d{8}$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value && ! app(SatClaveProdServService::class)->exists((string) $value)) {
                        $fail('La clave de Carta Porte no existe en el catálogo vigente del SAT.');
                    }
                },
            ],
            'hs_code' => ['nullable', 'string', 'max:20', 'required_if:shipment_type,internacional'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'length' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'width' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'height' => ['nullable', 'numeric', 'min:1', 'max:270'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'insured' => ['nullable', 'boolean'],

            'save_sender' => ['nullable', 'boolean'],
            'update_sender' => ['nullable', 'boolean'],
            'sender_address_id' => ['nullable', 'integer'],
            'save_receiver' => ['nullable', 'boolean'],
            'update_receiver' => ['nullable', 'boolean'],
            'receiver_address_id' => ['nullable', 'integer'],
            'save_package' => ['nullable', 'boolean'],
            'update_package' => ['nullable', 'boolean'],
            'package_id' => ['nullable', 'integer'],

            'quote_number' => ['nullable', 'string', 'max:50'],
            'service_carrier' => ['nullable', 'string', 'max:255'],
            'service_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
