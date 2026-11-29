<?php

namespace App\Http\Controllers\Account;

use App\Enums\MentorStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $profile = $user->userProfile()->firstOrCreate(['user_id' => $user->id]);
        Gate::authorize('update', $profile);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'headline' => ['nullable', 'string', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update(['name' => $validated['name']]);
        $profile->update([
            'phone' => $validated['phone'] ?? null,
            'headline' => $validated['headline'] ?? null,
            'city' => $validated['city'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ]);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updateMentorProfile(Request $request, MentorProfile $mentorProfile): RedirectResponse
    {
        Gate::authorize('update', $mentorProfile);

        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:150'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url', 'max:255'],
        ]);

        $mentorProfile->update($validated);

        return back()->with('status', 'Profil mentor berhasil diperbarui.');
    }

    public function approveMentor(Request $request, MentorProfile $mentorProfile): RedirectResponse
    {
        Gate::authorize('moderate', $mentorProfile);

        $mentorProfile->update([
            'status' => MentorStatus::Approved,
            'rejection_reason' => null,
            'approved_at' => now(),
        ]);

        $mentorProfile->user->assignRole(RoleName::Mentor);

        if ($mentorProfile->slug === '') {
            $mentorProfile->update([
                'slug' => Str::slug($mentorProfile->display_name).'-'.Str::lower(Str::random(6)),
            ]);
        }

        return back()->with('status', 'Mentor berhasil disetujui.');
    }

    public function showProfile(UserProfile $userProfile): UserProfile
    {
        Gate::authorize('view', $userProfile);

        return $userProfile;
    }
}
