@extends('layouts.app')

@section('title', 'Resultado de Reporte Personalizado - Mi Cafetería')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold">Resultado del Reporte Personalizado</h2>
                    <div class="space-x-2">
                        <a href="{{ route('reports.custom') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-200">
                            Nuevo Reporte
                        </a>
                        <a href="{{ route('reports.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
                            Volver a Reportes
                        </a>
                    </div>
                </div>

                <!-- Parámetros del Reporte -->
                <div class="mb-6 bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-medium mb-2">Parámetros del Reporte</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div><strong>Tipo:</strong> {{ ucfirst($request->report_type) }}</div>
                        <div><strong>Fecha Inicio:</strong> {{ $request->start_date }}</div>
                        <div><strong>Fecha Fin:</strong> {{ $request->end_date }}</div>
                        @if($request->category)
                            <div><strong>Categoría:</strong> {{ $request->category }}</div>
                        @endif
                        @if($request->product_id)
                            <div><strong>Producto:</strong> 
                                @php
                                    $product = \App\Models\Product::find($request->product_id);
                                @endphp
                                {{ $product->name ?? 'N/A' }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Resultados -->
                <div>
                    <h3 class="text-xl font-semibold mb-4">Resultados</h3>
                    
                    @if(isset($data) && count($data) > 0)
                        <!-- Mostrar los datos según el tipo de reporte -->
                        @switch($request->report_type)
                            @case('sales')
                                @include('reports.partials.custom-sales')
                                @break
                            @default
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                @foreach($data->first()->getAttributes() as $key => $value)
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                        {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($data as $item)
                                                <tr>
                                                    @foreach($item->getAttributes() as $value)
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ $value }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                        @endswitch
                    @else
                        <p class="text-gray-500 text-center py-4">No se encontraron datos con los parámetros seleccionados.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection