<?php

namespace Database\Factories;

use App\Enums\LessonType;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'course_id' => Course::factory(),
            'course_section_id' => CourseSection::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'lesson_type' => LessonType::Video,
            'content' => fake()->paragraph(),
            'video_provider' => 'youtube',
            'video_url' => 'https://example.com/video',
            'duration_seconds' => 600,
            'is_preview' => false,
            'sort_order' => 1,
        ];
    }
}
