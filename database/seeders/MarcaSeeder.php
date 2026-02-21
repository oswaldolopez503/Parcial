<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
    $data = [
        ['nombre' => 'Sony'],
        ['nombre' => 'Samsung'],
        ['nombre' => 'Apple'],
    ];
    foreach ($data as $item) {
        \App\Models\Marca::create($item);
    }
}
}
