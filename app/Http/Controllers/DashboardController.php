<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'superadmin') {
            $data = [
                'total_permintaan' => Permintaan::count(),
                'pending' => Permintaan::where('status', 'pending')->count(),
                'disetujui' => Permintaan::where('status', 'disetujui')->count(),
                'total_bidang' => Bidang::count(),
                'total_user' => User::count(),
            ];
        } else {
            $data = [
                'total_permintaan' => Permintaan::where('bidang_asal_id', $user->bidang_id)->count(),
                'pending' => Permintaan::where('bidang_asal_id', $user->bidang_id)->where('status', 'pending')->count(),
                'disetujui' => Permintaan::where('bidang_asal_id', $user->bidang_id)->where('status', 'disetujui')->count(),
            ];
        }

        return view('dashboard', compact('data'));
    }
}
