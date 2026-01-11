<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionHistoryController extends Controller
{
    /**
     * Menampilkan seluruh transaksi sistem
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['order.user', 'payment']);

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by payment type
        if ($request->filled('payment_type') && $request->payment_type !== 'all') {
            $query->where('payment_type', $request->payment_type);
        }

        // Filter by supplier/dropshipper
        if ($request->filled('user_id')) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        // Filter by user role
        if ($request->filled('user_role')) {
            $query->whereHas('order.user', function($q) use ($request) {
                $q->where('role', $request->user_role);
            });
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Filter by amount range
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', $request->max_amount);
        }

        // Search by order code or transaction ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('midtrans_order_id', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('order', function($q) use ($search) {
                      $q->where('order_code', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        // Summary statistics
        $summary = [
            'total' => Transaction::count(),
            'settlement' => Transaction::where('status', 'settlement')->orWhere('status', 'capture')->count(),
            'pending' => Transaction::where('status', 'pending')->count(),
            'failed' => Transaction::whereIn('status', ['deny', 'cancel', 'expire', 'failure'])->count(),
            'total_amount' => Transaction::whereIn('status', ['settlement', 'capture'])->sum('amount'),
        ];

        // Get users for filter dropdown
        $users = User::whereIn('role', ['supplier', 'dropshipper'])
            ->orderBy('name')
            ->get();

        // Payment types available
        $paymentTypes = Transaction::whereNotNull('payment_type')
            ->distinct()
            ->pluck('payment_type')
            ->sort()
            ->values();

        return view('admin.transactions.index', compact(
            'transactions',
            'summary',
            'users',
            'paymentTypes'
        ));
    }

    /**
     * Detail transaksi
     */
    public function show($id)
    {
        $transaction = Transaction::with(['order.user', 'order.items.product', 'payment'])
            ->findOrFail($id);

        // Get raw response data
        $rawData = $transaction->raw_response ?? [];

        return view('admin.transactions.show', compact('transaction', 'rawData'));
    }

    /**
     * Filter transaksi berdasarkan periode
     */
    public function filterByPeriod(Request $request)
    {
        $period = $request->get('period', 'all');
        $now = Carbon::now();

        $query = Transaction::with(['order.user', 'payment']);

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', $now->toDateString());
                break;
            case 'week':
                $query->where('created_at', '>=', $now->copy()->startOfWeek());
                break;
            case 'month':
                $query->whereMonth('created_at', $now->month)
                      ->whereYear('created_at', $now->year);
                break;
            case 'year':
                $query->whereYear('created_at', $now->year);
                break;
            case 'custom':
                if ($request->filled('from_date')) {
                    $query->whereDate('created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $query->whereDate('created_at', '<=', $request->to_date);
                }
                break;
            // 'all' - no filter applied
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        // Calculate summary for filtered period
        $summary = [
            'total' => (clone $query)->count(),
            'settlement' => (clone $query)->where('status', 'settlement')->orWhere('status', 'capture')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'failed' => (clone $query)->whereIn('status', ['deny', 'cancel', 'expire', 'failure'])->count(),
            'total_amount' => (clone $query)->whereIn('status', ['settlement', 'capture'])->sum('amount'),
        ];

        $users = User::whereIn('role', ['supplier', 'dropshipper'])
            ->orderBy('name')
            ->get();

        $paymentTypes = Transaction::whereNotNull('payment_type')
            ->distinct()
            ->pluck('payment_type')
            ->sort()
            ->values();

        return view('admin.transactions.index', compact(
            'transactions',
            'summary',
            'users',
            'paymentTypes',
            'period'
        ));
    }
}
