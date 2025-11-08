<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cafetería')</title>

    <!-- Agregar Chart.js (CDN seguro) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Vite: deja que Laravel/Vite genere rutas de asset (usar helpers evita contenido mixto) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .metric-card {
            background: #f5f1eb;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(139, 69, 19, 0.1);
            border-left: 4px solid;
            border: 1px solid #e0d6c8;
        }
        .metric-sales { border-left-color: #10B981; }
        .metric-orders { border-left-color: #3B82F6; }
        .metric-reservations { border-left-color: #8B5CF6; }
        .metric-alerts { border-left-color: #EF4444; }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-preparing { background: #DBEAFE; color: #1E40AF; }
        .status-ready { background: #D1FAE5; color: #065F46; }

        /* Colores personalizados para el tema café */
        .bg-cafe-claro { background-color: #f5f1eb; }
        .bg-cafe-medio { background-color: #ede4d6; }
        .bg-cafe-oscuro { background-color: #8B4513; }
        .border-cafe { border-color: #d4c4a8; }
        .text-cafe-oscuro { color: #5d4037; }
    </style>
</head>
<body class="bg-amber-50">
    <!-- Navigation -->
    <nav class="bg-amber-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">☕ MI CAFETERÍA</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Dashboard</a>
                    <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('orders.*') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Pedidos</a>
                    <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Productos</a>
                    <a href="{{ route('inventory.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('inventory.*') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Inventario</a>
                    <a href="{{ route('reservations.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('reservations.*') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Reservas</a>
                    <a href="{{ route('reports.sales') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('reports.*') ? 'bg-amber-800' : 'hover:bg-amber-800' }}">Reportes</a>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium bg-red-700">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-amber-800">
                                Cerrar Sesión
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>
</body>
</html>
