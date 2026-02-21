<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nombre' => 'Televisores'],
            ['nombre' => 'Celulares'],
            ['nombre' => 'Accesorios'],
        ];

        foreach ($data as $item) {
            \App\Models\Categoria::create($item);
        }
    }
}
