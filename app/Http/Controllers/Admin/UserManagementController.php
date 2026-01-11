<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Menampilkan data supplier
     * Compatible dengan view superadmin/suppliers.blade.php yang sudah ada
     */
    public function suppliers(Request $request)
    {
        $query = User::where('role', 'supplier');

        // Filter status akun
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('created_at', 'desc')->paginate(15);

        // Menggunakan view superadmin/suppliers.blade.php yang sudah ada
        return view('superadmin.suppliers', compact('suppliers'));
    }

    /**
     * Menampilkan data dropshipper
     * Compatible dengan view superadmin/dropshippers.blade.php yang sudah ada
     */
    public function dropshippers(Request $request)
    {
        $query = User::where('role', 'dropshipper');

        // Filter status akun
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $dropshippers = $query->orderBy('created_at', 'desc')->paginate(15);

        // Menggunakan view superadmin/dropshippers.blade.php yang sudah ada
        return view('superadmin.dropshippers', compact('dropshippers'));
    }

    /**
     * Update status akun
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'is_active' => $request->is_active,
        ]);

        return back()->with('success', 'Status akun berhasil diupdate.');
    }
}
