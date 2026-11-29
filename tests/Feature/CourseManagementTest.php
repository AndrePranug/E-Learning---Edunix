<?php

namespace Tests\Feature;

use App\Enums\CourseLevel;
use App\Enums\LessonType;
use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lesson;
use App\Models\LessonResource;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_mentor_can_create_update_and_delete_draft_course_with_valid_pricing(): void
    {
        $mentor = User::factory()->mentor()->create();
        $category = Category::factory()->create();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.courses.store'), [
                'category_id' => $category->id,
                'title' => 'Arsitektur Laravel 13',
                'level' => CourseLevel::Intermediate->value,
                'price' => 350000,
                'discount_price' => 250000,
            ])
            ->assertRedirect();

        $course = Course::query()->where('title', 'Arsitektur Laravel 13')->firstOrFail();
        $this->assertSame(ListingStatus::Draft, $course->status);
        $this->assertSame($mentor->id, $course->mentor_id);

        $this->actingAs($mentor)
            ->put(route('mentor.manage.courses.update', $course), [
                'category_id' => $category->id,
                'title' => 'Arsitektur Laravel 13 Edisi Baru',
                'level' => CourseLevel::Advanced->value,
                'price' => 400000,
                'discount_price' => 500000,
            ])
            ->assertSessionHasErrors('discount_price');

        $this->actingAs($mentor)
            ->put(route('mentor.manage.courses.update', $course), [
                'category_id' => $category->id,
                'title' => 'Arsitektur Laravel 13 Edisi Baru',
                'level' => CourseLevel::Advanced->value,
                'price' => 400000,
                'discount_price' => 300000,
            ])
            ->assertRedirect();

        $this->assertSame('Arsitektur Laravel 13 Edisi Baru', $course->fresh()->title);

        $this->actingAs($mentor)
            ->delete(route('mentor.manage.courses.destroy', $course))
            ->assertRedirect();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_mentor_cannot_modify_another_mentors_course(): void
    {
        $owner = User::factory()->mentor()->create();
        $otherMentor = User::factory()->mentor()->create();
        $course = Course::factory()->create(['mentor_id' => $owner->id]);

        $this->actingAs($otherMentor)
            ->put(route('mentor.manage.courses.update', $course), [
                'category_id' => $course->category_id,
                'title' => 'Attempted Hijack',
                'level' => CourseLevel::Beginner->value,
                'price' => 100000,
            ])
            ->assertForbidden();

        $this->actingAs($otherMentor)
            ->post(route('mentor.manage.sections.store', $course), [
                'title' => 'Unauthorized Section',
            ])
            ->assertForbidden();

        $this->actingAs($otherMentor)
            ->delete(route('mentor.manage.courses.destroy', $course))
            ->assertForbidden();
    }

    public function test_mentor_can_manage_sections_lessons_private_resources_and_reorder(): void
    {
        Storage::fake('local');

        $mentor = User::factory()->mentor()->create();
        $course = Course::factory()->create(['mentor_id' => $mentor->id]);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.sections.store', $course), [
                'title' => 'Bagian 1: Fondasi',
                'description' => 'Pengenalan dasar.',
            ])
            ->assertRedirect();

        $section = CourseSection::query()->where('course_id', $course->id)->firstOrFail();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.lessons.store', [$course, $section]), [
                'title' => 'Pelajaran 1: Instalasi',
                'lesson_type' => LessonType::Video->value,
                'video_provider' => 'youtube',
                'video_url' => 'https://example.com/install',
                'duration_seconds' => 420,
                'is_preview' => true,
                'resource_title' => 'Slide PDF',
                'resource_file' => UploadedFile::fake()->create('slides.pdf', 200, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->actingAs($mentor)
            ->post(route('mentor.manage.lessons.store', [$course, $section]), [
                'title' => 'Pelajaran 2: Ringkasan Teks',
                'lesson_type' => LessonType::Text->value,
                'content' => '<p>Materi teks lengkap.</p>',
                'is_preview' => false,
            ])
            ->assertRedirect();

        $lessons = Lesson::query()->where('course_section_id', $section->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $lessons);
        $this->assertTrue($lessons[0]->is_preview);

        $resource = LessonResource::query()->where('lesson_id', $lessons[0]->id)->firstOrFail();
        Storage::disk('local')->assertExists($resource->file_path);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.lessons.reorder', [$course, $section]), [
                'lesson_ids' => [$lessons[1]->id, $lessons[0]->id],
            ])
            ->assertRedirect();

        $this->assertSame(1, $lessons[1]->fresh()->sort_order);
        $this->assertSame(2, $lessons[0]->fresh()->sort_order);
    }

    public function test_course_approval_and_rejection_workflow_is_enforced_by_admin(): void
    {
        $mentor = User::factory()->mentor()->create();
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create([
            'mentor_id' => $mentor->id,
            'status' => ListingStatus::Draft,
        ]);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.courses.submit', $course))
            ->assertRedirect();

        $this->assertSame(ListingStatus::PendingReview, $course->fresh()->status);

        $this->actingAs($mentor)
            ->post(route('admin.courses.approve', $course))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.courses.reject', $course), [
                'rejection_reason' => 'Silakan lengkapi video pratinjau terlebih dahulu.',
            ])
            ->assertRedirect();

        $this->assertSame(ListingStatus::Rejected, $course->fresh()->status);
        $this->assertSame('Silakan lengkapi video pratinjau terlebih dahulu.', $course->fresh()->rejection_reason);

        $this->actingAs($mentor)
            ->post(route('mentor.manage.courses.submit', $course))
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.courses.approve', $course))
            ->assertRedirect();

        $course->refresh();
        $this->assertSame(ListingStatus::Published, $course->status);
        $this->assertNotNull($course->published_at);
        $this->assertNull($course->rejection_reason);

        $this->actingAs($mentor)
            ->delete(route('mentor.manage.courses.destroy', $course))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.courses.archive', $course))
            ->assertRedirect();

        $this->assertSame(ListingStatus::Archived, $course->fresh()->status);
    }
}
