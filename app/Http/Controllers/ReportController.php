<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the reports.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Display sales reports.
     */
    public function sales(Request $request)
    {
        // Fechas por defecto: último mes
        $startDate = $request->input('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Obtener pedidos en el rango de fechas
        $orders = Order::with('items.product')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->get();

        // Calcular total de ventas sumando los items
        $totalSales = 0;
        foreach ($orders as $order) {
            $totalSales += $order->items->sum(function($item) {
                return $item->quantity * $item->unit_price;
            });
        }

        $totalOrders = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Productos más vendidos
        $topProducts = OrderItem::with('product')
            ->select('product_id', 
                DB::raw('SUM(quantity) as total_sold'), 
                DB::raw('SUM(quantity * unit_price) as total_revenue')
            )
            ->whereHas('order', function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(10)
            ->get();

        // Ventas por día - calculado manualmente
        $salesByDay = [];
        $currentDate = Carbon::parse($startDate);
        $endDateObj = Carbon::parse($endDate);

        while ($currentDate <= $endDateObj) {
            $dateStr = $currentDate->format('Y-m-d');
            
            $dayOrders = Order::with('items')
                ->whereDate('created_at', $dateStr)
                ->get();

            $daySales = 0;
            $dayOrderCount = $dayOrders->count();

            foreach ($dayOrders as $order) {
                $daySales += $order->items->sum(function($item) {
                    return $item->quantity * $item->unit_price;
                });
            }

            $salesByDay[] = [
                'date' => $dateStr,
                'total_sales' => $daySales,
                'order_count' => $dayOrderCount,
                'average_per_order' => $dayOrderCount > 0 ? $daySales / $dayOrderCount : 0
            ];

            $currentDate->addDay();
        }

        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'averageOrderValue',
            'topProducts',
            'salesByDay',
            'orders'
        ));
    }

    /**
     * Display financial reports.
     */
    public function financial(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Calcular ingresos por ventas sumando los items
        $salesRevenue = 0;
        $orders = Order::with('items')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->get();

        foreach ($orders as $order) {
            $salesRevenue += $order->items->sum(function($item) {
                return $item->quantity * $item->unit_price;
            });
        }

        // Costo de inventario utilizado (estimado)
        $inventoryCost = OrderItem::with('product')
            ->whereHas('order', function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            })
            ->get()
            ->sum(function($item) {
                return $item->quantity * ($item->product->cost ?? 0);
            });

        // Ganancia bruta
        $grossProfit = $salesRevenue - $inventoryCost;
        $profitMargin = $salesRevenue > 0 ? ($grossProfit / $salesRevenue) * 100 : 0;

        // Ventas por categoría - calculado manualmente
        $salesByCategory = [];
        $categories = Product::distinct()->pluck('category');
        
        foreach ($categories as $category) {
            $categoryRevenue = OrderItem::with('product')
                ->whereHas('order', function($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                })
                ->whereHas('product', function($query) use ($category) {
                    $query->where('category', $category);
                })
                ->get()
                ->sum(function($item) {
                    return $item->quantity * $item->unit_price;
                });

            if ($categoryRevenue > 0) {
                $salesByCategory[] = (object)[
                    'category' => $category,
                    'revenue' => $categoryRevenue
                ];
            }
        }

        return view('reports.financial', compact(
            'startDate',
            'endDate',
            'salesRevenue',
            'inventoryCost',
            'grossProfit',
            'profitMargin',
            'salesByCategory'
        ));
    }

    /**
     * Display inventory reports.
     */
    public function inventory()
    {
        try {
            // Productos con stock bajo
            $lowStockProducts = Product::where(function($query) {
                $query->where('current_stock', '<=', DB::raw('min_stock'))
                      ->orWhere('current_stock', 0);
            })->get();

            $outOfStockProducts = Product::where('current_stock', 0)->get();

            // Valuación total del inventario
            $totalValuation = 0;
            $products = Product::all();
            foreach ($products as $product) {
                $stock = $product->current_stock ?? 0;
                $cost = $product->cost ?? 0;
                $totalValuation += $stock * $cost;
            }

            // Movimientos de inventario del mes
            $monthMovements = InventoryMovement::with('product')
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->get();

            $totalEntries = $monthMovements->where('type', 'entrada')->sum('quantity');
            $totalExits = $monthMovements->where('type', 'salida')->sum('quantity');

            // Productos con mayor rotación
            $highRotationProducts = InventoryMovement::with('product')
                ->select('product_id', DB::raw('COUNT(*) as total_movements'))
                ->whereBetween('created_at', [now()->subMonth(), now()])
                ->groupBy('product_id')
                ->orderBy('total_movements', 'desc')
                ->take(10)
                ->get()
                ->map(function($item) {
                    $item->product->total_movements = $item->total_movements;
                    return $item->product;
                });

            return view('reports.inventory', compact(
                'lowStockProducts',
                'outOfStockProducts',
                'totalValuation',
                'monthMovements',
                'totalEntries',
                'totalExits',
                'highRotationProducts'
            ));

        } catch (\Exception $e) {
            // En caso de error, mostrar vista con datos vacíos
            return view('reports.inventory', [
                'lowStockProducts' => collect(),
                'outOfStockProducts' => collect(),
                'totalValuation' => 0,
                'monthMovements' => collect(),
                'totalEntries' => 0,
                'totalExits' => 0,
                'highRotationProducts' => collect()
            ]);
        }
    }

    /**
     * Display reservations reports.
     */
    public function reservations(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Reservas en el período
        $reservations = Reservation::with('table')
            ->whereBetween('reservation_date', [$startDate, $endDate])
            ->get();

        // Estadísticas
        $totalReservations = $reservations->count();
        $confirmedReservations = $reservations->where('status', 'confirmed')->count();
        $pendingReservations = $reservations->where('status', 'pending')->count();
        $cancelledReservations = $reservations->where('status', 'cancelled')->count();
        $completedReservations = $reservations->where('status', 'completed')->count();

        // Tasa de confirmación
        $confirmationRate = $totalReservations > 0 ? ($confirmedReservations / $totalReservations) * 100 : 0;

        // Reservas por día de la semana - calculado manualmente
        $reservationsByDay = [];
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        foreach ($daysOfWeek as $day) {
            $count = $reservations->filter(function($reservation) use ($day) {
                return $reservation->reservation_date->englishDayOfWeek === $day;
            })->count();

            $reservationsByDay[] = (object)[
                'day_name' => $day,
                'reservation_count' => $count
            ];
        }

        // Mesas más populares
        $popularTables = Reservation::with('table')
            ->select('table_id', DB::raw('COUNT(*) as reservation_count'))
            ->whereBetween('reservation_date', [$startDate, $endDate])
            ->groupBy('table_id')
            ->orderBy('reservation_count', 'desc')
            ->take(5)
            ->get();

        return view('reports.reservations', compact(
            'startDate',
            'endDate',
            'reservations',
            'totalReservations',
            'confirmedReservations',
            'pendingReservations',
            'cancelledReservations',
            'completedReservations',
            'confirmationRate',
            'reservationsByDay',
            'popularTables'
        ));
    }

    /**
     * Display custom reports.
     */
    public function custom()
    {
        // Datos para el formulario de reportes personalizados
        $products = Product::all();
        $categories = Product::distinct()->pluck('category');
        
        return view('reports.custom', compact('products', 'categories'));
    }

    /**
     * Generate custom report based on parameters.
     */
    public function generateCustomReport(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:sales,products,reservations,inventory',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'category' => 'nullable|string',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $data = [];

        switch ($request->report_type) {
            case 'sales':
                $data = $this->generateSalesReport($request);
                break;
            case 'products':
                $data = $this->generateProductsReport($request);
                break;
            case 'reservations':
                $data = $this->generateReservationsReport($request);
                break;
            case 'inventory':
                $data = $this->generateInventoryReport($request);
                break;
        }

        return view('reports.custom-result', compact('data', 'request'));
    }

    private function generateSalesReport($request)
    {
        $query = Order::with('items.product')
            ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);

        if ($request->category) {
            $query->whereHas('items.product', function($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        return $query->get();
    }

    private function generateProductsReport($request)
    {
        $query = Product::with(['inventoryMovements', 'orderItems']);

        if ($request->start_date && $request->end_date) {
            $query->with(['orderItems' => function($q) use ($request) {
                $q->whereHas('order', function($q2) use ($request) {
                    $q2->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
                });
            }]);
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->product_id) {
            $query->where('id', $request->product_id);
        }

        return $query->get();
    }

    private function generateReservationsReport($request)
    {
        $query = Reservation::with('table')
            ->whereBetween('reservation_date', [$request->start_date, $request->end_date]);

        return $query->get();
    }

    private function generateInventoryReport($request)
    {
        $query = InventoryMovement::with('product')
            ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        return $query->get();
    }
}