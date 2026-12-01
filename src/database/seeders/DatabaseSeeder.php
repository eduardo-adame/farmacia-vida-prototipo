<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('usuario')->insertOrIgnore([
            ['nombre_completo' => 'Carlos Mendoza', 'username' => 'dueno', 'password_hash' => Hash::make('dueno1234'), 'rol' => 'dueno', 'estado' => 'activo', 'created_at' => now()],
            ['nombre_completo' => 'Ana Ruiz', 'username' => 'vendedor', 'password_hash' => Hash::make('vendedor1234'), 'rol' => 'vendedor', 'estado' => 'activo', 'created_at' => now()],
            ['nombre_completo' => 'Dr. Roberto Silva', 'username' => 'medico', 'password_hash' => Hash::make('medico1234'), 'rol' => 'medico', 'estado' => 'activo', 'created_at' => now()],
        ]);
    }
}
