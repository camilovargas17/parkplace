<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehiculosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('vehiculos')->insert([
            [
                'placa' => 'ABC123',
                'tipo' => 'carro',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'placa' => 'XYZ987',
                'tipo' => 'moto',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
