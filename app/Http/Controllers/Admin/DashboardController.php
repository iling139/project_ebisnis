<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin - Menampilkan ringkasan operasional
     */
    public function index()
    {
        // 1. Ringkasan Order
        $orderSummary = [
            'total' => Order::count(),
            'belum_dibayar' => Order::where('status', 'belum_dibayar')
                ->orWhere('payment_status', 'menunggu_pembayaran')
                ->count(),
            'dikemas' => Order::where('status', 'dikemas')->count(),
            'dikirim' => Order::where('status', 'dikirim')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'dibatalkan' => Order::where('status', 'dibatalkan')->count(),
        ];

        // 2. Status Pembayaran
        $paymentStatus = [
            'menunggu_pembayaran' => Order::where('payment_status', 'menunggu_pembayaran')->count(),
            'lunas' => Order::where('payment_status', 'lunas')->count(),
            'gagal' => Order::where('payment_status', 'gagal')->count(),
        ];

        // 3. Total Transaksi
        $totalTransactions = [
            'total_revenue' => Order::where('payment_status', 'lunas')->sum('total'),
            'total_orders' => Order::where('payment_status', 'lunas')->count(),
            'this_month' => Order::where('payment_status', 'lunas')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'),
            'last_month' => Order::where('payment_status', 'lunas')
                ->whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->sum('total'),
        ];

        // Hitung growth
        $revenueGrowth = 0;
        if ($totalTransactions['last_month'] > 0) {
            $revenueGrowth = (($totalTransactions['this_month'] - $totalTransactions['last_month']) / $totalTransactions['last_month']) * 100;
        } elseif ($totalTransactions['this_month'] > 0) {
            $revenueGrowth = 100;
        }

        // 4. Biaya Platform Terkumpul
        $platformFeeRate = (float) env('PLATFORM_FEE_RATE', 0.05); // Default 5%
        $platformFees = [
            'total' => $totalTransactions['total_revenue'] * $platformFeeRate,
            'this_month' => $totalTransactions['this_month'] * $platformFeeRate,
            'rate' => $platformFeeRate * 100, // Convert to percentage for display
        ];

        // 5. Statistik Pengguna
        $userStats = [
            'total_suppliers' => User::where('role', 'supplier')->count(),
            'active_suppliers' => User::where('role', 'supplier')->where('is_active', true)->count(),
            'total_dropshippers' => User::where('role', 'dropshipper')->count(),
            'active_dropshippers' => User::where('role', 'dropshipper')->where('is_active', true)->count(),
        ];

        // 6. Statistik Produk
        $productStats = [
            'total' => Product::count(),
            'active' => Product::where('status', 'active')->count(),
            'low_stock' => Product::where('stock', '<', 10)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        // 7. Order Terbaru (untuk activity feed)
        $recentOrders = Order::with(['user', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        // 8. Trend Pendapatan 7 Hari Terakhir
        $revenueTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayRevenue = Order::whereDate('created_at', $date)
                ->where('payment_status', 'lunas')
                ->sum('total');
            $revenueTrend[] = [
                'date' => $date->format('d/m'),
                'revenue' => $dayRevenue,
            ];
        }

        // 9. Top Products (berdasarkan order items)
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'lunas')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'orderSummary',
            'paymentStatus',
            'totalTransactions',
            'revenueGrowth',
            'platformFees',
            'userStats',
            'productStats',
            'recentOrders',
            'revenueTrend',
            'topProducts'
        ));
    }
}
