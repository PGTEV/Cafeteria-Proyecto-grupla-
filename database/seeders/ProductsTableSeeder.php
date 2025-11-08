<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Mapeo para renombrar placeholders existentes (mantiene el id)
        $renamePlaceholders = [
            'Producto-10' => ['name' => 'Latte',       'price' => 2.80, 'cost' => 1.00],
            'Producto-3'  => ['name' => 'Croissant',   'price' => 3.75, 'cost' => 1.20],
            'Producto-11' => ['name' => 'Muffin',      'price' => 3.00, 'cost' => 0.90],
            'Producto-8'  => ['name' => 'Sándwich',    'price' => 3.50, 'cost' => 1.50],
            'Producto-12' => ['name' => 'Pan de Queso','price' => 3.25, 'cost' => 1.00],
        ];

        foreach ($renamePlaceholders as $oldName => $newData) {
            $product = Product::where('name', $oldName)->first();
            if ($product) {
                $product->update([
                    'name' => $newData['name'],
                    'price' => $newData['price'],
                    'cost' => $newData['cost'],
                    'description' => $product->description ?? ($newData['name'] . ' - descripción por defecto'),
                    'updated_at' => now(),
                ]);
                $this->command->info("Placeholder renombrado: {$oldName} -> {$newData['name']} (id {$product->id})");
            }
        }

        // 2) Lista canónica de productos que queremos garantizar en la BDD
        $products = [
            [
                'name' => 'Espresso',
                'description' => 'Café espresso puro y fuerte',
                'price' => 2.50,
                'cost' => 0.70,
                'stock' => 150,
                'min_stock' => 20,
                'unit' => 'unidad',
                'category' => 'Bebidas',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => 1,
            ],
            [
                'name' => 'Latte',
                'description' => 'Café latte con leche espumosa',
                'price' => 2.80,
                'cost' => 1.00,
                'stock' => 100,
                'min_stock' => 10,
                'unit' => 'unidad',
                'category' => 'Bebidas',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => null,
            ],
            [
                'name' => 'Croissant',
                'description' => 'Croissant mantecoso recién horneado',
                'price' => 3.75,
                'cost' => 1.20,
                'stock' => 80,
                'min_stock' => 10,
                'unit' => 'unidad',
                'category' => 'Repostería',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => null,
            ],
            [
                'name' => 'Muffin',
                'description' => 'Muffin tradicional',
                'price' => 3.00,
                'cost' => 0.90,
                'stock' => 80,
                'min_stock' => 10,
                'unit' => 'unidad',
                'category' => 'Repostería',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => null,
            ],
            [
                'name' => 'Sándwich',
                'description' => 'Sándwich sencillo para llevar',
                'price' => 3.50,
                'cost' => 1.50,
                'stock' => 60,
                'min_stock' => 10,
                'unit' => 'unidad',
                'category' => 'Comida',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => null,
            ],
            [
                'name' => 'Pan de Queso',
                'description' => 'Pan de queso artesanal',
                'price' => 3.25,
                'cost' => 1.00,
                'stock' => 60,
                'min_stock' => 10,
                'unit' => 'unidad',
                'category' => 'Repostería',
                'available' => 1,
                'featured' => 0,
                'supplier_id' => null,
            ],
        ];

        // 3) Insertar/actualizar de forma idempotente
        foreach ($products as $p) {
            Product::updateOrCreate(
                ['name' => $p['name']],
                array_merge($p, [
                    'ingredients' => $p['ingredients'] ?? null,
                    'image' => $p['image'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
            $this->command->info("Producto garantizado: {$p['name']}");
        }
    }
}
