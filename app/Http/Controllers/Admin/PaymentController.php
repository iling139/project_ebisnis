<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * Menampilkan status pembayaran Midtrans
     */
    public function index(Request $request)
    {
        $query = Payment::with(['order.user', 'transactions']);

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by order payment status
        if ($request->filled('payment_status')) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        // Search by order code or midtrans order id
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('midtrans_order_id', 'like', "%{$search}%")
                  ->orWhereHas('order', function($q) use ($search) {
                      $q->where('order_code', 'like', "%{$search}%");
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

        $payments = $query->latest()->paginate(15)->withQueryString();

        // Summary statistics
        $summary = [
            'total' => Payment::count(),
            'menunggu_pembayaran' => Payment::where('status', 'menunggu_pembayaran')->count(),
            'lunas' => Payment::where('status', 'lunas')->orWhereHas('order', function($q) {
                $q->where('payment_status', 'lunas');
            })->count(),
            'gagal' => Payment::where('status', 'gagal')->orWhereHas('order', function($q) {
                $q->where('payment_status', 'gagal');
            })->count(),
        ];

        return view('admin.payments.index', compact('payments', 'summary'));
    }

    /**
     * Detail transaksi pembayaran
     */
    public function show($id)
    {
        $payment = Payment::with(['order.user', 'order.items.product', 'transactions'])
            ->findOrFail($id);

        // Get latest transaction from Midtrans if available
        $midtransData = null;
        if ($payment->midtrans_order_id) {
            try {
                $midtransData = $this->checkMidtransStatus($payment->midtrans_order_id);
            } catch (\Exception $e) {
                // Silently fail if Midtrans API is unavailable
            }
        }

        return view('admin.payments.show', compact('payment', 'midtransData'));
    }

    /**
     * Check status pembayaran dari Midtrans API
     */
    public function checkStatus($id)
    {
        $payment = Payment::findOrFail($id);

        if (!$payment->midtrans_order_id) {
            return back()->with('error', 'Midtrans Order ID tidak ditemukan.');
        }

        try {
            $midtransData = $this->checkMidtransStatus($payment->midtrans_order_id);

            // Update payment status berdasarkan response Midtrans
            if (isset($midtransData['transaction_status'])) {
                $transactionStatus = $midtransData['transaction_status'];
                
                $statusMapping = [
                    'settlement' => 'lunas',
                    'capture' => 'lunas',
                    'pending' => 'menunggu_pembayaran',
                    'deny' => 'gagal',
                    'cancel' => 'gagal',
                    'expire' => 'gagal',
                    'failure' => 'gagal',
                ];

                $newStatus = $statusMapping[$transactionStatus] ?? 'menunggu_pembayaran';
                
                $payment->update(['status' => $newStatus]);
                
                // Update order payment status
                $payment->order->update(['payment_status' => $newStatus]);

                // Create transaction record if not exists
                Transaction::updateOrCreate(
                    [
                        'payment_id' => $payment->id,
                        'midtrans_order_id' => $payment->midtrans_order_id,
                    ],
                    [
                        'order_id' => $payment->order_id,
                        'transaction_id' => $midtransData['transaction_id'] ?? null,
                        'amount' => $midtransData['gross_amount'] ?? $payment->order->total,
                        'payment_type' => $midtransData['payment_type'] ?? null,
                        'status' => $transactionStatus,
                        'raw_response' => $midtransData,
                    ]
                );

                return back()->with('success', 'Status pembayaran berhasil diperbarui dari Midtrans.');
            }

            return back()->with('info', 'Status pembayaran sudah up-to-date.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memeriksa status Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Helper method untuk check status di Midtrans
     */
    private function checkMidtransStatus($orderId)
    {
        $serverKey = config('midtrans.server_key');
        $isProduction = config('midtrans.is_production', false);
        
        if (empty($serverKey)) {
            throw new \Exception('Midtrans server key tidak dikonfigurasi.');
        }
        
        $baseUrl = $isProduction 
            ? 'https://api.midtrans.com' 
            : 'https://api.sandbox.midtrans.com';

        // Midtrans menggunakan Basic Auth dengan server key sebagai username dan password kosong
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])
        ->withBasicAuth($serverKey, '')
        ->get("{$baseUrl}/v2/{$orderId}/status");

        if ($response->failed()) {
            $errorBody = $response->json();
            $errorMessage = isset($errorBody['status_message']) 
                ? $errorBody['status_message'] 
                : $response->body();
            throw new \Exception('Midtrans API error: ' . $errorMessage);
        }

        return $response->json();
    }
}
