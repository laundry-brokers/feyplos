<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Roles
            'ver roles',
            'crear roles',
            'editar roles',
            'eliminar roles',

            // Usuarios
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
            'asignar roles',

            // Categoría de productos
            'ver categorías',
            'crear categorías',
            'editar categorías',
            'eliminar categorías',

            // Marcas
            'ver marcas',
            'crear marcas',
            'editar marcas',
            'eliminar marcas',

            // Productos
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',

            // Pedidos
            'ver pedidos',
            'crear pedidos',
            'editar pedidos',
            'eliminar pedidos',

            // Inventarios (futuro)
            'ver inventarios',
            'crear inventarios',
            'editar inventarios',
            'eliminar inventarios',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
