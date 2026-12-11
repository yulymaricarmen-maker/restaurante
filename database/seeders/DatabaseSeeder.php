<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@lafamilia.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin1234'),
                'rol' => 'administrador',
                'activo' => true,
            ]
        );

        Producto::firstOrCreate(
            ['nombre' => 'POLLO FRITO'],
            [
                'categoria' => 'PLATO',
                'descripcion' => 'Plato inicial de muestra',
                'precio' => 7.00,
                'stock' => 10,
                'estado' => true,
            ]
        );
    }
}
