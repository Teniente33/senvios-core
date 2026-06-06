<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::insert([

            [

                'client_code' => 'CLI-0001',

                'person_type' => 'company',

                'business_name' => 'DOGS LOGISTICS SAS',

                'rfc' => 'DLS260601ABC',

                'email' => 'contacto@dogs.mx',

                'phone' => '7771234567',

                'client_type' => 'corporate',

                'status' => 'active',

                'current_balance' => 25000,

                'credit_limit' => 50000,

                'created_at' => now(),

                'updated_at' => now(),

            ],

            [

                'client_code' => 'CLI-0002',

                'person_type' => 'company',

                'business_name' => 'ATSI INTERNATIONAL',

                'rfc' => 'ATS260601ABC',

                'email' => 'contacto@atsi.mx',

                'phone' => '7772223344',

                'client_type' => 'partner',

                'status' => 'active',

                'current_balance' => 12000,

                'credit_limit' => 25000,

                'created_at' => now(),

                'updated_at' => now(),

            ],

            [

                'client_code' => 'CLI-0003',

                'person_type' => 'individual',

                'first_name' => 'Juan',

                'last_name' => 'Perez',

                'rfc' => 'PEPJ800101AA1',

                'email' => 'juan@gmail.com',

                'phone' => '7775557788',

                'client_type' => 'public',

                'status' => 'active',

                'current_balance' => 3500,

                'credit_limit' => 0,

                'created_at' => now(),

                'updated_at' => now(),

            ]

        ]);
    }
}$this->call([
    ClientSeeder::class,
]);
