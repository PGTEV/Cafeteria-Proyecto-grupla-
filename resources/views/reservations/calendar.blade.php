@extends('layouts.app')

@section('title', 'Calendario de Reservas - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Calendario de Reservas</h2>
                    <div class="space-x-2">
                        <a href="{{ route('reservations.index') }}" 
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Lista de Reservas
                        </a>
                        <a href="{{ route('reservations.create') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Nueva Reserva
                        </a>
                    </div>
                </div>

                <!-- Controles del calendario -->
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium">{{ $currentMonth }} {{ $currentYear }}</h3>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('reservations.calendar', ['year' => $prevYear, 'month' => $prevMonth]) }}" 
                           class="bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300">
                            &larr; Anterior
                        </a>
                        <a href="{{ route('reservations.calendar', ['year' => $nextYear, 'month' => $nextMonth]) }}" 
                           class="bg-gray-200 text-gray-700 px-3 py-1 rounded hover:bg-gray-300">
                            Siguiente &rarr;
                        </a>
                    </div>
                </div>

                <!-- Calendario -->
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <!-- Días de la semana -->
                    <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200">
                        @foreach(['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $day)
                            <div class="p-3 text-center text-sm font-medium text-gray-500">
                                {{ $day }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Días del mes -->
                    <div class="grid grid-cols-7 gap-px bg-gray-200">
                        @foreach($calendar as $day)
                            <div class="bg-white min-h-24 p-2 relative {{ !$day['isCurrentMonth'] ? 'bg-gray-50' : '' }}">
                                @if($day['date'])
                                    <div class="text-sm font-medium {{ $day['isToday'] ? 'text-blue-600 bg-blue-100 rounded-full w-6 h-6 flex items-center justify-center' : 'text-gray-900' }}">
                                        {{ $day['day'] }}
                                    </div>
                                    <div class="mt-1 space-y-1 max-h-20 overflow-y-auto">
                                        @foreach($day['reservations'] as $reservation)
                                            <div class="text-xs p-1 rounded border-l-4 
                                                {{ $reservation->status == 'confirmed' ? 'bg-green-50 border-green-400 text-green-800' : 'bg-yellow-50 border-yellow-400 text-yellow-800' }}">
                                                <div class="font-medium">{{ $reservation->reservation_time }}</div>
                                                <div class="truncate">{{ $reservation->customer_name }}</div>
                                                <div class="text-xs opacity-75">Mesa {{ $reservation->table->number }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Leyenda -->
                <div class="mt-4 flex flex-wrap gap-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-400 rounded mr-2"></div>
                        <span>Confirmada</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-yellow-400 rounded mr-2"></div>
                        <span>Pendiente</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-100 rounded-full mr-2 border border-blue-300"></div>
                        <span>Hoy</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .grid.grid-cols-7 > div {
        min-height: 120px;
    }
    
    @media (max-width: 768px) {
        .grid.grid-cols-7 > div {
            min-height: 80px;
        }
    }
</style>
@endsection