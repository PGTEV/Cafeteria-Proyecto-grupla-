<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\User;

class InventoryMovementsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener usuarios por email
        $admin = User::where('email', 'admin@cafeteria.com')->first();
        $maria = User::where('email', 'maria@cafeteria.com')->first();

        if (! $admin || ! $maria) {
            $this->command->error('No se encontraron los usuarios necesarios. Corre primero UsersTableSeeder.');
            return;
        }

        // Movimientos referenciando productos por nombre
        $movements = [
            ['product_name' => 'Espresso',     'type' => 'entrada', 'quantity' => 200, 'reason' => 'Compra mensual de granos', 'user' => $admin, 'days_ago' => 5],
            ['product_name' => 'Latte',        'type' => 'entrada', 'quantity' => 150, 'reason' => 'Compra mensual de granos', 'user' => $admin, 'days_ago' => 5],
            ['product_name' => 'Pan de Queso', 'type' => 'entrada', 'quantity' => 40,  'reason' => 'Pedido diario de panadería', 'user' => $admin, 'days_ago' => 1],
            ['product_name' => 'Croissant',    'type' => 'entrada', 'quantity' => 30,  'reason' => 'Pedido diario de panadería', 'user' => $admin, 'days_ago' => 1],
            ['product_name' => 'Espresso',     'type' => 'salida',  'quantity' => 50,  'reason' => 'Ventas del día', 'user' => $maria, 'days_ago' => 2],
            ['product_name' => 'Muffin',       'type' => 'salida',  'quantity' => 35,  'reason' => 'Ventas del día', 'user' => $maria, 'days_ago' => 2],
        ];

        $rows = [];

        foreach ($movements as $m) {
            // buscar o crear producto
            $product = Product::firstOrCreate(
                ['name' => $m['product_name']],
                [
                    'description' => $m['product_name'] . ' (placeholder creado por seeder)',
                    'price' => 1.00,
                    'cost' => 0,
                    'stock' => 100,
                    'min_stock' => 0,
                    'unit' => 'unidad',
                    'category' => 'Varios',
                    'available' => 1,
                    'featured' => 0,
                    'supplier_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $movementDate = now()->subDays($m['days_ago']);

            $rows[] = [
                'product_id'    => $product->id,
                'type'          => $m['type'],
                'quantity'      => $m['quantity'],
                'reason'        => $m['reason'],
                'user_id'       => $m['user']->id,
                'movement_date' => $movementDate,
                'created_at'    => $movementDate,
                'updated_at'    => $movementDate,
            ];
        }

        if (! empty($rows)) {
            DB::table('inventory_movements')->insert($rows);
            $this->command->info('Inventory movements insertados: ' . count($rows));
        } else {
            $this->command->info('No hay movimientos de inventario para insertar.');
        }
    }
}
