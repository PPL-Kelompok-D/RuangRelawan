<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'community', 403);

        $community = $request->user()->community()->firstOrFail();

        // Ambil semua kegiatan milik komunitas yang sedang login.
        $activities = Activity::where('community_id', $community->id);

        // Statistik kegiatan.
        $totalKegiatan = (clone $activities)->count();

        $kegiatanAktif = (clone $activities)
            ->where('status_aktivitas', 'dipublikasikan')
            ->count();

        $menungguVerifikasi = (clone $activities)
            ->where('status_aktivitas', 'menunggu_verifikasi')
            ->count();

        $kegiatanSelesai = (clone $activities)
            ->where('status_aktivitas', 'selesai')
            ->count();

        // Statistik pendaftaran dari kegiatan milik komunitas.
        $totalPendaftar = (clone $activities)
            ->withCount('applications')
            ->get()
            ->sum('applications_count');

        $relawanDiterima = (clone $activities)
            ->withCount([
                'applications' => function ($query) {
                    $query->where('status', 'diterima');
                }
            ])
            ->get()
            ->sum('applications_count');

        // Lima kegiatan terbaru.
        $kegiatanTerbaru = (clone $activities)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('community.dashboard', compact(
            'community',
            'totalKegiatan',
            'kegiatanAktif',
            'menungguVerifikasi',
            'kegiatanSelesai',
            'totalPendaftar',
            'relawanDiterima',
            'kegiatanTerbaru'
        ));
    }
}
