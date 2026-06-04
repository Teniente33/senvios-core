<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $shipments = [

            [
                'tracking_number' => 'SVX-20260602-0001',
                'carrier' => 'DHL',
                'service' => 'Express Worldwide',
                'sender_name' => 'Amazon México',
                'recipient_name' => 'Juan Pérez',
                'origin' => 'Cuernavaca, MOR',
                'destination' => 'Monterrey, NL',
                'status' => 'created',
                'cost' => 385.00,
                'estimated_delivery' => '2026-06-03'
            ],

            [
                'tracking_number' => 'SVX-20260602-0002',
                'carrier' => 'FedEx',
                'service' => 'International Priority',
                'sender_name' => 'Mercado Libre',
                'recipient_name' => 'María López',
                'origin' => 'CDMX',
                'destination' => 'Cancún, QROO',
                'status' => 'pickup_pending',
                'cost' => 450.00,
                'estimated_delivery' => '2026-06-04'
            ],

            [
                'tracking_number' => 'SVX-20260602-0003',
                'carrier' => 'UPS',
                'service' => 'Worldwide Saver',
                'sender_name' => 'Apple Store',
                'recipient_name' => 'Roberto Hernández',
                'origin' => 'Guadalajara, JAL',
                'destination' => 'Mérida, YUC',
                'status' => 'in_transit',
                'cost' => 699.00,
                'estimated_delivery' => '2026-06-05'
            ],

            [
                'tracking_number' => 'SVX-20260602-0004',
                'carrier' => 'Estafeta',
                'service' => 'Terrestre',
                'sender_name' => 'Liverpool',
                'recipient_name' => 'Laura Sánchez',
                'origin' => 'Puebla, PUE',
                'destination' => 'Toluca, EDOMEX',
                'status' => 'delivered',
                'cost' => 250.00,
                'estimated_delivery' => '2026-06-02'
            ],

            [
                'tracking_number' => 'SVX-20260602-0005',
                'carrier' => 'DHL',
                'service' => 'Express',
                'sender_name' => 'Samsung',
                'recipient_name' => 'Carlos García',
                'origin' => 'CDMX',
                'destination' => 'Tijuana, BC',
                'status' => 'incident',
                'cost' => 599.00,
                'estimated_delivery' => '2026-06-06'
            ],

            [
                'tracking_number' => 'SVX-20260602-0006',
                'carrier' => 'FedEx',
                'service' => 'Priority Overnight',
                'sender_name' => 'Dell',
                'recipient_name' => 'Ana Torres',
                'origin' => 'Monterrey',
                'destination' => 'Querétaro',
                'status' => 'customs',
                'cost' => 890.00,
                'estimated_delivery' => '2026-06-07'
            ],

            [
                'tracking_number' => 'SVX-20260602-0007',
                'carrier' => '123Vuela',
                'service' => 'Carga Aérea',
                'sender_name' => 'Grupo Bimbo',
                'recipient_name' => 'Centro Distribución Cancún',
                'origin' => 'Cuernavaca',
                'destination' => 'Cancún',
                'status' => 'in_route',
                'cost' => 1450.00,
                'estimated_delivery' => '2026-06-03'
            ],

            [
                'tracking_number' => 'SVX-20260602-0008',
                'carrier' => 'Copa Cargo',
                'service' => 'Carga Internacional',
                'sender_name' => 'Aduana Panamá',
                'recipient_name' => 'Importadora México',
                'origin' => 'Panamá',
                'destination' => 'CDMX',
                'status' => 'customs',
                'cost' => 2450.00,
                'estimated_delivery' => '2026-06-08'
            ],

            [
                'tracking_number' => 'SVX-20260602-0009',
                'carrier' => 'UPS',
                'service' => 'Express',
                'sender_name' => 'Nike',
                'recipient_name' => 'José Castillo',
                'origin' => 'León',
                'destination' => 'Veracruz',
                'status' => 'returned',
                'cost' => 550.00,
                'estimated_delivery' => '2026-06-09'
            ],

            [
                'tracking_number' => 'SVX-20260602-0010',
                'carrier' => 'DHL',
                'service' => 'Worldwide',
                'sender_name' => 'HP',
                'recipient_name' => 'Luis Moreno',
                'origin' => 'CDMX',
                'destination' => 'Mérida',
                'status' => 'cancelled',
                'cost' => 0.00,
                'estimated_delivery' => null
            ],

        ];

        foreach ($shipments as $shipment) {
            DB::table('shipments')->insert([
                ...$shipment,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
