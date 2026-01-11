<?php

namespace App\Http\Controllers\Dropshipper;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Halaman katalog produk
     */
    public function catalog(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'primaryImage'])
            ->where('status', 'active');

        // 🔎 SEARCH
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 🏷️ FILTER CATEGORY (checkbox)
        if ($request->filled('categories')) {
            $query->whereIn('category_id', $request->categories);
        }

        // 💰 FILTER HARGA
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // ↕️ SORT (SIAP DIPAKAI, MESKI UI BELUM)
        switch ($request->sort) {
            case 'termurah':
                $query->orderBy('price', 'asc');
                break;
            case 'termahal':
                $query->orderBy('price', 'desc');
                break;
            case 'terbaru':
                $query->orderBy('created_at', 'desc');
                break;
            case 'terlaris':
                $query->orderBy('stock', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        // 📦 PAGINATION
        $topProducts = $query->paginate(12)->withQueryString();

        // 📂 CATEGORY LIST
        $categories = Category::where('active', true)->orderBy('name')->get();

        /**
         * Ambil cart count (jumlah item di cart yang belum dibayar)
         */
        $userId = Auth::id();
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;

        /**
         * Ambil user data untuk display initials
         */
        $user = Auth::user();

        return view('dropshipper.catalog', compact(
            'topProducts',
            'categories',
            'cartCount',
            'user'
        ));
    }

    /**
     * Detail produk
     */
    public function show($id)
    {
        $product = Product::with(['category', 'primaryImage'])
            ->where('status', 'active')
            ->findOrFail($id);
        
        /**
         * Ambil cart count (jumlah item di cart yang belum dibayar)
         */
        $userId = Auth::id();
        $cart = Order::with('items')
            ->where('user_id', $userId)
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;

        /**
         * Ambil user data untuk display initials
         */
        $user = Auth::user();

        return view('dropshipper.product-show', compact(
            'product',
            'cartCount',
            'user'
        ));
    }
}
