<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DonationController extends Controller
{
    public function create(Request $request, int $id): View
    {
        abort_unless($request->user()->role === 'user', 403);

        $activity = Activity::query()
            ->with('community')
            ->where('status_aktivitas', 'dipublikasikan')
            ->where('donasi_aktif', true)
            ->findOrFail($id);

        $totalDonasi = $activity->donations()
            ->where('status', 'diterima')
            ->sum('amount');

        $user = $request->user();

        return view('user.donations.create', compact(
            'activity',
            'totalDonasi',
            'user'
        ));
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        abort_unless($request->user()->role === 'user', 403);

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1000', 'max:999999999999'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $activity = Activity::query()
            ->where('status_aktivitas', 'dipublikasikan')
            ->where('donasi_aktif', true)
            ->findOrFail($id);

        $proofPath = $request->file('proof')
            ->store('donation-proofs', 'local');

        $activity->donations()->create([
            'user_id' => $request->user()->id,
            'amount' => $data['amount'],
            'proof_path' => $proofPath,
        ]);

        return redirect()
            ->route('user.my-activities', ['tab' => 'donations'])
            ->with(
                'success',
                'Bukti transfer berhasil dikirim dan menunggu pemeriksaan komunitas.'
            );
    }

    public function proof(Request $request, Donation $donation): BinaryFileResponse
    {
        abort_unless($request->user()->id === $donation->user_id, 403);

        $disk = Storage::disk('local');

        abort_unless(
            $donation->proof_path && $disk->exists($donation->proof_path),
            404,
            'File bukti transfer tidak ditemukan.'
        );

        return response()->file($disk->path($donation->proof_path));
    }
}