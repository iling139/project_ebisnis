<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlatformFeeController extends Controller
{
    /**
     * Menampilkan pengaturan persentase biaya platform
     */
    public function index()
    {
        // Get current platform fee rate from env or default 5%
        $currentRate = (float) env('PLATFORM_FEE_RATE', 0.05);
        $currentRatePercent = $currentRate * 100;

        // Calculate total platform fees collected
        $totalFees = Order::where('payment_status', 'lunas')
            ->sum(DB::raw('total * ' . $currentRate));

        // Calculate fees this month
        $feesThisMonth = Order::where('payment_status', 'lunas')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum(DB::raw('total * ' . $currentRate));

        // Calculate fees last month
        $feesLastMonth = Order::where('payment_status', 'lunas')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum(DB::raw('total * ' . $currentRate));

        // Growth calculation
        $growth = 0;
        if ($feesLastMonth > 0) {
            $growth = (($feesThisMonth - $feesLastMonth) / $feesLastMonth) * 100;
        } elseif ($feesThisMonth > 0) {
            $growth = 100;
        }

        $stats = [
            'current_rate' => $currentRate,
            'current_rate_percent' => $currentRatePercent,
            'total_fees' => $totalFees,
            'fees_this_month' => $feesThisMonth,
            'fees_last_month' => $feesLastMonth,
            'growth' => $growth,
        ];

        return view('admin.platform-fees.index', compact('stats'));
    }

    /**
     * Update persentase biaya platform
     * Note: Untuk production, lebih baik menyimpan di database atau .env file
     */
    public function updateRate(Request $request)
    {
        $request->validate([
            'platform_fee_rate' => 'required|numeric|min:0|max:100',
        ]);

        $rate = $request->platform_fee_rate / 100; // Convert percentage to decimal

        // Store in .env file (recommended approach)
        // Or better yet, create a settings table in database
        try {
            $envPath = base_path('.env');
            if (file_exists($envPath)) {
                $env = file_get_contents($envPath);
                
                // Update or add PLATFORM_FEE_RATE
                if (strpos($env, 'PLATFORM_FEE_RATE') !== false) {
                    $env = preg_replace(
                        '/PLATFORM_FEE_RATE=.*/',
                        'PLATFORM_FEE_RATE=' . ($request->platform_fee_rate / 100),
                        $env
                    );
                } else {
                    $env .= "\nPLATFORM_FEE_RATE=" . ($request->platform_fee_rate / 100);
                }
                
                file_put_contents($envPath, $env);
            }

            // Update config cache
            if (app()->runningInConsole() || function_exists('artisan')) {
                \Illuminate\Support\Facades\Artisan::call('config:clear');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate konfigurasi: ' . $e->getMessage());
        }

        return back()->with('success', 'Persentase biaya platform berhasil diupdate. Silakan restart aplikasi untuk menerapkan perubahan.');
    }

    /**
     * Riwayat biaya per order
     */
    public function history(Request $request)
    {
        $platformFeeRate = (float) env('PLATFORM_FEE_RATE', 0.05);

        $query = Order::with('user')
            ->where('payment_status', 'lunas')
            ->select('orders.*')
            ->selectRaw('(total * ?) as platform_fee', [$platformFeeRate]);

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

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('orders.created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('orders.created_at', '<=', $request->to_date);
        }

        // Search by order code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('order_code', 'like', "%{$search}%");
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        // Calculate totals
        $totals = [
            'total_revenue' => (clone $query)->sum('total'),
            'total_fees' => (clone $query)->sum(DB::raw('total * ' . $platformFeeRate)),
            'total_orders' => (clone $query)->count(),
        ];

        // Get users for filter
        $users = \App\Models\User::whereIn('role', ['supplier', 'dropshipper'])
            ->orderBy('name')
            ->get();

        return view('admin.platform-fees.history', compact('orders', 'totals', 'users', 'platformFeeRate'));
    }

    /**
     * Export riwayat biaya platform (optional - untuk implementasi selanjutnya)
     */
    public function export(Request $request)
    {
        // Implementation for exporting fee history to Excel/CSV
        // This can be implemented later if needed
        return back()->with('info', 'Fitur export akan segera tersedia.');
    }
}
