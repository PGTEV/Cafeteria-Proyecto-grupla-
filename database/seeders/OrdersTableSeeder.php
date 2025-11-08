<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use Carbon\Carbon;

class OrdersTableSeeder extends Seeder
{
    public function run()
    {
        // Asegurarse de tener al menos 1 usuario
        $user = User::first();
        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Admin Seeder',
                'email' => 'admin@cafeteria.com',
                'password' => bcrypt('admin123'),
            ]);
            $this->command->info("Usuario creado por el seeder: {$user->email} (id: {$user->id})");
        }

        // Crear órdenes usando el user existente
        Order::create([
            'order_number' => 'ORD-001',
            'customer_name' => 'Cliente Mostrador 1',
            'status' => 'ready',
            'total' => 8.25,
            'user_id' => $user->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // ...otras órdenes
    }
}
