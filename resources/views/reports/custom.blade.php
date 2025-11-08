@extends('layouts.app')

@section('title', 'Reportes Personalizados - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Reportes Personalizados</h2>
                    <a href="{{ route('reports.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                        Volver a Reportes
                    </a>
                </div>

                <form action="{{ route('reports.custom.generate') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tipo de Reporte -->
                        <div class="md:col-span-2">
                            <label for="report_type" class="block text-sm font-medium text-gray-700">Tipo de Reporte *</label>
                            <select name="report_type" id="report_type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Seleccionar tipo de reporte</option>
                                <option value="sales">Ventas</option>
                                <option value="products">Productos</option>
                                <option value="reservations">Reservas</option>
                                <option value="inventory">Inventario</option>
                            </select>
                        </div>

                        <!-- Fechas -->
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Fecha Inicio *</label>
                            <input type="date" name="start_date" id="start_date" required
                                value="{{ old('start_date', now()->subMonth()->format('Y-m-d')) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700">Fecha Fin *</label>
                            <input type="date" name="end_date" id="end_date" required
                                value="{{ old('end_date', now()->format('Y-m-d')) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Categoría (para reporte de ventas) -->
                        <div id="category_field" style="display: none;">
                            <label for="category" class="block text-sm font-medium text-gray-700">Categoría</label>
                            <select name="category" id="category"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Todas las categorías</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Producto (para reporte de productos) -->
                        <div id="product_field" style="display: none;">
                            <label for="product_id" class="block text-sm font-medium text-gray-700">Producto</label>
                            <select name="product_id" id="product_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Todos los productos</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="reset" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Limpiar
                        </button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Generar Reporte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('report_type').addEventListener('change', function() {
        const categoryField = document.getElementById('category_field');
        const productField = document.getElementById('product_field');

        // Ocultar todos los campos adicionales primero
        categoryField.style.display = 'none';
        productField.style.display = 'none';

        // Mostrar campos según el tipo de reporte
        if (this.value === 'sales') {
            categoryField.style.display = 'block';
        } else if (this.value === 'products') {
            productField.style.display = 'block';
        }
    });
</script>
@endsection