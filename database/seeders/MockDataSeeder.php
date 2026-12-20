<?php

namespace Database\Seeders;

use App\Models\ExtraCharge;
use App\Models\Pickup;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class MockDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'cliente@senvios.com')->first()
            ?? User::first();

        if (! $user) {
            return;
        }

        $shipmentsData = [
            ['tracking' => 'MX123456789', 'status' => 'delivered', 'sender' => 'Juan Pérez', 'receiver' => 'María López', 'service' => 'Estafeta Terrestre', 'price' => 185.50, 'weight' => 2.5],
            ['tracking' => 'MX987654321', 'status' => 'in_transit', 'sender' => 'Ana García', 'receiver' => 'Carlos Ruiz', 'service' => 'DHL Express', 'price' => 340.00, 'weight' => 1.2],
            ['tracking' => 'MX555666777', 'status' => 'created', 'sender' => 'Luis Torres', 'receiver' => 'Sofía Méndez', 'service' => 'FedEx Economy', 'price' => 275.00, 'weight' => 3.0],
            ['tracking' => 'MX111222333', 'status' => 'delivered', 'sender' => 'Pedro Gómez', 'receiver' => 'Laura Díaz', 'service' => 'Estafeta Express', 'price' => 420.00, 'weight' => 0.8],
            ['tracking' => 'MX444555666', 'status' => 'in_transit', 'sender' => 'Rosa Hernández', 'receiver' => 'Miguel Ángel', 'service' => 'DHL Worldwide', 'price' => 610.00, 'weight' => 4.5],
        ];

        $shipments = [];
        foreach ($shipmentsData as $data) {
            $shipment = Shipment::firstOrCreate(
                ['tracking_number' => $data['tracking']],
                [
                    'user_id' => $user->id,
                    'status' => $data['status'],
                    'sender_name' => $data['sender'],
                    'receiver_name' => $data['receiver'],
                    'service_name' => $data['service'],
                    'service_price' => $data['price'],
                    'weight' => $data['weight'],
                    'sender_city' => 'Cuernavaca',
                    'sender_state' => 'Morelos',
                    'sender_postal_code' => '62000',
                    'sender_country' => 'MX',
                    'receiver_city' => 'Cancún',
                    'receiver_state' => 'Quintana Roo',
                    'receiver_postal_code' => '77500',
                    'receiver_country' => 'MX',
                    'package_type' => 'caja',
                    'package_content' => 'Artículos varios',
                ]
            );
            $shipments[] = $shipment;
        }

        // Pickups
        foreach (array_slice($shipments, 0, 3) as $i => $shipment) {
            Pickup::firstOrCreate(
                ['shipment_id' => $shipment->id, 'user_id' => $user->id],
                [
                    'scheduled_date' => now()->addDays($i + 1)->toDateString(),
                    'preferred_time' => '10:00',
                    'address' => 'Av. Principal 123, Col. Centro, Cuernavaca, Morelos',
                    'packages' => 1,
                    'status' => 'scheduled',
                ]
            );
        }

        // Extra charges
        foreach (array_slice($shipments, 0, 4) as $i => $shipment) {
            ExtraCharge::firstOrCreate(
                ['shipment_id' => $shipment->id, 'user_id' => $user->id, 'concept' => 'Cargo extra demo ' . ($i + 1)],
                [
                    'amount' => [25.00, 40.00, 15.50, 60.00][$i],
                    'status' => 'pending',
                ]
            );
        }
    }
}
