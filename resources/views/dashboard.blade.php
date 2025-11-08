@extends('layouts.app')

@section('title', 'Dashboard - Cafetería')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="metric-card metric-sales">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-800">VENTAS HOY</p>
                    <p class="text-2xl font-bold text-amber-900">$2,540</p>
                </div>
            </div>
        </div>

        <div class="metric-card metric-orders">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-800">PEDIDOS ACTIVOS</p>
                    <p class="text-2xl font-bold text-amber-900">12</p>
                </div>
            </div>
        </div>

        <div class="metric-card metric-reservations">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-800">RESERVAS HOY</p>
                    <p class="text-2xl font-bold text-amber-900">8</p>
                </div>
            </div>
        </div>

        <div class="metric-card metric-alerts">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-amber-800">ALERTAS</p>
                    <p class="text-2xl font-bold text-amber-900">3</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Sales Chart -->
        <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-amber-900">VENTAS DE LA SEMANA</h3>
            <div class="bg-white rounded-lg p-4">
                <canvas id="salesChart" height="200"></canvas>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-amber-900">PEDIDOS RECIENTES</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-cafe-medio rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">🛒</span>
                        <div>
                            <p class="font-medium text-amber-900">#001 - Mesa 2</p>
                            <p class="text-sm text-amber-700">2x Café, 1x Croissant</p>
                        </div>
                    </div>
                    <span class="status-badge status-pending">Pendiente</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-cafe-medio rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">🚗</span>
                        <div>
                            <p class="font-medium text-amber-900">#002 - Delivery</p>
                            <p class="text-sm text-amber-700">3x Cappuccino, 2x Muffin</p>
                        </div>
                    </div>
                    <span class="status-badge status-preparing">Preparando</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-cafe-medio rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">🛒</span>
                        <div>
                            <p class="font-medium text-amber-900">#003 - Mesa 5</p>
                            <p class="text-sm text-amber-700">1x Té, 1x Sándwich</p>
                        </div>
                    </div>
                    <span class="status-badge status-ready">Listo</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts and Reservations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Inventory -->
        <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-amber-900">INVENTARIO BAJO</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">⚠️</span>
                        <div>
                            <p class="font-medium text-amber-900">Café Colombia</p>
                            <p class="text-sm text-amber-700">Stock: 2kg (Mín: 5kg)</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">⚠️</span>
                        <div>
                            <p class="font-medium text-amber-900">Leche Entera</p>
                            <p class="text-sm text-amber-700">Stock: 3L (Mín: 10L)</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">⚠️</span>
                        <div>
                            <p class="font-medium text-amber-900">Azúcar</p>
                            <p class="text-sm text-amber-700">Stock: 1kg (Mín: 3kg)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Reservations -->
        <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-amber-900">RESERVAS DE HOY</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">🕐</span>
                        <div>
                            <p class="font-medium text-amber-900">14:00 - Mesa 4</p>
                            <p class="text-sm text-amber-700">Juan Pérez - 4 personas</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">🕒</span>
                        <div>
                            <p class="font-medium text-amber-900">15:30 - Mesa 6</p>
                            <p class="text-sm text-amber-700">María García - 2 personas</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded">
                    <div class="flex items-center">
                        <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">🕖</span>
                        <div>
                            <p class="font-medium text-amber-900">19:00 - Mesa 8</p>
                            <p class="text-sm text-amber-700">Carlos López - 6 personas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script del gráfico -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Datos de ejemplo para la semana
    const salesData = {
        labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
        datasets: [{
            label: 'Ventas ($)',
            data: [450, 520, 480, 620, 780, 950, 1250],
            backgroundColor: [
                'rgba(139, 90, 43, 0.7)',
                'rgba(139, 90, 43, 0.7)', 
                'rgba(139, 90, 43, 0.7)',
                'rgba(139, 90, 43, 0.7)',
                'rgba(139, 90, 43, 0.7)',
                'rgba(139, 90, 43, 0.7)',
                'rgba(180, 83, 9, 0.7)' // Color más oscuro para domingo
            ],
            borderColor: [
                'rgba(139, 90, 43, 1)',
                'rgba(139, 90, 43, 1)',
                'rgba(139, 90, 43, 1)',
                'rgba(139, 90, 43, 1)',
                'rgba(139, 90, 43, 1)',
                'rgba(139, 90, 43, 1)',
                'rgba(180, 83, 9, 1)'
            ],
            borderWidth: 1,
            borderRadius: 8,
            borderSkipped: false,
        }]
    };

    const config = {
        type: 'bar',
        data: salesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: '#92400E',
                        font: {
                            size: 12,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#8B5A2B',
                    borderWidth: 1,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(139, 90, 43, 0.1)'
                    },
                    ticks: {
                        color: '#92400E',
                        callback: function(value) {
                            return '$' + value;
                        }
                    },
                    title: {
                        display: true,
                        text: 'Monto en USD',
                        color: '#92400E',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#92400E',
                        font: {
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    };

    new Chart(ctx, config);
});
</script>
@endsection