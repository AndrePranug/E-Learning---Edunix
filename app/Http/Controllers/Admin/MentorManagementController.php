<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MentorStatus;
use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MentorManagementController extends Controller
{
    public function __construct(private readonly AuditService $auditService) {}

    public function reject(Request $request, MentorProfile $mentorProfile): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $mentorProfile->update([
            'status' => MentorStatus::Rejected,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $this->auditService->log($admin, 'mentor.rejected', $mentorProfile, [
            'reason' => $validated['rejection_reason'],
        ]);

        return back()->with('status', 'Pengajuan mentor ditolak.');
    }

    public function suspend(Request $request, MentorProfile $mentorProfile): RedirectResponse
    {
        $admin = $request->user();
        abort_if($admin === null || ! $admin->isAdmin(), 403);

        $mentorProfile->update([
            'status' => MentorStatus::Suspended,
        ]);

        $this->auditService->log($admin, 'mentor.suspended', $mentorProfile, [
            'display_name' => $mentorProfile->display_name,
        ]);

        return back()->with('status', 'Mentor ditangguhkan.');
    }
}
