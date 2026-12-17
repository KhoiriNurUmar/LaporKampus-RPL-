<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard berdasarkan role pengguna.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $complaintsQuery = Complaint::query();

        // Batasi data berdasarkan role pengguna.
        if ($user->role === 'mahasiswa') {
            $complaintsQuery->where('user_id', $user->id);
        } elseif ($user->role === 'petugas') {
            $complaintsQuery->where('assigned_to_user_id', $user->id);
        }

        // Menghitung statistik laporan.
        $stats = [
            'total' => (clone $complaintsQuery)->count(),

            'menunggu_verifikasi' => (clone $complaintsQuery)
                ->where('status', 'menunggu_verifikasi')
                ->count(),

            'diproses' => (clone $complaintsQuery)
                ->where('status', 'diproses')
                ->count(),

            'selesai' => (clone $complaintsQuery)
                ->where('status', 'selesai')
                ->count(),

            'ditolak' => (clone $complaintsQuery)
                ->where('status', 'ditolak')
                ->count(),
        ];

        // Statistik tambahan khusus admin.
        $additionalStats = [];

        if ($user->role === 'admin') {
            $additionalStats = [
                'total_users' => User::count(),
                'total_categories' => Category::count(),
            ];
        }

        return view('dashboard.index', compact(
            'user',
            'stats',
            'additionalStats'
        ));
    }
}
