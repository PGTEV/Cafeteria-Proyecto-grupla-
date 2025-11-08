@extends('layouts.app')

@section('title', 'Nuevo Pedido')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Nuevo Pedido</h1>

                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Tipo de Pedido</label>
                            <select name="type" id="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="dine_in">En Mesa</option>
                                <option value="takeaway">Para Llevar</option>
                            </select>
                        </div>

                        <div id="dine_in_fields">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="customer_name" class="block text-sm font-medium text-gray-700">Nombre del Cliente</label>
                                    <input type="text" name="customer_name" id="customer_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label for="table_number" class="block text-sm font-medium text-gray-700">Número de Mesa</label>
                                    <input type="text" name="table_number" id="table_number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div id="takeaway_fields" style="display: none;">
                            <div>
                                <label for="takeaway_customer_name" class="block text-sm font-medium text-gray-700">Nombre del Cliente</label>
                                <input type="text" name="customer_name" id="takeaway_customer_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium mb-4">Productos</h3>
                        <div id="products-container">
                            <div class="product-item grid grid-cols-12 gap-4 mb-4">
                                <div class="col-span-6">
                                    <select name="items[0][product_id]" class="product-select block w-full border-gray-300 rounded-md shadow-sm" required>
                                        <option value="">Seleccionar Producto</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-4">
                                    <input type="number" name="items[0][quantity]" class="quantity-input block w-full border-gray-300 rounded-md shadow-sm" min="1" value="1" required>
                                </div>
                                <div class="col-span-2">
                                    <button type="button" class="remove-product bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700">×</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-product" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            Agregar Producto
                        </button>
                    </div>

                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notas</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                            Crear Pedido
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const dineInFields = document.getElementById('dine_in_fields');
    const takeawayFields = document.getElementById('takeaway_fields');
    const dineInCustomerName = document.getElementById('customer_name');
    const takeawayCustomerName = document.getElementById('takeaway_customer_name');

    function toggleFields() {
        if (typeSelect.value === 'dine_in') {
            dineInFields.style.display = 'block';
            takeawayFields.style.display = 'none';
            // Deshabilitar el campo de takeaway para que no se envíe
            takeawayCustomerName.disabled = true;
            dineInCustomerName.disabled = false;
        } else {
            dineInFields.style.display = 'none';
            takeawayFields.style.display = 'block';
            // Deshabilitar el campo de dine_in para que no se envíe
            dineInCustomerName.disabled = true;
            takeawayCustomerName.disabled = false;
        }
    }

    // Ejecutar al cargar la página
    toggleFields();

    typeSelect.addEventListener('change', toggleFields);

    let productCount = 1;
    const addProductBtn = document.getElementById('add-product');
    const productsContainer = document.getElementById('products-container');

    addProductBtn.addEventListener('click', function() {
        const newProduct = document.createElement('div');
        newProduct.className = 'product-item grid grid-cols-12 gap-4 mb-4';
        newProduct.innerHTML = `
            <div class="col-span-6">
                <select name="items[${productCount}][product_id]" class="product-select block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Seleccionar Producto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                            {{ $product->name }} - ${{ number_format($product->price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-4">
                <input type="number" name="items[${productCount}][quantity]" class="quantity-input block w-full border-gray-300 rounded-md shadow-sm" min="1" value="1" required>
            </div>
            <div class="col-span-2">
                <button type="button" class="remove-product bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700">×</button>
            </div>
        `;
        productsContainer.appendChild(newProduct);
        productCount++;
    });

    productsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-product')) {
            if (document.querySelectorAll('.product-item').length > 1) {
                e.target.closest('.product-item').remove();
            }
        }
    });
});
</script>
@endsection