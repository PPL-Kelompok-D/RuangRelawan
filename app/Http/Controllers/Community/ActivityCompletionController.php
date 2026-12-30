<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityCompletionController extends Controller
{
    public function create(Request $request, int $activityId): View
    {
        $community = $request->user()->community;
        abort_unless($community, 403, 'Akun ini tidak memiliki profil komunitas.');

        $activity = Activity::query()
            ->with('completion')
            ->where('id', $activityId)
            ->where('community_id', $community->id)
            ->firstOrFail();

        if ($activity->status_aktivitas === 'selesai') {
            return redirect()->route('community.my-activities')
                ->with('info', 'Aktivitas ini sudah diselesaikan.');
        }

        abort_unless(
            $activity->status_aktivitas === 'dipublikasikan',
            403,
            'Hanya aktivitas yang berstatus dipublikasikan yang dapat diajukan penyelesaiannya.'
        );

        abort_if($activity->completion, 409, 'Dokumentasi penyelesaian sudah pernah diajukan.');

        $user = $request->user();

        return view('community.activities.completion', compact('activity', 'user'));
    }

    public function store(Request $request, int $activityId): RedirectResponse
    {
        $community = $request->user()->community;
        abort_unless($community, 403, 'Akun ini tidak memiliki profil komunitas.');

        $activity = Activity::query()
            ->where('id', $activityId)
            ->where('community_id', $community->id)
            ->firstOrFail();

        if ($activity->status_aktivitas === 'selesai') {
            return redirect()->route('community.my-activities')
                ->with('info', 'Aktivitas ini sudah diselesaikan.');
        }

        abort_unless(
            $activity->status_aktivitas === 'dipublikasikan',
            403,
            'Hanya aktivitas yang berstatus dipublikasikan yang dapat diajukan penyelesaiannya.'
        );

        if ($activity->completion()->exists()) {
            throw ValidationException::withMessages([
                'completion' => 'Dokumentasi penyelesaian aktivitas ini sudah pernah diajukan.'
            ]);
        }

        $data = $request->validate([
            'summary' => ['required', 'string', 'min:20', 'max:5000'],
            'hasil_aktual' => ['required', 'string', 'min:10', 'max:5000'],
            'documentation' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $path = $request->file('documentation')->store('activity-completions', 'local');

        $activity->completion()->create([
            'submitted_by' => $request->user()->id,
            'summary' => $data['summary'],
            'hasil_aktual' => $data['hasil_aktual'],
            'documentation_path' => $path,
            'submitted_at' => now(),
        ]);

        $activity->update(['status_aktivitas' => 'selesai']);

        return redirect()->route('community.my-activities')
            ->with('success', 'Penyelesaian dan dokumentasi aktivitas berhasil diajukan.');
    }

    public function document(Request $request, int $activityId): StreamedResponse
    {
        $community = $request->user()->community()->firstOrFail();
        $activity = $community->activities()->with('completion')->findOrFail($activityId);

        abort_unless($activity->completion, 404);

        return Storage::disk('local')->download($activity->completion->documentation_path);
    }
}