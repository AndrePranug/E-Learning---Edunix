<?php

namespace Tests\Feature;

use App\Enums\MentorStatus;
use App\Enums\RoleName;
use App\Models\MentorProfile;
use App\Models\User;
use App\Models\UserProfile;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_can_hold_multiple_roles_and_check_permissions(): void
    {
        $user = User::factory()->buyer()->mentor()->create();

        $this->assertTrue($user->hasRole(RoleName::Buyer));
        $this->assertTrue($user->hasRole(RoleName::Mentor));
        $this->assertFalse($user->hasRole(RoleName::Admin));
        $this->assertTrue($user->hasPermission('courses.learn'));
        $this->assertTrue($user->hasPermission('courses.create'));
        $this->assertFalse($user->hasPermission('payouts.manage'));

        $admin = User::factory()->admin()->create();
        $this->assertTrue($admin->hasPermission('payouts.manage'));
        $this->assertTrue($admin->hasPermission('courses.moderate'));
    }

    public function test_user_can_only_view_and_update_own_profile_unless_admin(): void
    {
        $owner = User::factory()->buyer()->create();
        $ownerProfile = UserProfile::factory()->create(['user_id' => $owner->id]);

        $other = User::factory()->buyer()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($owner)
            ->get(route('account.profile.show', $ownerProfile))
            ->assertOk();

        $this->actingAs($other)
            ->get(route('account.profile.show', $ownerProfile))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('account.profile.show', $ownerProfile))
            ->assertOk();

        $this->actingAs($owner)
            ->put(route('account.profile.update'), [
                'name' => 'Updated Name',
                'city' => 'Bandung',
            ])
            ->assertRedirect();

        $this->assertSame('Updated Name', $owner->fresh()->name);
        $this->assertSame('Bandung', $ownerProfile->fresh()->city);
    }

    public function test_mentor_can_update_own_mentor_profile_but_cannot_update_others_or_self_approve(): void
    {
        $mentor = User::factory()->mentor()->create();
        $mentorProfile = MentorProfile::factory()->create(['user_id' => $mentor->id]);

        $otherMentor = User::factory()->mentor()->create();
        $buyerOnly = User::factory()->buyer()->create();

        $this->actingAs($mentor)
            ->put(route('account.mentor-profile.update', $mentorProfile), [
                'display_name' => 'Mentor Updated',
                'expertise' => 'Laravel & MySQL',
            ])
            ->assertRedirect();

        $this->assertSame('Mentor Updated', $mentorProfile->fresh()->display_name);

        $this->actingAs($otherMentor)
            ->put(route('account.mentor-profile.update', $mentorProfile), [
                'display_name' => 'Hijacked Name',
            ])
            ->assertForbidden();

        $this->actingAs($buyerOnly)
            ->put(route('account.mentor-profile.update', $mentorProfile), [
                'display_name' => 'Unauthorized',
            ])
            ->assertForbidden();

        $this->actingAs($mentor)
            ->post(route('account.mentor-profile.approve', $mentorProfile))
            ->assertForbidden();
    }

    public function test_admin_can_approve_mentor_profile(): void
    {
        $admin = User::factory()->admin()->create();
        $applicant = User::factory()->buyer()->create();
        $mentorProfile = MentorProfile::factory()->create([
            'user_id' => $applicant->id,
            'status' => MentorStatus::Pending,
        ]);

        $this->actingAs($admin)
            ->post(route('account.mentor-profile.approve', $mentorProfile))
            ->assertRedirect();

        $mentorProfile->refresh();
        $this->assertSame(MentorStatus::Approved, $mentorProfile->status);
        $this->assertNotNull($mentorProfile->approved_at);
        $this->assertTrue($applicant->fresh()->hasRole(RoleName::Mentor));
    }

    public function test_suspended_user_is_logged_out_by_active_middleware(): void
    {
        $user = User::factory()->buyer()->suspended()->create();

        $response = $this->actingAs($user)->put(route('account.profile.update'), [
            'name' => 'Should Fail',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
