<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Datos de ejemplo 
        $dashboardData = [
            'salesToday' => 2540,
            'activeOrders' => 12,
            'weeklySales' => [
                'labels' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
                'data' => [450, 520, 480, 620, 780, 950, 1250]
            ],
            'lowInventory' => [
                ['product' => 'Café Colombia', 'stock' => '2kg', 'min' => '5kg'],
                ['product' => 'Leche Entera', 'stock' => '3L', 'min' => '10L'],
                ['product' => 'Azúcar', 'stock' => '1kg', 'min' => '3kg']
            ],
            'recentOrders' => [
                ['id' => '#001', 'table' => 'Mesa 2', 'items' => '2x Café, 1x Croissant', 'status' => 'Pendiente'],
                ['id' => '#002', 'table' => 'Mesa 5', 'items' => '3x Cappuccino, 2x Muffin', 'status' => 'Listo']
            ],
            'todayReservations' => [
                ['time' => '14:00', 'table' => 'Mesa 4', 'name' => 'Juan Pérez', 'people' => 4],
                ['time' => '15:30', 'table' => 'Mesa 6', 'name' => 'María García', 'people' => 2],
                ['time' => '19:00', 'table' => 'Mesa 8', 'name' => 'Carlos López', 'people' => 6]
            ]
        ];

        return view('dashboard', compact('dashboardData'));
    }
}