<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    use WithoutModelEvents;


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            $this->call([
                CarrierSeeder::class,
            ]);
            RolesAndUsersSeeder::class,
            ShipmentSeeder::class, // si quieres cargar envíos demo
        ]);
    }

}
