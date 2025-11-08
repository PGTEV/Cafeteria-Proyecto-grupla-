@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-cafe-claro border border-cafe overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-amber-900 mb-6">Editar Producto: {{ $product->name }}</h1>

                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información Básica -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-amber-800">Información Básica</h3>
                            
                            <div>
                                <label for="name" class="block text-sm font-medium text-amber-700">Nombre del Producto *</label>
                                <input type="text" name="name" id="name" required 
                                       class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                       value="{{ old('name', $product->name) }}">
                                @error('name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category" class="block text-sm font-medium text-amber-700">Categoría *</label>
                                <select name="category" id="category" required 
                                        class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <option value="">Seleccionar categoría</option>
                                    <option value="Bebidas Calientes" {{ old('category', $product->category) == 'Bebidas Calientes' ? 'selected' : '' }}>Bebidas Calientes</option>
                                    <option value="Bebidas Frías" {{ old('category', $product->category) == 'Bebidas Frías' ? 'selected' : '' }}>Bebidas Frías</option>
                                    <option value="Postres" {{ old('category', $product->category) == 'Postres' ? 'selected' : '' }}>Postres</option>
                                    <option value="Comida" {{ old('category', $product->category) == 'Comida' ? 'selected' : '' }}>Comida</option>
                                    <option value="Snacks" {{ old('category', $product->category) == 'Snacks' ? 'selected' : '' }}>Snacks</option>
                                    <option value="Especiales" {{ old('category', $product->category) == 'Especiales' ? 'selected' : '' }}>Especiales</option>
                                </select>
                                @error('category')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="price" class="block text-sm font-medium text-amber-700">Precio *</label>
                                <input type="number" name="price" id="price" step="0.01" min="0" required 
                                       class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                       value="{{ old('price', $product->price) }}">
                                @error('price')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Inventario y Estado -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-amber-800">Inventario y Estado</h3>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="stock" class="block text-sm font-medium text-amber-700">Stock *</label>
                                    <input type="number" name="stock" id="stock" min="0" required 
                                           class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                           value="{{ old('stock', $product->stock) }}">
                                    @error('stock')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="min_stock" class="block text-sm font-medium text-amber-700">Stock Mínimo *</label>
                                    <input type="number" name="min_stock" id="min_stock" min="0" required 
                                           class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                           value="{{ old('min_stock', $product->min_stock) }}">
                                    @error('min_stock')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="unit" class="block text-sm font-medium text-amber-700">Unidad de Medida *</label>
                                <select name="unit" id="unit" required 
                                        class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <option value="unidad" {{ old('unit', $product->unit) == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                    <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogramo</option>
                                    <option value="g" {{ old('unit', $product->unit) == 'g' ? 'selected' : '' }}>Gramo</option>
                                    <option value="L" {{ old('unit', $product->unit) == 'L' ? 'selected' : '' }}>Litro</option>
                                    <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>Mililitro</option>
                                    <option value="paquete" {{ old('unit', $product->unit) == 'paquete' ? 'selected' : '' }}>Paquete</option>
                                </select>
                                @error('unit')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="available" id="available" value="1" 
                                           {{ old('available', $product->available) ? 'checked' : '' }}
                                           class="border-amber-300 rounded shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <label for="available" class="ml-2 text-sm font-medium text-amber-700">Disponible para venta</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="featured" id="featured" value="1"
                                           {{ old('featured', $product->featured) ? 'checked' : '' }}
                                           class="border-amber-300 rounded shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <label for="featured" class="ml-2 text-sm font-medium text-amber-700">Producto destacado</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción e Ingredientes -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="description" class="block text-sm font-medium text-amber-700">Descripción</label>
                            <textarea name="description" id="description" rows="3"
                                      class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ingredients" class="block text-sm font-medium text-amber-700">Ingredientes</label>
                            <textarea name="ingredients" id="ingredients" rows="3"
                                      class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('ingredients', $product->ingredients) }}</textarea>
                            @error('ingredients')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Imagen del Producto -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-amber-700">Imagen Actual</label>
                        @if($product->image)
                            <div class="mt-2">
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                                     class="h-32 w-32 object-cover rounded-lg border border-amber-300">
                                <p class="text-sm text-amber-600 mt-1">Imagen actual del producto</p>
                            </div>
                        @else
                            <p class="text-amber-600 mt-1">No hay imagen actual</p>
                        @endif

                        <label for="image" class="block text-sm font-medium text-amber-700 mt-4">Cambiar Imagen</label>
                        <input type="file" name="image" id="image" 
                               accept="image/jpeg,image/png,image/jpg,image/gif"
                               class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        <p class="text-sm text-amber-600 mt-1">Formatos aceptados: JPEG, PNG, JPG, GIF. Tamaño máximo: 2MB</p>
                        @error('image')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-md hover:bg-amber-700">
                            Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection