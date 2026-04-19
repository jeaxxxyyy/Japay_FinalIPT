<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        return redirect()->route('orders.index');
    }

    public function index()
    {
        $orders = Order::query()
            ->with('user')
            ->latest()
            ->get()
            ->map(fn (Order $order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'customer' => $order->user?->name ?? 'Unknown',
                'product' => $order->product_name,
                'qty' => 1,
                'amount' => (float) $order->amount,
                'date' => $order->ordered_at?->format('Y-m-d') ?? $order->created_at?->format('Y-m-d'),
                'status' => ucfirst($order->status),
            ]);

        return view('admin.orders.index', [
            'orders' => $orders,
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'ordered_at' => 'nullable|date',
        ]);

        $nextId = Order::max('id') + 1;

        Order::create([
            'user_id' => $validated['user_id'],
            'order_number' => 'ORD-' . str_pad((string) $nextId, 5, '0', STR_PAD_LEFT),
            'product_name' => $validated['product_name'],
            'amount' => $validated['amount'],
            'status' => strtolower($validated['status']),
            'ordered_at' => $validated['ordered_at'] ?? now(),
        ]);

        return back()->with('success', 'Order added!');
    }

    public function show(Order $order)
    {
        $order->load('user');

        return response()->json([
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer' => $order->user?->name,
            'product_name' => $order->product_name,
            'amount' => $order->amount,
            'status' => $order->status,
            'ordered_at' => $order->ordered_at,
        ]);
    }

    public function edit(Order $order)
    {
        return $this->show($order);
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'ordered_at' => 'nullable|date',
        ]);

        $order->update([
            'product_name' => $validated['product_name'],
            'amount' => $validated['amount'],
            'status' => strtolower($validated['status']),
            'ordered_at' => $validated['ordered_at'] ?? $order->ordered_at,
        ]);

        return back()->with('success', 'Order updated!');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back()->with('error', 'Order deleted');
    }
}
