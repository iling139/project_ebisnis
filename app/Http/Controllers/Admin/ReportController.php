<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Laporan transaksi
     */
    public function transactions(Request $request)
    {
        // Default: bulan terakhir
        $fromDate = $request->filled('from_date') 
            ? Carbon::parse($request->from_date) 
            : Carbon::now()->subMonth();
        $toDate = $request->filled('to_date') 
            ? Carbon::parse($request->to_date) 
            : Carbon::now();

        $query = Order::with(['user', 'items.product'])
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->where('payment_status', 'lunas');

        // Filter berdasarkan supplier/dropshipper
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan role
        if ($request->filled('user_role')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('role', $request->user_role);
            });
        }

        // Summary
        $summary = [
            'total_transaksi' => (clone $query)->count(),
            'total_revenue' => (clone $query)->sum('total'),
            'total_produk_terjual' => OrderItem::whereHas('order', function($q) use ($fromDate, $toDate, $query) {
                $q->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
                if ($request->filled('user_id')) {
                    $q->where('user_id', $request->user_id);
                }
            })->sum('quantity'),
            'rata_rata_transaksi' => (clone $query)->avg('total'),
        ];

        // Data per tanggal
        $reportData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(DISTINCT user_id) as unique_users')
            )
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->where('payment_status', 'lunas')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        // Data untuk filter
        $users = User::whereIn('role', ['supplier', 'dropshipper'])->orderBy('name')->get();

        return view('admin.reports.transactions', compact(
            'summary', 
            'reportData', 
            'fromDate', 
            'toDate', 
            'users'
        ));
    }

    /**
     * Laporan supplier
     */
    public function suppliers(Request $request)
    {
        // Default: bulan terakhir
        $fromDate = $request->filled('from_date') 
            ? Carbon::parse($request->from_date) 
            : Carbon::now()->subMonth();
        $toDate = $request->filled('to_date') 
            ? Carbon::parse($request->to_date) 
            : Carbon::now();

        $query = User::where('role', 'supplier')
            ->withCount(['orders as total_orders' => function($q) use ($fromDate, $toDate) {
                $q->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
            }])
            ->with(['products' => function($q) {
                $q->withCount('orderItems');
            }]);

        // Filter aktif/tidak aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->get()->map(function($supplier) use ($fromDate, $toDate) {
            // Hitung total produk terjual
            $totalProductsSold = OrderItem::whereHas('order', function($q) use ($supplier, $fromDate, $toDate) {
                $q->where('user_id', $supplier->id)
                  ->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
            })->sum('quantity');

            // Hitung total revenue dari produk supplier
            $totalRevenue = OrderItem::whereHas('order', function($q) use ($fromDate, $toDate) {
                $q->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
            })
            ->whereHas('product', function($q) use ($supplier) {
                $q->where('user_id', $supplier->id);
            })
            ->sum(DB::raw('quantity * price'));

            $supplier->total_products_sold = $totalProductsSold;
            $supplier->total_revenue = $totalRevenue;
            $supplier->active_products = $supplier->products->where('status', 'active')->count();
            
            return $supplier;
        })->sortByDesc('total_revenue')->values();

        // Pagination manual
        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $currentItems = $suppliers->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $suppliers = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $suppliers->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.reports.suppliers', compact('suppliers', 'fromDate', 'toDate'));
    }

    /**
     * Laporan dropshipper
     */
    public function dropshippers(Request $request)
    {
        // Default: bulan terakhir
        $fromDate = $request->filled('from_date') 
            ? Carbon::parse($request->from_date) 
            : Carbon::now()->subMonth();
        $toDate = $request->filled('to_date') 
            ? Carbon::parse($request->to_date) 
            : Carbon::now();

        $query = User::where('role', 'dropshipper')
            ->withCount(['orders as total_orders' => function($q) use ($fromDate, $toDate) {
                $q->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
            }]);

        // Filter aktif/tidak aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $dropshippers = $query->get()->map(function($dropshipper) use ($fromDate, $toDate) {
            // Hitung total belanja
            $totalSpent = Order::where('user_id', $dropshipper->id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('payment_status', 'lunas')
                ->sum('total');

            // Hitung total produk dibeli
            $totalProductsBought = OrderItem::whereHas('order', function($q) use ($dropshipper, $fromDate, $toDate) {
                $q->where('user_id', $dropshipper->id)
                  ->whereBetween('created_at', [$fromDate, $toDate])
                  ->where('payment_status', 'lunas');
            })->sum('quantity');

            // Hitung rata-rata order
            $avgOrderValue = $dropshipper->total_orders > 0 
                ? $totalSpent / $dropshipper->total_orders 
                : 0;

            $dropshipper->total_spent = $totalSpent;
            $dropshipper->total_products_bought = $totalProductsBought;
            $dropshipper->avg_order_value = $avgOrderValue;
            
            return $dropshipper;
        })->sortByDesc('total_spent')->values();

        // Pagination manual
        $currentPage = $request->get('page', 1);
        $perPage = 15;
        $currentItems = $dropshippers->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $dropshippers = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $dropshippers->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('admin.reports.dropshippers', compact('dropshippers', 'fromDate', 'toDate'));
    }
}
