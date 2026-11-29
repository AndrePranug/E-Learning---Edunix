<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class QuizModerationController extends Controller
{
    public function publish(Quiz $quiz): RedirectResponse
    {
        Gate::authorize('moderate', $quiz);

        $quiz->update([
            'status' => ListingStatus::Published,
            'rejection_reason' => null,
            'published_at' => $quiz->published_at ?? now(),
        ]);

        return back()->with('status', 'Kuis berhasil diterbitkan.');
    }

    public function unpublish(Quiz $quiz): RedirectResponse
    {
        Gate::authorize('moderate', $quiz);

        $quiz->update([
            'status' => ListingStatus::Draft,
        ]);

        return back()->with('status', 'Kuis diturunkan dari publik.');
    }

    public function reject(Request $request, Quiz $quiz): RedirectResponse
    {
        Gate::authorize('moderate', $quiz);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $quiz->update([
            'status' => ListingStatus::Rejected,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('status', 'Kuis ditolak.');
    }
}
