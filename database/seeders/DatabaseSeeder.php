<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'admin@hotelemperador.test'],
            [
                'name' => 'Administrador General',
                'password' => Hash::make('Temporal_2026!_Cambiar'),
                'role' => 'administrador',
            ]
        );

        User::updateOrCreate(
            ['email' => 'recepcion@hotelemperador.test'],
            [
                'name' => 'Recepción Principal',
                'password' => Hash::make('Temporal_2026!_Cambiar'),
                'role' => 'recepcionista',
            ]
        );

        $habitaciones = [
            ['number' => '101', 'floor' => 1, 'type' => 'Simple', 'price_per_night' => 70.00, 'status' => 'disponible'],
            ['number' => '102', 'floor' => 1, 'type' => 'Doble', 'price_per_night' => 110.00, 'status' => 'disponible'],
            ['number' => '103', 'floor' => 1, 'type' => 'Matrimonial', 'price_per_night' => 120.00, 'status' => 'limpieza'],
            ['number' => '201', 'floor' => 2, 'type' => 'Matrimonial', 'price_per_night' => 130.00, 'status' => 'disponible'],
            ['number' => '202', 'floor' => 2, 'type' => 'Suite Emperador', 'price_per_night' => 220.00, 'status' => 'disponible'],
        ];

        foreach ($habitaciones as $hab) {
            Room::updateOrCreate(['number' => $hab['number']], $hab);
        }
    }
}