<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Productos con stock bajo
        $lowStockProducts = Product::whereRaw('stock <= min_stock')->get();
        
        // Movimientos recientes
        $recentMovements = InventoryMovement::with(['product', 'user', 'supplier'])
            ->latest()
            ->take(10)
            ->get();
            
        // Estadísticas
        $totalProducts = Product::count();
        $lowStockCount = $lowStockProducts->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        
        return view('inventory.index', compact(
            'lowStockProducts', 
            'recentMovements', 
            'totalProducts',
            'lowStockCount',
            'outOfStockCount'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createMovement()
    {
        $products = Product::all();
        $suppliers = Supplier::where('active', true)->get();
        
        return view('inventory.movements.create', compact('products', 'suppliers'));
    }

    /**
     * Store a newly created movement.
     */
    public function storeMovement(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:entrada,salida,ajuste',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'reason' => 'required|string|max:500',
            'reference' => 'nullable|string|max:255',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'movement_date' => 'required|date',
        ]);

        // Agregar created_by automáticamente
        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['created_by'] = Auth::id();

        // Crear el movimiento
        $movement = InventoryMovement::create($data);

        // Actualizar el stock del producto
        $product = Product::find($request->product_id);
        $product->updateStock();

        return redirect()->route('inventory.index')->with('success', 'Movimiento de inventario registrado exitosamente.');
    }

    /**
     * Display movements history.
     */
    public function movementsHistory()
    {
        $movements = InventoryMovement::with(['product', 'user', 'supplier'])
            ->latest()
            ->paginate(20);
            
        return view('inventory.movements.history', compact('movements'));
    }

    /**
     * Display low stock report.
     */
    public function lowStockReport()
    {
        $products = Product::whereRaw('stock <= min_stock')
            ->orderByRaw('stock / min_stock')
            ->get();
            
        return view('inventory.reports.low-stock', compact('products'));
    }

    /**
     * Display inventory valuation.
     */
    public function inventoryValuation()
    {
        $products = Product::with('inventoryMovements')
            ->get()
            ->map(function($product) {
                $lastCost = $product->inventoryMovements()
                    ->whereNotNull('unit_cost')
                    ->latest()
                    ->first();
                    
                $product->last_unit_cost = $lastCost ? $lastCost->unit_cost : 0;
                $product->valuation = $product->stock * $product->last_unit_cost;
                return $product;
            });
            
        $totalValuation = $products->sum('valuation');
            
        return view('inventory.reports.valuation', compact('products', 'totalValuation'));
    }
}
