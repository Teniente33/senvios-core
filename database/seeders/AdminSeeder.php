<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            [
                'email' => 'admin@senvios.com'
            ],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password123')
            ]
        );

        $user->assignRole('Super Admin');
    }
}
