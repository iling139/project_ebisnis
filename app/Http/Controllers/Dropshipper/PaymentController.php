<?php

namespace App\Http\Controllers\Dropshipper;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false; // sandbox
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // 1️⃣ Daftar pembayaran (BELUM LUNAS)
    public function index()
    {
        $orders = Order::with(['payment', 'items.product'])
            ->where('user_id', auth()->id())
            ->where('payment_status', 'menunggu_pembayaran')
            ->latest()
            ->get();

        /**
         * Ambil cart count dan user untuk navbar
         */
        $cart = Order::with('items')
            ->where('user_id', auth()->id())
            ->where('status', 'belum_dibayar')
            ->first();
        
        $cartCount = $cart ? $cart->items->sum('quantity') : 0;
        $user = Auth::user();

        return view('dropshipper.payments', compact('orders', 'cartCount', 'user'));
    }

    // 2️⃣ Halaman bayar (Snap)
    public function pay(Request $request, Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        abort_if($order->status !== 'belum_dibayar', 400, 'Pesanan sudah diproses');

        // Pastikan order punya items
        if ($order->items->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak memiliki item'
            ], 400);
        }

        // Pastikan total > 0
        if ($order->total <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Total pesanan tidak valid'
            ], 400);
        }

        // Buat atau update payment record
        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id],
            [
                'midtrans_order_id' => $order->order_code,
                'status' => 'menunggu_pembayaran',
            ]
        );

        // Generate order_id untuk Midtrans (harus unique, tambahkan timestamp jika perlu)
        // Format: order_code-timestamp untuk memastikan unique
        $midtransOrderId = $order->order_code . '-' . time();

        // Siapkan item details untuk Midtrans
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => (string) $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->quantity,
                'name' => $item->product->name ?? 'Product ' . $item->product_id,
            ];
        }

        // Tambahkan discount sebagai item jika ada
        if ($order->discount_amount > 0) {
            $itemDetails[] = [
                'id' => 'DISCOUNT',
                'price' => -(int) $order->discount_amount, // negative untuk discount
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }

        // Buat snap token jika belum ada atau order berubah
        if (!$order->snap_token || $order->snap_token_expired_at < now()) {
            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $order->total,
                ],
                'item_details' => $itemDetails,
                'customer_details' => [
                    'first_name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                    'phone' => auth()->user()->phone ?? '',
                ],
                'callbacks' => [
                    'finish' => route('payment.finish'),
                    'unfinish' => route('payment.unfinish'),
                    'error' => route('payment.error'),
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                
                // Simpan snap token dan midtrans order id
                $order->update([
                    'snap_token' => $snapToken,
                    'snap_token_expired_at' => now()->addHours(24), // Token valid 24 jam
                ]);

                // Update payment dengan midtrans order id
                $payment->update([
                    'midtrans_order_id' => $midtransOrderId,
                ]);
            } catch (\Exception $e) {
                \Log::error('Midtrans Snap Token Error: ' . $e->getMessage());
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal membuat token pembayaran. Silakan coba lagi atau hubungi customer service.'
                ], 500);
            }
        } else {
            $snapToken = $order->snap_token;
            $midtransOrderId = $payment->midtrans_order_id ?? $order->order_code;
        }

        // Return JSON if AJAX request
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
                'order_id' => $midtransOrderId,
            ]);
        }

        return response($snapToken);
    }


}
