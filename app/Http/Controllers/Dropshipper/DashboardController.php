<?php

namespace App\Http\Controllers\Dropshipper;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dropshipper
     * Sprint 1: masih menampilkan data produk & kategori
     */
    public function index()
    {
        /**
         * Ambil produk dengan stok terbanyak
         * - with('category') → eager loading agar tidak N+1 query
         * - status active → hanya produk aktif
         */
        $topProducts = Product::with(['category', 'primaryImage'])
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->orderBy('stock', 'desc')
            ->take(6)
            ->get();

        /**
         * Ambil beberapa kategori untuk ditampilkan di dashboard
         */
        $categories = Category::where('active', true)
            ->orderBy('name')
            ->take(8)
            ->get();

        /**
         * Ambil statistik pesanan user
         */
        $userId = Auth::id();
        $orderStats = [
            'belum_dibayar' => Order::where('user_id', $userId)
                ->where('payment_status', 'menunggu_pembayaran')
                ->count(),
            'dikemas' => Order::where('user_id', $userId)
                ->where('status', 'dikemas')
                ->count(),
            'dikirim' => Order::where('user_id', $userId)
                ->where('status', 'dikirim')
                ->count(),
            'selesai' => Order::where('user_id', $userId)
                ->where('status', 'selesai')
                ->count(),
        ];

        /**
         * Ambil cart count (jumlah item di cart yang belum dibayar)
         */
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;

        /**
         * Ambil user data untuk display initials
         */
        $user = Auth::user();

        /**
         * Kirim semua data ke view dashboard
         */
        return view('dropshipper.dashboard', [
            'topProducts' => $topProducts,
            'categories' => $categories,
            'orderStats' => $orderStats,
            'cartCount' => $cartCount,
            'user' => $user,
        ]);
    }

    public function profile()
    {
        /**
         * Ambil cart count dan user untuk navbar
         */
        $userId = Auth::id();
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
        $user = Auth::user();

        return view('dropshipper.profile', compact('cartCount', 'user'));
    }

    public function tracking()
    {
        /**
         * Ambil cart count dan user untuk navbar
         */
        $userId = Auth::id();
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
        $user = Auth::user();

        return view('dropshipper.tracking', compact('cartCount', 'user'));
    }

    public function reports()
    {
        /**
         * Ambil cart count dan user untuk navbar
         */
        $userId = Auth::id();
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
        $user = Auth::user();

        return view('dropshipper.reports', compact('cartCount', 'user'));
    }
}
