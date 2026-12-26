<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityDocumentationController extends Controller
{
    public function index(Request $request, int $activityId): View
    {
        $community = $this->communityFor($request);
        $activity = $community->activities()->findOrFail($activityId);
        $documentations = $activity->documentations()->latest()->paginate(12);
        $user = $request->user();

        return view('community.activities.documentations', compact('activity', 'documentations', 'user'));
    }

    private function communityFor(Request $request): Community
    {
        return $request->user()->community()->firstOrFail();
    }

    private function validatedUpload(Request $request): array
    {
        return $request->validate([
            'file_dokumentasi' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
