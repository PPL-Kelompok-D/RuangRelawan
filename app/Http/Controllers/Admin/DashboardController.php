<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRelawan = DB::table('users')
            ->where('role', 'user')
            ->count();

        $totalKomunitas = DB::table('communities')
            ->count();

        $kegiatanAktif = DB::table('activities')
            ->where('status_aktivitas', 'dipublikasikan')
            ->count();

        $menungguVerifikasi = DB::table('activities')
            ->where('status_aktivitas', 'menunggu_verifikasi')
            ->count();

        $kegiatanSelesai = DB::table('activities')
            ->where('status_aktivitas', 'selesai')
            ->count();

        $totalPendaftaran = DB::table('applications')
            ->count();

        return view('admin.dashboard', compact(
            'totalRelawan',
            'totalKomunitas',
            'kegiatanAktif',
            'menungguVerifikasi',
            'kegiatanSelesai',
            'totalPendaftaran'
        ));
    }
}
