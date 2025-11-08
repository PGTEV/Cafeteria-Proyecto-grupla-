<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;

class OrderItemsTableSeeder extends Seeder
{
    public function run()
    {
        $orders = Order::all();

        // Si no hay órdenes, crea una de ejemplo vinculada a un usuario existente
        if ($orders->isEmpty()) {
            $this->command->info('No se encontraron órdenes; creando una orden de ejemplo...');
            $user = User::first() ?? User::factory()->create([
                'name' => 'Seeder User',
                'email' => 'seeder@cafeteria.com',
                'password' => bcrypt('secret123'),
            ]);

            $order = Order::create([
                'order_number' => 'ORD-000001',
                'customer_name' => 'Cliente Mostrador (Seeder)',
                'status' => 'ready',
                'total' => 0,
                'user_id' => $user->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            $orders = collect([$order]);
        }

        $products = Product::take(6)->get();
        if ($products->isEmpty()) {
            $this->command->warn('No hay productos disponibles. Ejecuta ProductsTableSeeder primero.');
            return;
        }

        foreach ($orders as $order) {
            $this->command->info("Insertando items para la orden: {$order->order_number} (id: {$order->id})");
            $total = 0;
            $itemsCount = rand(1, 3);
            for ($i = 0; $i < $itemsCount; $i++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $price = $product->price ?? $product->cost ?? 1;
                $subtotal = $price * $quantity;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    //'price'      => $price,
                    'unit_price' => $price, 
                    'subtotal'   => $subtotal,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                $total += $subtotal;
            }

            $order->update(['total' => $total]);
            $this->command->info("Total actualizado para orden {$order->order_number}: {$total}");
        }

        $this->command->info('OrderItemsTableSeeder finalizado.');
    }
}
