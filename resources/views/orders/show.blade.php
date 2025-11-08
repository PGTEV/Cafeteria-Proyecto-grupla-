@extends('layouts.app')

@section('title', 'Detalle del Pedido')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Pedido: {{ $order->order_number }}</h1>
                    <a href="{{ route('orders.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                        Volver a Pedidos
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Información del Pedido</h3>
                        <div class="space-y-2">
                            <p><strong>Número:</strong> {{ $order->order_number }}</p>
                            <p><strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Tipo:</strong> 
                                @if($order->type == 'dine_in')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        En Mesa
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Para Llevar
                                    </span>
                                @endif
                            </p>
                            <p><strong>Estado:</strong> 
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'preparing' => 'bg-blue-100 text-blue-800',
                                        'ready' => 'bg-green-100 text-green-800',
                                        'delivered' => 'bg-gray-100 text-gray-800',
                                    ];
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$order->status] }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-2">Información del Cliente</h3>
                        <div class="space-y-2">
                            @if($order->type == 'dine_in')
                                <p><strong>Mesa:</strong> {{ $order->table_number }}</p>
                                <p><strong>Cliente:</strong> {{ $order->customer_name ?? 'No especificado' }}</p>
                            @else
                                <p><strong>Cliente:</strong> {{ $order->customer_name ?? 'Takeaway' }}</p>
                            @endif
                            <p><strong>Atendido por:</strong> {{ $order->user->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-4">Productos del Pedido</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Producto
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Precio Unitario
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Cantidad
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item->product->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ${{ number_format($item->unit_price, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        ${{ number_format($item->subtotal, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                                <tr class="bg-gray-50">
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-right font-semibold">
                                        Total:
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold">
                                        ${{ number_format($order->total, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($order->notes)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Notas</h3>
                    <p class="bg-gray-100 p-4 rounded-lg">{{ $order->notes }}</p>
                </div>
                @endif

                <div class="flex justify-between items-center">
                    <form action="{{ route('orders.destroy', $order) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700" onclick="return confirm('¿Eliminar este pedido?')">
                            Eliminar Pedido
                        </button>
                    </form>

                    <form action="{{ route('orders.update', $order) }}" method="POST" class="flex items-center space-x-4">
                        @csrf
                        @method('PUT')
                        <select name="status" class="border-gray-300 rounded-md shadow-sm">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparando</option>
                            <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Listo</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Entregado</option>
                        </select>
                        <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">
                            Actualizar Estado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection