<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = \App\Models\Order::latest()->get();
    return view('admin.orders.index', compact('orders'));
    }

    public function dashboard(){
    $totalOrders = \App\Models\Order::count();
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
    $completedOrders = \App\Models\Order::where('status', 'finished')->count();
    $totalRevenue = Order::where('status', 'finished')->sum('total_price');
 $recentOrders = Order::latest()->take(10)->get();
    $chartLabels = collect(range(5, 0))->map(

        fn($i) => now()->subMonths($i)->format('M Y')

    )->values();


    $chartData = collect(range(5, 0))->map(

        fn($i) => Order::where('status', 'finished')

            ->whereMonth('created_at', now()->subMonths($i)->month)

            ->whereYear('created_at', now()->subMonths($i)->year)

            ->sum('total_price')

    )->values();
    
    return view('admin.dashboard', compact('totalOrders','pendingOrders', 'completedOrders', 'totalRevenue', 'recentOrders', 'chartLabels', 'chartData'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
    $order->update(['status' => $request->status]);
    return back()->with('success', 'Status diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
