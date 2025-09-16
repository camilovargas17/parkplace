<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('registros')->insert([
            [
                'vehiculo_id' => 1, // Carro
                'usuario_id' => 1,  // Admin
                'hora_entrada' => now()->subHours(3),
                'hora_salida' => now(),
                'total_pagar' => 4500, // 3 horas x tarifa (ejemplo)
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'vehiculo_id' => 2, // Moto
                'usuario_id' => 2,  // Operador
                'hora_entrada' => now()->subHours(2),
                'hora_salida' => now(),
                'total_pagar' => 3000, // 2 horas x tarifa (ejemplo)
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
