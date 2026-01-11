<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan semua order (B2B Orders)
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'payment']);

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'belum_bayar') {
                $query->where(function($q) {
                    $q->where('status', 'belum_dibayar')
                      ->orWhere('payment_status', 'menunggu_pembayaran');
                });
            } else {
                $query->where('status', $request->status);
            }
        }

        // Filter by payment status
        if ($request->filled('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by user (supplier/dropshipper)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by user role
        if ($request->filled('user_role')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('role', $request->user_role);
            });
        }

        // Search by order code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        // Get counts for summary
        $counts = [
            'all' => Order::count(),
            'belum_bayar' => Order::where('payment_status', 'menunggu_pembayaran')->count(),
            'dikemas' => Order::where('status', 'dikemas')->count(),
            'dikirim' => Order::where('status', 'dikirim')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'dibatalkan' => Order::where('status', 'dibatalkan')->count(),
        ];

        // Get users for filter dropdown
        $users = User::whereIn('role', ['supplier', 'dropshipper'])
            ->orderBy('name')
            ->get();

        return view('admin.orders.index', compact('orders', 'counts', 'users'));
    }

    /**
     * Detail order
     */
    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'payment', 'transactions'])
            ->findOrFail($id);

        // Calculate platform fee
        $platformFeeRate = config('app.platform_fee_rate', 0.05);
        $platformFee = $order->total * $platformFeeRate;

        return view('admin.orders.show', compact('order', 'platformFee'));
    }

    /**
     * Update status order
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:belum_dibayar,dikemas,dikirim,selesai,dibatalkan',
        ]);

        $order = Order::findOrFail($id);
        
        // Update status
        $order->update([
            'status' => $request->status,
        ]);

        // Jika status dibatalkan, update payment status menjadi gagal
        if ($request->status === 'dibatalkan' && $order->payment_status === 'menunggu_pembayaran') {
            $order->update([
                'payment_status' => 'gagal',
            ]);
        }

        return back()->with('success', 'Status order berhasil diupdate.');
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:menunggu_pembayaran,lunas,gagal',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diupdate.');
    }
}
