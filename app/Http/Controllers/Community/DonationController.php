<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DonationController extends Controller
{
    public function index(Request $request, int $activityId): View
    {
        $community = $request->user()->community()->firstOrFail();
        $activity = $community->activities()->findOrFail($activityId);
        $donations = $activity->donations()->with('user')->latest()->paginate(12);
        $totalDonasi = $activity->donations()->where('status', 'diterima')->sum('amount');
        $persenDonasi = $activity->target_donasi > 0
            ? min(100, round(($totalDonasi / $activity->target_donasi) * 100))
            : 0;
        $user = $request->user();

        return view('community.donations.index', compact('activity', 'donations', 'persenDonasi', 'totalDonasi', 'user'));
    }

    public function proof(Request $request, int $donationId): BinaryFileResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $donation = Donation::query()
            ->whereHas('activity', fn ($query) => $query->where('community_id', $community->id))
            ->findOrFail($donationId);

        $disk = Storage::disk('local');
        abort_unless($donation->proof_path && $disk->exists($donation->proof_path), 404, 'File bukti transfer tidak ditemukan.');

        return response()->file($disk->path($donation->proof_path));
    }
}
