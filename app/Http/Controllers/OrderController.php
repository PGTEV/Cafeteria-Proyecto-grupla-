<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        
        $orders = Order::with(['items.product', 'user'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('available', true)->get();
        return view('orders.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación base
        $request->validate([
            'type' => 'required|in:dine_in,takeaway',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Validación condicional según el tipo de pedido
        if ($request->type === 'dine_in') {
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'table_number' => 'required|string|max:50',
            ]);
        } else {
            $request->validate([
                'customer_name' => 'nullable|string|max:255',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        // Preparar datos para crear el pedido
        $orderData = [
            'user_id' => $user->id,
            'type' => $request->type,
            'status' => 'pending',
            'notes' => $request->notes,
        ];

        // Asignar customer_name y table_number según el tipo
        if ($request->type === 'dine_in') {
            $orderData['customer_name'] = $request->customer_name;
            $orderData['table_number'] = $request->table_number;
        } else {
            $orderData['customer_name'] = $request->customer_name ?: 'Cliente Takeaway';
            $orderData['table_number'] = null;
        }

        // Crear el pedido
        $order = Order::create($orderData);

        $total = 0;

        // Procesar items del pedido
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            
            if (!$product) {
                continue;
            }

            $subtotal = $product->price * $item['quantity'];

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        // Actualizar el total del pedido
        $order->update(['total' => $total]);

        return redirect()->route('orders.index')->with('success', 'Pedido creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $products = Product::where('available', true)->get();
        $order->load('items.product');
        return view('orders.edit', compact('order', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,delivered',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('orders.index')->with('success', 'Estado del pedido actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pedido eliminado.');
    }
}