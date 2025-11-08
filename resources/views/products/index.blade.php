@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-cafe-claro border border-cafe overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-amber-900">Gestión de Productos</h1>
                    <a href="{{ route('products.create') }}" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">
                        Nuevo Producto
                    </a>
                </div>

                <!-- Filtros -->
                <div class="mb-6 bg-cafe-medio p-4 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-amber-800">Categoría</label>
                            <select id="categoryFilter" class="mt-1 block w-full border-amber-300 rounded-md shadow-sm">
                                <option value="">Todas las categorías</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-amber-800">Disponibilidad</label>
                            <select id="availabilityFilter" class="mt-1 block w-full border-amber-300 rounded-md shadow-sm">
                                <option value="">Todos</option>
                                <option value="available">Disponible</option>
                                <option value="unavailable">No Disponible</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-amber-800">Stock</label>
                            <select id="stockFilter" class="mt-1 block w-full border-amber-300 rounded-md shadow-sm">
                                <option value="">Todos</option>
                                <option value="low">Stock Bajo</option>
                                <option value="normal">Stock Normal</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button id="resetFilters" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 w-full">
                                Limpiar Filtros
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Lista de Productos -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-amber-200">
                        <thead class="bg-cafe-medio">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Producto
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Categoría
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Precio
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Stock
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Estado
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-amber-800 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-cafe-claro divide-y divide-amber-200" id="productsTable">
                            @foreach($products as $product)
                            <tr class="product-row" data-category="{{ $product->category }}" data-available="{{ $product->available ? 'available' : 'unavailable' }}" data-stock="{{ $product->is_low_stock ? 'low' : 'normal' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($product->image)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-amber-200 flex items-center justify-center">
                                                    <span class="text-amber-600 text-sm">☕</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-amber-900">{{ $product->name }}</div>
                                            <div class="text-sm text-amber-700 truncate max-w-xs">{{ Str::limit($product->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-100 text-amber-800">
                                        {{ $product->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-amber-900">
                                    ${{ number_format($product->price, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-amber-900">{{ $product->stock }} {{ $product->unit }}</div>
                                    @if($product->is_low_stock)
                                        <div class="text-xs text-red-600">Mín: {{ $product->min_stock }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->available ? 'Disponible' : 'No Disponible' }}
                                    </span>
                                    @if($product->featured)
                                        <span class="ml-1 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Destacado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:text-amber-900">Editar</a>
                                        <form action="{{ route('products.toggle-availability', $product) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-900">
                                                {{ $product->available ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryFilter = document.getElementById('categoryFilter');
    const availabilityFilter = document.getElementById('availabilityFilter');
    const stockFilter = document.getElementById('stockFilter');
    const resetFilters = document.getElementById('resetFilters');
    const productRows = document.querySelectorAll('.product-row');

    function filterProducts() {
        const categoryValue = categoryFilter.value;
        const availabilityValue = availabilityFilter.value;
        const stockValue = stockFilter.value;

        productRows.forEach(row => {
            let show = true;

            if (categoryValue && row.dataset.category !== categoryValue) {
                show = false;
            }

            if (availabilityValue && row.dataset.available !== availabilityValue) {
                show = false;
            }

            if (stockValue && row.dataset.stock !== stockValue) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    categoryFilter.addEventListener('change', filterProducts);
    availabilityFilter.addEventListener('change', filterProducts);
    stockFilter.addEventListener('change', filterProducts);

    resetFilters.addEventListener('click', function() {
        categoryFilter.value = '';
        availabilityFilter.value = '';
        stockFilter.value = '';
        productRows.forEach(row => row.style.display = '');
    });
});
</script>
@endsection