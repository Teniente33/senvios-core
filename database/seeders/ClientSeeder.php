<?php
namespace Database\Seeders;

use App\Models\Address;
use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'client_type' => 'business',
                'legal_name' => 'Grupo Comercial del Centro SA de CV',
                'tax_id' => 'GCC240101AB1',
                'email' => 'facturacion@gcc.mx',
                'phone' => '7771234567',
            ],
            [
                'client_type' => 'individual',
                'legal_name' => 'María Fernanda López Ruiz',
                'tax_id' => 'LORM900101MX1',
                'email' => 'maria.lopez@example.com',
                'phone' => '5553332211',
            ],
            [
                'client_type' => 'business',
                'legal_name' => 'Importaciones Rápidas MX SA de CV',
                'tax_id' => 'IRM230515QW2',
                'email' => 'operaciones@importacionesrapidas.mx',
                'phone' => '5588887777',
            ],
            [
                'client_type' => 'business',
                'legal_name' => 'Distribuidora Logística Nacional SA de CV',
                'tax_id' => 'DLN220901RT8',
                'email' => 'logistica@dln.mx',
                'phone' => '8112345678',
            ],
            [
                'client_type' => 'individual',
                'legal_name' => 'Carlos Hernández Torres',
                'tax_id' => 'HETC850919AA9',
                'email' => 'carlos.ht@example.com',
                'phone' => '7779876543',
            ],
        ];

        foreach ($data as $item) {
            $client = Client::firstOrCreate(
                ['tax_id' => $item['tax_id']],
                array_merge($item, [
                    'company_id' => 1,
                    'status' => 'active',
                ])
            );

            if ($client->addresses()->count() === 0) {
                $address = Address::create([
                    'country_id' => 1,
                    'state_id' => 1,
                    'municipality_id' => 1,
                    'postal_code_id' => 1,
                    'neighborhood_id' => null,
                    'street' => fake()->streetName(),
                    'external_number' => fake()->buildingNumber(),
                    'internal_number' => null,
                    'references' => 'Dirección principal para operación logística y CFDI.',
                ]);

                $client->addresses()->attach($address->id, [
                    'label' => 'Fiscal',
                    'is_default' => true,
                ]);
            }

            if ($client->contacts()->count() === 0) {
                $client->contacts()->create([
                    'name' => fake()->name(),
                    'position' => 'Contacto principal',
                    'email' => $client->email,
                    'phone' => $client->phone,
                ]);
            }
        }
    }
}
