@extends('layouts.app')

@section('title', 'Nueva Reserva - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-semibold mb-6">Crear Nueva Reserva</h2>

                <form action="{{ route('reservations.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Información del Cliente -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-medium mb-4">Información del Cliente</h3>
                        </div>

                        <div class="md:col-span-2">
                            <label for="customer_name" class="block text-sm font-medium text-gray-700">Nombre *</label>
                            <input type="text" name="customer_name" id="customer_name" required
                                value="{{ old('customer_name') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('customer_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700">Teléfono *</label>
                            <input type="text" name="customer_phone" id="customer_phone" required
                                value="{{ old('customer_phone') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('customer_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="customer_email" id="customer_email"
                                value="{{ old('customer_email') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('customer_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Detalles de la Reserva -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-medium mb-4">Detalles de la Reserva</h3>
                        </div>

                        <div>
                            <label for="reservation_date" class="block text-sm font-medium text-gray-700">Fecha *</label>
                            <input type="date" name="reservation_date" id="reservation_date" required
                                value="{{ old('reservation_date', now()->format('Y-m-d')) }}"
                                min="{{ now()->format('Y-m-d') }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('reservation_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reservation_time" class="block text-sm font-medium text-gray-700">Hora *</label>
                            <select name="reservation_time" id="reservation_time" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Seleccionar hora</option>
                                @foreach(['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'] as $time)
                                    <option value="{{ $time }}" {{ old('reservation_time') == $time ? 'selected' : '' }}>
                                        {{ $time }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reservation_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="guest_count" class="block text-sm font-medium text-gray-700">Número de Personas *</label>
                            <input type="number" name="guest_count" id="guest_count" required min="1" max="12"
                                value="{{ old('guest_count', 1) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('guest_count')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Máximo 12 personas por reserva</p>
                        </div>

                        <div>
                            <label for="table_id" class="block text-sm font-medium text-gray-700">Mesa *</label>
                            <select name="table_id" id="table_id" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Seleccionar mesa</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}" 
                                        {{ old('table_id') == $table->id ? 'selected' : '' }}
                                        data-capacity="{{ $table->capacity }}">
                                        {{ $table->name }} (Capacidad: {{ $table->capacity }} personas)
                                        @if($table->location) - {{ $table->location }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('table_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="special_requests" class="block text-sm font-medium text-gray-700">Solicitudes Especiales</label>
                            <textarea name="special_requests" id="special_requests" rows="3"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('special_requests') }}</textarea>
                            @error('special_requests')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <a href="{{ route('reservations.index') }}" 
                           class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Crear Reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Validación de capacidad de mesa
    document.getElementById('guest_count').addEventListener('change', function() {
        const tableSelect = document.getElementById('table_id');
        const selectedOption = tableSelect.options[tableSelect.selectedIndex];
        
        if (selectedOption && selectedOption.value) {
            const capacity = parseInt(selectedOption.getAttribute('data-capacity'));
            const guestCount = parseInt(this.value);
            
            if (guestCount > capacity) {
                alert(`⚠️ La mesa seleccionada tiene capacidad para ${capacity} personas. Por favor seleccione una mesa con mayor capacidad o reduzca el número de personas.`);
            }
            
            // Validar si se necesita combinar mesas para grupos grandes
            if (guestCount > 8) {
                alert('💡 Para grupos de más de 8 personas, se recomienda contactarnos para disponibilidad de mesas combinadas.');
            }
        }
    });

    document.getElementById('table_id').addEventListener('change', function() {
        const guestCount = parseInt(document.getElementById('guest_count').value);
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption && selectedOption.value && guestCount) {
            const capacity = parseInt(selectedOption.getAttribute('data-capacity'));
            
            if (guestCount > capacity) {
                alert(`⚠️ La mesa seleccionada tiene capacidad para ${capacity} personas. Por favor seleccione una mesa con mayor capacidad o reduzca el número de personas.`);
            }
        }
    });

    // Validación inicial al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        const guestCount = document.getElementById('guest_count');
        const tableSelect = document.getElementById('table_id');
        
        if (guestCount.value && tableSelect.value) {
            const selectedOption = tableSelect.options[tableSelect.selectedIndex];
            const capacity = parseInt(selectedOption.getAttribute('data-capacity'));
            const currentGuestCount = parseInt(guestCount.value);
            
            if (currentGuestCount > capacity) {
                alert(`⚠️ La mesa seleccionada tiene capacidad para ${capacity} personas. Por favor seleccione una mesa con mayor capacidad o reduzca el número de personas.`);
            }
        }
    });
</script>
@endsection