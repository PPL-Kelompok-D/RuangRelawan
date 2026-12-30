<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications();

        $totalPendaftaran = (clone $applications)->count();

        $menunggu = (clone $applications)
            ->where('status', 'menunggu')
            ->count();

        $diterima = (clone $applications)
            ->where('status', 'diterima')
            ->count();

        $ditolak = (clone $applications)
            ->where('status', 'ditolak')
            ->count();

        $pendaftaranTerbaru = (clone $applications)
            ->with('activity')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalPendaftaran',
            'menunggu',
            'diterima',
            'ditolak',
            'pendaftaranTerbaru'
        ));
    }
}
