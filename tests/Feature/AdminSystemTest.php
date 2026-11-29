<?php

namespace Tests\Feature;

use App\Enums\MentorStatus;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\MentorProfile;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_non_admin_is_blocked_from_admin_management_endpoints(): void
    {
        $buyer = User::factory()->buyer()->create();
        $mentor = User::factory()->mentor()->create();

        $this->actingAs($buyer)->get(route('admin.manage.overview'))->assertForbidden();
        $this->actingAs($mentor)->get(route('admin.manage.users.index'))->assertForbidden();
        $this->actingAs($mentor)->get(route('admin.manage.audit-logs.index'))->assertForbidden();
    }

    public function test_admin_can_manage_users_roles_and_suspension_with_audit_logs(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->buyer()->create(['name' => 'Target User']);

        $this->actingAs($admin)
            ->get(route('admin.manage.users.index', ['q' => 'Target']))
            ->assertOk()
            ->assertJsonPath('total', 1);

        $this->actingAs($admin)
            ->post(route('admin.manage.users.roles', $target), [
                'roles' => [RoleName::Buyer->value, RoleName::Mentor->value],
            ])
            ->assertRedirect();

        $this->assertTrue($target->fresh()->hasRole(RoleName::Mentor));

        $this->actingAs($admin)
            ->post(route('admin.manage.users.suspend', $target))
            ->assertRedirect();

        $this->assertSame(UserStatus::Suspended, $target->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.manage.users.activate', $target))
            ->assertRedirect();

        $this->assertSame(UserStatus::Active, $target->fresh()->status);

        // Admin cannot suspend self or remove own admin role.
        $this->actingAs($admin)
            ->post(route('admin.manage.users.suspend', $admin))
            ->assertSessionHasErrors('user');

        $this->actingAs($admin)
            ->post(route('admin.manage.users.roles', $admin), [
                'roles' => [RoleName::Buyer->value],
            ])
            ->assertSessionHasErrors('roles');

        $this->assertDatabaseHas(AuditLog::class, ['action' => 'user.roles_updated', 'entity_id' => $target->id]);
        $this->assertDatabaseHas(AuditLog::class, ['action' => 'user.suspended', 'entity_id' => $target->id]);
        $this->assertDatabaseHas(AuditLog::class, ['action' => 'user.activated', 'entity_id' => $target->id]);
    }

    public function test_admin_can_moderate_mentors_manage_cms_settings_and_query_audit_logs(): void
    {
        $admin = User::factory()->admin()->create();
        $mentorProfile = MentorProfile::factory()->create(['status' => MentorStatus::Pending]);

        $this->actingAs($admin)
            ->post(route('admin.manage.mentors.reject', $mentorProfile), [
                'rejection_reason' => 'Portofolio belum lengkap.',
            ])
            ->assertRedirect();

        $this->assertSame(MentorStatus::Rejected, $mentorProfile->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.manage.mentors.suspend', $mentorProfile))
            ->assertRedirect();

        $this->assertSame(MentorStatus::Suspended, $mentorProfile->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.manage.cms.settings'), [
                'settings' => [
                    'site_name' => 'Edunix Academy',
                    'support_email' => 'halo@edunix.id',
                ],
            ])
            ->assertRedirect();

        $this->assertSame('Edunix Academy', Setting::getValue('site_name'));

        $this->actingAs($admin)
            ->post(route('admin.manage.cms.pages.store'), [
                'title' => 'Tentang Platform',
                'content' => 'Konten halaman resmi.',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->put(route('admin.manage.cms.sections.update', 'hero'), [
                'title' => 'Belajar Skill Nyata',
                'is_visible' => true,
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.manage.cms.banners.store'), [
                'title' => 'Promo Awal Tahun',
                'placement' => 'hero',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('admin.manage.overview'))
            ->assertOk()
            ->assertJsonStructure([
                'total_users',
                'total_buyers',
                'total_mentors',
                'total_courses',
                'total_products',
                'total_orders',
                'total_sales',
                'platform_revenue',
                'pending_payouts_count',
                'pending_payouts_amount',
            ]);

        $this->actingAs($admin)
            ->get(route('admin.manage.audit-logs.index', ['action' => 'mentor.']))
            ->assertOk()
            ->assertJsonPath('total', 2);
    }
}
