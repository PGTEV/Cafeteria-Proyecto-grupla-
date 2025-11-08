@extends('layouts.app')

@section('title', 'Control de Inventario')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Métricas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="metric-card metric-sales">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-16M5 8h14M5 12h14M5 16h14"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-amber-800">TOTAL PRODUCTOS</p>
                        <p class="text-2xl font-bold text-amber-900">{{ $totalProducts }}</p>
                    </div>
                </div>
            </div>

            <div class="metric-card metric-alerts">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-amber-800">STOCK BAJO</p>
                        <p class="text-2xl font-bold text-amber-900">{{ $lowStockCount }}</p>
                    </div>
                </div>
            </div>

            <div class="metric-card metric-orders">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-amber-800">SIN STOCK</p>
                        <p class="text-2xl font-bold text-amber-900">{{ $outOfStockCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Alertas de Stock Bajo -->
            <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-amber-900">ALERTAS DE STOCK BAJO</h3>
                    <a href="{{ route('inventory.reports.low-stock') }}" class="text-amber-600 hover:text-amber-800 text-sm">
                        Ver Reporte Completo
                    </a>
                </div>
                
                <div class="space-y-3">
                    @forelse($lowStockProducts as $product)
                    <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded">
                        <div class="flex items-center">
                            <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">⚠️</span>
                            <div>
                                <p class="font-medium text-amber-900">{{ $product->name }}</p>
                                <p class="text-sm text-amber-700">
                                    Stock: {{ $product->stock }} {{ $product->unit }} (Mín: {{ $product->min_stock }})
                                </p>
                            </div>
                        </div>
                        <span class="text-sm text-red-600 font-semibold">
                            {{ number_format(($product->stock / $product->min_stock) * 100, 0) }}%
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-amber-700">No hay productos con stock bajo</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Movimientos Recientes -->
            <div class="bg-cafe-claro border border-cafe rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-amber-900">MOVIMIENTOS RECIENTES</h3>
                    <div class="flex space-x-2">
                        <a href="{{ route('inventory.movements.history') }}" class="text-amber-600 hover:text-amber-800 text-sm">
                            Ver Historial
                        </a>
                        <a href="{{ route('inventory.movements.create') }}" class="bg-amber-600 text-white px-3 py-1 rounded text-sm hover:bg-amber-700">
                            Nuevo Movimiento
                        </a>
                    </div>
                </div>
                
                <div class="space-y-3">
                    @forelse($recentMovements as $movement)
                    <div class="flex items-center justify-between p-3 bg-cafe-medio rounded">
                        <div class="flex items-center">
                            @if($movement->type == 'entrada')
                                <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">📥</span>
                            @elseif($movement->type == 'salida')
                                <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">📤</span>
                            @else
                                <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">🔄</span>
                            @endif
                            <div>
                                <p class="font-medium text-amber-900">{{ $movement->product->name }}</p>
                                <p class="text-sm text-amber-700">
                                    {{ $movement->quantity }} {{ $movement->product->unit }} - 
                                    {{ $movement->reason }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-sm text-amber-700">
                                {{ $movement->movement_date->format('d/m H:i') }}
                            </span>
                            <span class="block text-xs text-amber-600">
                                {{ $movement->user->name }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-amber-700">No hay movimientos recientes</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="mt-8 bg-cafe-claro border border-cafe rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-amber-900 mb-4">ACCIONES RÁPIDAS</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('inventory.movements.create') }}" class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700">
                    <div class="text-2xl mb-2">📥</div>
                    <div class="font-semibold">Registrar Entrada</div>
                    <div class="text-sm opacity-90">Agregar stock</div>
                </a>
                
                <a href="{{ route('inventory.movements.create') }}?type=salida" class="bg-red-600 text-white p-4 rounded-lg text-center hover:bg-red-700">
                    <div class="text-2xl mb-2">📤</div>
                    <div class="font-semibold">Registrar Salida</div>
                    <div class="text-sm opacity-90">Reducir stock</div>
                </a>
                
                <a href="{{ route('inventory.reports.valuation') }}" class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700">
                    <div class="text-2xl mb-2">💰</div>
                    <div class="font-semibold">Valuación</div>
                    <div class="text-sm opacity-90">Ver valor del inventario</div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection