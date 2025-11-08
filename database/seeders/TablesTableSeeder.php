<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Table;

class TablesTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['name' => 'Mesa 1', 'capacity' => 2, 'location' => 'Terraza'],
            ['name' => 'Mesa 2', 'capacity' => 2, 'location' => 'Terraza'],
            ['name' => 'Mesa 3', 'capacity' => 4, 'location' => 'Interior'],
            ['name' => 'Mesa 4', 'capacity' => 4, 'location' => 'Interior'],
            ['name' => 'Mesa 5', 'capacity' => 6, 'location' => 'Interior'],
            ['name' => 'Mesa 6', 'capacity' => 6, 'location' => 'Interior'],
            ['name' => 'Mesa 7', 'capacity' => 8, 'location' => 'Sala Privada'],
            ['name' => 'Mesa 8', 'capacity' => 8, 'location' => 'Sala Privada'],
        ];

        foreach ($tables as $table) {
            Table::create($table);
        }
    }
}