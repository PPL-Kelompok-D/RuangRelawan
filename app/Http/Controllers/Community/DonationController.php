
<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DonationController extends Controller
{
    public function index(Request $request, int $activityId): View
    {
        $community = $request->user()->community()->firstOrFail();

        $activity = $community->activities()->findOrFail($activityId);

        $donations = $activity->donations()
            ->with('user')
            ->latest()
            ->paginate(12);

        $totalDonasi = $activity->donations()
            ->where('status', 'diterima')
            ->sum('amount');

        $persenDonasi = $activity->target_donasi > 0
            ? min(100, round(
                ($totalDonasi / $activity->target_donasi) * 100
            ))
            : 0;

        $user = $request->user();

        return view(
            'community.donations.index',
            compact(
                'activity',
                'donations',
                'persenDonasi',
                'totalDonasi',
                'user'
            )
        );
    }

    /**
     * Memeriksa bukti transfer dan memperbarui status donasi.
     */
    public function decide(
        Request $request,
        int $donationId
    ): RedirectResponse {
        $community = $request->user()->community()->firstOrFail();

        $data = $request->validate([
            'decision' => [
                'required',
                'in:diterima,ditolak',
            ],
            'review_note' => [
                'required_if:decision,ditolak',
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $donation = DB::transaction(function () use (
            $community,
            $donationId,
            $data,
            $request
        ) {
            $donation = Donation::query()
                ->whereHas('activity', function ($query) use ($community) {
                    $query->where('community_id', $community->id);
                })
                ->where('status', 'menunggu_pemeriksaan')
                ->lockForUpdate()
                ->findOrFail($donationId);

            $donation->update([
                'status' => $data['decision'],
                'review_note' => $data['decision'] === 'ditolak'
                    ? $data['review_note']
                    : null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return $donation;
        });

        return redirect()
            ->route(
                'community.donations.index',
                $donation->activity_id
            )
            ->with(
                'success',
                'Status transfer donasi berhasil diperbarui.'
            );
    }

    /**
     * Mempertahankan kompatibilitas dengan form verifikasi yang digunakan.
     */
    public function verify(
        Request $request,
        int $donationId
    ): RedirectResponse {
        if (! $request->filled('decision')) {
            $request->merge([
                'decision' => $request->input('status_donasi'),
            ]);
        }

        return $this->decide($request, $donationId);
    }

    /**
     * Menampilkan bukti transfer hanya kepada Community pemilik aktivitas.
     */
    public function proof(
        Request $request,
        int $donationId
    ): BinaryFileResponse {
        $community = $request->user()->community()->firstOrFail();

        $donation = Donation::query()
            ->whereHas('activity', function ($query) use ($community) {
                $query->where('community_id', $community->id);
            })
            ->findOrFail($donationId);

        $disk = Storage::disk('local');

        abort_unless(
            $donation->proof_path &&
            $disk->exists($donation->proof_path),
            404,
            'File bukti transfer tidak ditemukan.'
        );

        return response()->file(
            $disk->path($donation->proof_path)
        );
    }
}
