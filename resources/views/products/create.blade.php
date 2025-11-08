@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-cafe-claro border border-cafe overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-amber-900 mb-6">Nuevo Producto</h1>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Información Básica -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-amber-800">Información Básica</h3>
                            
                            <div>
                                <label for="name" class="block text-sm font-medium text-amber-700">Nombre del Producto *</label>
                                <input type="text" name="name" id="name" required 
                                       class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category" class="block text-sm font-medium text-amber-700">Categoría *</label>
                                <select name="category" id="category" required 
                                        class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <option value="">Seleccionar categoría</option>
                                    <option value="Bebidas Calientes" {{ old('category') == 'Bebidas Calientes' ? 'selected' : '' }}>Bebidas Calientes</option>
                                    <option value="Bebidas Frías" {{ old('category') == 'Bebidas Frías' ? 'selected' : '' }}>Bebidas Frías</option>
                                    <option value="Postres" {{ old('category') == 'Postres' ? 'selected' : '' }}>Postres</option>
                                    <option value="Comida" {{ old('category') == 'Comida' ? 'selected' : '' }}>Comida</option>
                                    <option value="Snacks" {{ old('category') == 'Snacks' ? 'selected' : '' }}>Snacks</option>
                                    <option value="Especiales" {{ old('category') == 'Especiales' ? 'selected' : '' }}>Especiales</option>
                                </select>
                                @error('category')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="price" class="block text-sm font-medium text-amber-700">Precio *</label>
                                <input type="number" name="price" id="price" step="0.01" min="0" required 
                                       class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                       value="{{ old('price') }}">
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
                                           value="{{ old('stock', 0) }}">
                                    @error('stock')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="min_stock" class="block text-sm font-medium text-amber-700">Stock Mínimo *</label>
                                    <input type="number" name="min_stock" id="min_stock" min="0" required 
                                           class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500"
                                           value="{{ old('min_stock', 5) }}">
                                    @error('min_stock')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="unit" class="block text-sm font-medium text-amber-700">Unidad de Medida *</label>
                                <select name="unit" id="unit" required 
                                        class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <option value="unidad" {{ old('unit') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogramo</option>
                                    <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Gramo</option>
                                    <option value="L" {{ old('unit') == 'L' ? 'selected' : '' }}>Litro</option>
                                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililitro</option>
                                    <option value="paquete" {{ old('unit') == 'paquete' ? 'selected' : '' }}>Paquete</option>
                                </select>
                                @error('unit')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="checkbox" name="available" id="available" value="1" 
                                           {{ old('available', true) ? 'checked' : '' }}
                                           class="border-amber-300 rounded shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                    <label for="available" class="ml-2 text-sm font-medium text-amber-700">Disponible para venta</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="featured" id="featured" value="1"
                                           {{ old('featured') ? 'checked' : '' }}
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
                                      class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ingredients" class="block text-sm font-medium text-amber-700">Ingredientes</label>
                            <textarea name="ingredients" id="ingredients" rows="3"
                                      class="mt-1 block w-full border-amber-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('ingredients') }}</textarea>
                            @error('ingredients')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Imagen del Producto -->
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-medium text-amber-700">Imagen del Producto</label>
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
                            Crear Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection