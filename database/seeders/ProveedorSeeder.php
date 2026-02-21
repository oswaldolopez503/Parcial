<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nombre' => 'Distribuidora Central'],
            ['nombre' => 'Tech Importaciones'],
            ['nombre' => 'Global Electronics'],
        ];

        foreach ($data as $item) {
            \App\Models\Proveedor::create($item);
        }
    }
}
