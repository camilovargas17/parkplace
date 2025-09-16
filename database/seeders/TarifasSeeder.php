<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tarifas')->insert([
            [
                'tipo_vehiculo' => 'carro',
                'valor_hora' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo_vehiculo' => 'moto',
                'valor_hora' => 1500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
