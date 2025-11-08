@extends('layouts.app')

@section('title', 'Reservas - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Gestión de Reservas</h2>
                    <div class="space-x-2">
                        <a href="{{ route('reservations.calendar') }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition duration-200">
                            Ver Calendario
                        </a>
                        <a href="{{ route('reservations.create') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Nueva Reserva
                        </a>
                    </div>
                </div>

                <!-- Reservas de Hoy -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Reservas de Hoy</h3>
                    @if($todayReservations->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($todayReservations as $reservation)
                                <div class="border rounded-lg p-4 {{ $reservation->status == 'confirmed' ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200' }}">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-semibold">{{ $reservation->customer_name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $reservation->reservation_time }}</p>
                                            <p class="text-sm">Mesa: {{ $reservation->table->number }}</p>
                                            <p class="text-sm">{{ $reservation->guest_count }} personas</p>
                                        </div>
                                        <span class="px-2 py-1 text-xs rounded-full 
                                            {{ $reservation->status == 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </div>
                                    <div class="mt-2 flex space-x-2">
                                        <a href="{{ route('reservations.show', $reservation) }}" 
                                           class="text-blue-600 text-sm hover:text-blue-800">Ver</a>
                                        <a href="{{ route('reservations.edit', $reservation) }}" 
                                           class="text-green-600 text-sm hover:text-green-800">Editar</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No hay reservas para hoy.</p>
                    @endif
                </div>

                <!-- Todas las Reservas -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Todas las Reservas</h3>
                    @if($reservations->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hora</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mesa</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Personas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($reservations as $reservation)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $reservation->customer_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $reservation->customer_phone }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $reservation->reservation_date->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $reservation->reservation_time }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                Mesa {{ $reservation->table->number }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $reservation->guest_count }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 text-xs rounded-full 
                                                    {{ $reservation->status == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                       ($reservation->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                       ($reservation->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                                    {{ $reservation->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <a href="{{ route('reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                                <a href="{{ route('reservations.edit', $reservation) }}" class="text-green-600 hover:text-green-900">Editar</a>
                                                <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Eliminar esta reserva?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No hay reservas registradas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection