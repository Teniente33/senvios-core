<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // ROLES
        // =========================

        $roles = [
            'super_admin',
            'admin_empresa',
            'sucursal_admin',
            'operador',
            'cajero',
            'cliente',
            'repartidor',
            'partner'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role
            ]);
        }

        // =========================
        // SUPER ADMIN
        // =========================

        $superAdmin = User::firstOrCreate(
            [
                'email' => 'admin@senvios.com'
            ],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password123')
            ]
        );

        $superAdmin->assignRole('super_admin');

        // =========================
        // SUPER ADMIN (teniente3313)
        // =========================
        // Password comes from env (TENIENTE_ADMIN_PASSWORD) so it is never
        // committed to the repository. If the var is missing, this account is
        // skipped to avoid seeding a weak/shared default.

        $tenientePassword = env('TENIENTE_ADMIN_PASSWORD');

        if ($tenientePassword) {
            $superAdmin2 = User::firstOrCreate(
                [
                    'email' => 'teniente3313@gmail.com'
                ],
                [
                    'name' => 'Super Admin',
                    'password' => bcrypt($tenientePassword)
                ]
            );

            // Keep the password in sync with the env value on every seed run.
            $superAdmin2->password = bcrypt($tenientePassword);
            $superAdmin2->save();

            $superAdmin2->assignRole('super_admin');
        }

        // =========================
        // OPERADOR
        // =========================

        $operador = User::firstOrCreate(
            [
                'email' => 'operador@senvios.com'
            ],
            [
                'name' => 'Operador',
                'password' => bcrypt('password123')
            ]
        );

        $operador->assignRole('operador');

        // =========================
        // CLIENTE
        // =========================

        $cliente = User::firstOrCreate(
            [
                'email' => 'cliente@senvios.com'
            ],
            [
                'name' => 'Cliente Demo',
                'password' => bcrypt('password123')
            ]
        );

        $cliente->assignRole('cliente');

        // =========================
        // REPARTIDOR
        // =========================

        $repartidor = User::firstOrCreate(
            [
                'email' => 'repartidor@senvios.com'
            ],
            [
                'name' => 'Repartidor',
                'password' => bcrypt('password123')
            ]
        );

        $repartidor->assignRole('repartidor');

        // =========================
        // PARTNER
        // =========================

        $partner = User::firstOrCreate(
            [
                'email' => 'partner@senvios.com'
            ],
            [
                'name' => 'Partner',
                'password' => bcrypt('password123')
            ]
        );

        $partner->assignRole('partner');
    }
}
