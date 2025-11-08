@extends('layouts.app')

@section('title', 'Detalles de Reserva - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Detalles de la Reserva</h2>
                    <div class="space-x-2">
                        <a href="{{ route('reservations.edit', $reservation) }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                            Editar
                        </a>
                        <a href="{{ route('reservations.index') }}" 
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Volver
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información del Cliente -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium mb-3">Información del Cliente</h3>
                        <div class="space-y-2">
                            <p><strong>Nombre:</strong> {{ $reservation->customer_name }}</p>
                            <p><strong>Teléfono:</strong> {{ $reservation->customer_phone }}</p>
                            @if($reservation->customer_email)
                                <p><strong>Email:</strong> {{ $reservation->customer_email }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Detalles de la Reserva -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium mb-3">Detalles de la Reserva</h3>
                        <div class="space-y-2">
                            <p><strong>Fecha:</strong> {{ $reservation->reservation_date->format('d/m/Y') }}</p>
                            <p><strong>Hora:</strong> {{ $reservation->reservation_time }}</p>
                            <p><strong>Mesa:</strong> Mesa {{ $reservation->table->number }}</p>
                            <p><strong>Personas:</strong> {{ $reservation->guest_count }}</p>
                            <p>
                                <strong>Estado:</strong> 
                                <span class="px-2 py-1 text-xs rounded-full 
                                    {{ $reservation->status == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                       ($reservation->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($reservation->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                    {{ $reservation->status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Información Adicional -->
                    @if($reservation->special_requests)
                    <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium mb-3">Solicitudes Especiales</h3>
                        <p>{{ $reservation->special_requests }}</p>
                    </div>
                    @endif

                    <!-- Información del Sistema -->
                    <div class="md:col-span-2 bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-lg font-medium mb-3">Información del Sistema</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p><strong>Creado por:</strong> {{ $reservation->user->name }}</p>
                                <p><strong>Fecha de creación:</strong> {{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p><strong>Última actualización:</strong> {{ $reservation->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones de Estado -->
                <div class="mt-6 p-4 bg-yellow-50 rounded-lg">
                    <h3 class="text-lg font-medium mb-3">Cambiar Estado</h3>
                    <form action="{{ route('reservations.update-status', $reservation) }}" method="POST" class="flex space-x-2">
                        @csrf
                        <select name="status" class="border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                            <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmada</option>
                            <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            <option value="completed" {{ $reservation->status == 'completed' ? 'selected' : '' }}>Completada</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Actualizar Estado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection