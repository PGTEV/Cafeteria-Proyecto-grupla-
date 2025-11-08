@extends('layouts.app')

@section('title', 'Reportes - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-semibold mb-8">Reportes y Análisis</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Reporte de Ventas -->
                    <a href="{{ route('reports.sales') }}" class="block group">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 hover:bg-blue-100 transition duration-200">
                            <div class="flex items-center mb-4">
                                <div class="p-3 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition duration-200">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-lg font-medium text-blue-800">Reporte de Ventas</h3>
                            </div>
                            <p class="text-blue-600">Análisis detallado de ventas, productos más vendidos y tendencias.</p>
                        </div>
                    </a>

                    <!-- Reporte Financiero -->
                    <a href="{{ route('reports.financial') }}" class="block group">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6 hover:bg-green-100 transition duration-200">
                            <div class="flex items-center mb-4">
                                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-200 transition duration-200">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-lg font-medium text-green-800">Reporte Financiero</h3>
                            </div>
                            <p class="text-green-600">Ingresos, costos, márgenes de ganancia y análisis por categoría.</p>
                        </div>
                    </a>

                    <!-- Reporte de Inventario -->
                    <a href="{{ route('reports.inventory') }}" class="block group">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 hover:bg-yellow-100 transition duration-200">
                            <div class="flex items-center mb-4">
                                <div class="p-3 bg-yellow-100 rounded-lg group-hover:bg-yellow-200 transition duration-200">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-lg font-medium text-yellow-800">Reporte de Inventario</h3>
                            </div>
                            <p class="text-yellow-600">Stock, valuación, movimientos y productos con alta rotación.</p>
                        </div>
                    </a>

                    <!-- Reporte de Reservas -->
                    <a href="{{ route('reports.reservations') }}" class="block group">
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6 hover:bg-purple-100 transition duration-200">
                            <div class="flex items-center mb-4">
                                <div class="p-3 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition duration-200">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-lg font-medium text-purple-800">Reporte de Reservas</h3>
                            </div>
                            <p class="text-purple-600">Estadísticas de reservas, tasas de confirmación y mesas populares.</p>
                        </div>
                    </a>

                    <!-- Reportes Personalizados -->
                    <a href="{{ route('reports.custom') }}" class="block group">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 hover:bg-gray-100 transition duration-200">
                            <div class="flex items-center mb-4">
                                <div class="p-3 bg-gray-100 rounded-lg group-hover:bg-gray-200 transition duration-200">
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-lg font-medium text-gray-800">Reportes Personalizados</h3>
                            </div>
                            <p class="text-gray-600">Crea reportes específicos según tus necesidades y parámetros.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection