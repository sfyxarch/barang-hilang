<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    private function adminDashboard()
    {
        return view('dashboard.admin', [
            'total' => Barang::count(),
            'hilang' => Barang::where('status', 'hilang')->count(),
            'ditemukan' => Barang::where('status', 'ditemukan')->count(),
            'dikembalikan' => Barang::where('status', 'dikembalikan')->count(),
            'laporan' => Barang::with('user')
                            ->latest()
                            ->paginate(10),
        ]);
    }

    private function userDashboard()
    {
        $userId = auth()->id();

        return view('dashboard.user', [
            'total' => Barang::where('user_id', $userId)->count(),
            'hilang' => Barang::where('user_id', $userId)
                                ->where('status', 'hilang')->count(),
            'ditemukan' => Barang::where('user_id', $userId)
                                   ->where('status', 'ditemukan')->count(),
            'dikembalikan' => Barang::where('user_id', $userId)
                                     ->where('status', 'dikembalikan')->count(),
            'laporanSaya' => Barang::where('user_id', $userId)
                                ->latest()
                                ->paginate(5)
        ]);
    }
}
