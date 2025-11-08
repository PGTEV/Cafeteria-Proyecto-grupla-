<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuppliersTableSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Café Superior S.A.',
                'contact_info' => 'Juan Pérez - juan@cafesuperior.com - Tel: 5551-2345',
                'address' => 'Av. del Café 123, Ciudad',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // ... (el resto de los proveedores del código anterior)
        ];

        foreach ($suppliers as $supplier) {
            // Verificar si el proveedor ya existe antes de insertar
            $existingSupplier = DB::table('suppliers')->where('name', $supplier['name'])->first();
            if (!$existingSupplier) {
                DB::table('suppliers')->insert($supplier);
            }
        }
    }
}