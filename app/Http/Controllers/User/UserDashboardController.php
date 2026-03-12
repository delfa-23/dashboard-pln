<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $pekerjaan = $request->user()
            ->pekerjaan()
            ->latest()
            ->get();

        // Statistik
        $totalPekerjaan = $pekerjaan->count();

        $totalRutin = $pekerjaan->where('type', 'rutin')->count();
        $totalNonRutin = $pekerjaan->where('type', 'non_rutin')->count();
        $totalLainnya = $pekerjaan->where('type', 'lainnya')->count();

        return view('user.dashboard', compact(
            'pekerjaan',
            'totalPekerjaan',
            'totalRutin',
            'totalNonRutin',
            'totalLainnya'
        ));
    }
}
