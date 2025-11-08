@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-cafe-claro border border-cafe overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <h1 class="text-2xl font-bold text-amber-900">{{ $product->name }}</h1>
                    <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        Volver a Productos
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Imagen del Producto -->
                    <div>
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                                 class="w-full h-64 object-cover rounded-lg shadow-md">
                        @else
                            <div class="w-full h-64 bg-amber-200 rounded-lg flex items-center justify-center shadow-md">
                                <span class="text-amber-600 text-4xl">☕</span>
                            </div>
                        @endif
                    </div>

                    <!-- Información del Producto -->
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-amber-800">Información del Producto</h3>
                            <div class="mt-2 space-y-2">
                                <p><strong class="text-amber-700">Categoría:</strong> 
                                    <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-800">
                                        {{ $product->category }}
                                    </span>
                                </p>
                                <p><strong class="text-amber-700">Precio:</strong> ${{ number_format($product->price, 2) }}</p>
                                <p><strong class="text-amber-700">Stock:</strong> {{ $product->stock }} {{ $product->unit }}</p>
                                <p><strong class="text-amber-700">Stock Mínimo:</strong> {{ $product->min_stock }} {{ $product->unit }}</p>
                                
                                @if($product->isLowStock)
                                    <p class="text-red-600 font-semibold">⚠️ Stock bajo - necesita reposición</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-amber-800">Estado</h3>
                            <div class="mt-2 space-y-2">
                                <p>
                                    <strong class="text-amber-700">Disponibilidad:</strong> 
                                    <span class="px-2 py-1 text-xs rounded-full {{ $product->available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->available ? 'Disponible' : 'No Disponible' }}
                                    </span>
                                </p>
                                @if($product->featured)
                                    <p>
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                            ⭐ Producto Destacado
                                        </span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($product->description)
                        <div>
                            <h3 class="text-lg font-semibold text-amber-800">Descripción</h3>
                            <p class="mt-2 text-amber-700">{{ $product->description }}</p>
                        </div>
                        @endif

                        @if($product->ingredients)
                        <div>
                            <h3 class="text-lg font-semibold text-amber-800">Ingredientes</h3>
                            <p class="mt-2 text-amber-700">{{ $product->ingredients }}</p>
                        </div>
                        @endif

                        <!-- Acciones -->
                        <div class="pt-4 border-t border-amber-200">
                            <div class="flex space-x-4">
                                <a href="{{ route('products.edit', $product) }}" class="bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">
                                    Editar Producto
                                </a>
                                <form action="{{ route('products.toggle-availability', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                        {{ $product->available ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700" 
                                            onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection