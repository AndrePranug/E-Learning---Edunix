<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Notifications\ListingModerationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseModerationController extends Controller
{
    public function approve(Course $course): RedirectResponse
    {
        Gate::authorize('moderate', $course);

        $course->update([
            'status' => ListingStatus::Published,
            'rejection_reason' => null,
            'published_at' => $course->published_at ?? now(),
        ]);

        $course->mentor?->notify(new ListingModerationNotification('Kelas', $course->title, 'approved'));

        return back()->with('status', 'Kelas berhasil disetujui dan diterbitkan.');
    }

    public function reject(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('moderate', $course);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $course->update([
            'status' => ListingStatus::Rejected,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $course->mentor?->notify(new ListingModerationNotification(
            'Kelas',
            $course->title,
            'rejected',
            $validated['rejection_reason'],
        ));

        return back()->with('status', 'Kelas ditolak dengan alasan peninjauan.');
    }

    public function unpublish(Course $course): RedirectResponse
    {
        Gate::authorize('moderate', $course);

        $course->update([
            'status' => ListingStatus::Draft,
        ]);

        return back()->with('status', 'Kelas diturunkan dari katalog publik.');
    }

    public function archive(Course $course): RedirectResponse
    {
        Gate::authorize('moderate', $course);

        $course->update([
            'status' => ListingStatus::Archived,
        ]);

        return back()->with('status', 'Kelas berhasil diarsipkan.');
    }
}
