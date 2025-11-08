@extends('layouts.app')

@section('title', 'Registrar Movimiento - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-semibold mb-6">Registrar Movimiento de Inventario</h2>

                <form action="{{ route('inventory.movements.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Producto -->
                        <div class="md:col-span-2">
                            <label for="product_id" class="block text-sm font-medium text-gray-700">Producto *</label>
                            <select name="product_id" id="product_id" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Seleccionar producto</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                        {{ old('product_id', request('product_id')) == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} (Stock: {{ $product->current_stock ?? 0 }} {{ $product->unit ?? 'unidad' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipo de movimiento -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Tipo *</label>
                            <select name="type" id="type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="entrada" {{ old('type', request('type')) == 'entrada' ? 'selected' : '' }}>
                                    Entrada ↗
                                </option>
                                <option value="salida" {{ old('type', request('type')) == 'salida' ? 'selected' : '' }}>
                                    Salida ↘
                                </option>
                                <option value="ajuste" {{ old('type') == 'ajuste' ? 'selected' : '' }}>
                                    Ajuste ⚡
                                </option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Cantidad -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Cantidad *</label>
                            <input type="number" name="quantity" id="quantity" required min="1"
                                value="{{ old('quantity') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha del movimiento -->
                        <div>
                            <label for="movement_date" class="block text-sm font-medium text-gray-700">Fecha *</label>
                            <input type="date" name="movement_date" id="movement_date" required
                                value="{{ old('movement_date', now()->format('Y-m-d')) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('movement_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Costo unitario -->
                        <div>
                            <label for="unit_cost" class="block text-sm font-medium text-gray-700">Costo Unitario</label>
                            <input type="number" step="0.01" name="unit_cost" id="unit_cost" min="0"
                                value="{{ old('unit_cost') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('unit_cost')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Proveedor -->
                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-700">Proveedor</label>
                            <select name="supplier_id" id="supplier_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Sin proveedor</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Razón -->
                        <div class="md:col-span-2">
                            <label for="reason" class="block text-sm font-medium text-gray-700">Razón *</label>
                            <input type="text" name="reason" id="reason" required
                                value="{{ old('reason') }}" placeholder="Ej: Compra, Venta, Ajuste, etc."
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('reason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Referencia -->
                        <div class="md:col-span-2">
                            <label for="reference" class="block text-sm font-medium text-gray-700">Referencia</label>
                            <input type="text" name="reference" id="reference"
                                value="{{ old('reference') }}" placeholder="Número de factura, orden, etc."
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('reference')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <a href="{{ route('inventory.index') }}" 
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Registrar Movimiento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Mostrar alerta si no hay suficiente stock para salida
    document.getElementById('type').addEventListener('change', function() {
        const productSelect = document.getElementById('product_id');
        const selectedProduct = productSelect.options[productSelect.selectedIndex];
        
        if (this.value === 'salida' && selectedProduct.text.includes('Stock: 0')) {
            alert('⚠️ Este producto no tiene stock disponible para salida.');
        }
    });
</script>
@endsection