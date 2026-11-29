<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonResource;
use App\Models\User;
use App\Services\LearningService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_unenrolled_users_can_access_preview_lesson_but_not_private_lessons(): void
    {
        $course = Course::factory()->published()->create();
        $section = CourseSection::factory()->create(['course_id' => $course->id]);

        $previewLesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'is_preview' => true,
            'sort_order' => 1,
        ]);

        $privateLesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'is_preview' => false,
            'sort_order' => 2,
        ]);

        $otherBuyer = User::factory()->buyer()->create();

        $this->get(route('learning.lessons.show', [$course, $previewLesson]))
            ->assertOk()
            ->assertJsonPath('lesson.id', $previewLesson->id);

        $this->get(route('learning.lessons.show', [$course, $privateLesson]))
            ->assertForbidden();

        $this->actingAs($otherBuyer)
            ->get(route('learning.lessons.show', [$course, $privateLesson]))
            ->assertForbidden();
    }

    public function test_expired_or_revoked_enrollment_cannot_access_private_lessons(): void
    {
        $course = Course::factory()->published()->create();
        $section = CourseSection::factory()->create(['course_id' => $course->id]);
        $privateLesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'is_preview' => false,
        ]);

        $expiredBuyer = User::factory()->buyer()->create();
        Enrollment::factory()->expired()->create([
            'user_id' => $expiredBuyer->id,
            'course_id' => $course->id,
        ]);

        $revokedBuyer = User::factory()->buyer()->create();
        Enrollment::factory()->revoked()->create([
            'user_id' => $revokedBuyer->id,
            'course_id' => $course->id,
        ]);

        $this->actingAs($expiredBuyer)
            ->get(route('learning.lessons.show', [$course, $privateLesson]))
            ->assertForbidden();

        $this->actingAs($revokedBuyer)
            ->get(route('learning.lessons.show', [$course, $privateLesson]))
            ->assertForbidden();
    }

    public function test_enrolled_buyer_can_access_lessons_track_progress_and_resume(): void
    {
        $buyer = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create();
        $section = CourseSection::factory()->create(['course_id' => $course->id]);

        $lesson1 = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'sort_order' => 1,
        ]);
        $lesson2 = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'sort_order' => 2,
        ]);

        $learningService = app(LearningService::class);
        $enrollment = $learningService->enrollUser($buyer, $course, orderId: 101);

        $this->actingAs($buyer)
            ->get(route('learning.lessons.show', [$course, $lesson1]).'?watched_seconds=120')
            ->assertOk();

        $this->assertSame($lesson1->id, $learningService->resumeLesson($enrollment->fresh())?->id);

        $this->actingAs($buyer)
            ->post(route('learning.lessons.complete', [$course, $lesson1]))
            ->assertRedirect();

        $enrollment->refresh();
        $this->assertSame(50, $enrollment->progress_percentage);
        $this->assertNull($enrollment->completed_at);

        $this->actingAs($buyer)
            ->post(route('learning.lessons.complete', [$course, $lesson2]))
            ->assertRedirect();

        $enrollment->refresh();
        $this->assertSame(100, $enrollment->progress_percentage);
        $this->assertNotNull($enrollment->completed_at);
        $this->assertSame($lesson2->id, $learningService->resumeLesson($enrollment)?->id);
        $this->assertCount(1, $learningService->buyerEnrollments($buyer));
    }

    public function test_private_lesson_resource_download_requires_authorization(): void
    {
        Storage::fake('local');

        $buyer = User::factory()->buyer()->create();
        $stranger = User::factory()->buyer()->create();
        $course = Course::factory()->published()->create();
        $section = CourseSection::factory()->create(['course_id' => $course->id]);
        $lesson = Lesson::factory()->create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'is_preview' => false,
        ]);

        Storage::disk('local')->put("lesson-resources/{$course->id}/materi.pdf", 'pdf-binary-content');

        $resource = LessonResource::query()->create([
            'lesson_id' => $lesson->id,
            'title' => 'Materi PDF',
            'file_path' => "lesson-resources/{$course->id}/materi.pdf",
            'original_name' => 'materi.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 18,
        ]);

        $this->actingAs($stranger)
            ->get(route('learning.resources.download', [$course, $lesson, $resource]))
            ->assertForbidden();

        app(LearningService::class)->enrollUser($buyer, $course);

        $this->actingAs($buyer)
            ->get(route('learning.resources.download', [$course, $lesson, $resource]))
            ->assertOk()
            ->assertDownload('materi.pdf');
    }
}
