<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Mendaftarkan relawan pada aktivitas.
     */
    public function store(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()?->role === 'user', 403);

        $validated = $request->validate([
            'motivation' => ['nullable', 'string', 'max:3000'],
        ]);

        DB::transaction(function () use ($request, $id, $validated) {

            $activity = DB::table('activities')
                ->where('id', $id)
                ->where('status_aktivitas', 'dipublikasikan')
                ->lockForUpdate()
                ->first();

            if (!$activity) {
                throw ValidationException::withMessages([
                    'application' => 'Aktivitas tidak ditemukan atau belum dipublikasikan.',
                ]);
            }

            if (
                $activity->batas_pendaftaran &&
                now()->gt($activity->batas_pendaftaran)
            ) {
                throw ValidationException::withMessages([
                    'application' => 'Batas pendaftaran aktivitas ini sudah lewat.',
                ]);
            }

            $duplicate = DB::table('applications')
                ->where('activity_id', $id)
                ->where('applicant_id', $request->user()->id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'application' => 'Anda sudah mendaftar pada aktivitas ini.',
                ]);
            }

            $acceptedCount = DB::table('applications')
                ->where('activity_id', $id)
                ->where('status', 'diterima')
                ->count();

            if (
                $activity->kuota_relawan !== null &&
                $acceptedCount >= $activity->kuota_relawan
            ) {
                throw ValidationException::withMessages([
                    'application' => 'Kuota relawan untuk aktivitas ini sudah penuh.',
                ]);
            }

            DB::table('applications')->insert([
                'activity_id' => $id,
                'applicant_id' => $request->user()->id,
                'motivation' => $validated['motivation'] ?? null,
                'status' => 'menunggu',
                'tanggal_keputusan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('user.my-activities')
            ->with('success', 'Pendaftaran Anda berhasil dikirim.');
    }

    /**
     * Menampilkan riwayat pendaftaran dan donasi relawan.
     */
    public function myActivities(Request $request): View
    {
        abort_unless($request->user()?->role === 'user', 403);

        $user = $request->user();

        $applications = $user->applications()
            ->with(['activity.community', 'activity.category'])
            ->latest()
            ->paginate(8, ['*'], 'applications_page')
            ->withQueryString();

        $donations = $user->donations()
            ->with(['activity.community'])
            ->latest()
            ->paginate(8, ['*'], 'donations_page')
            ->withQueryString();

        $tab = $request->query('tab', 'applications');

        if (!in_array($tab, ['applications', 'donations'], true)) {
            $tab = 'applications';
        }

        return view('user.my_activities', compact(
            'applications',
            'donations',
            'tab',
            'user'
        ));
    }
}
