<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'nombre' => 'Admin',
                'email' => 'admin@parkplace.com',
                'password' => Hash::make('12345678'),
                'rol' => 'administrador',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Operador',
                'email' => 'operador@parkplace.com',
                'password' => Hash::make('12345678'),
                'rol' => 'operador',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
