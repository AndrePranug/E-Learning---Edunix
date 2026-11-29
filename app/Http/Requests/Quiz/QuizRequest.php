<?php

namespace App\Http\Requests\Quiz;

use App\Enums\QuizDifficulty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'course_section_id' => ['nullable', 'integer', 'exists:course_sections,id'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'difficulty' => ['nullable', 'string', Rule::in(array_column(QuizDifficulty::cases(), 'value'))],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'max_attempts' => ['nullable', 'integer', 'min:1'],
            'passing_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'randomize_questions' => ['sometimes', 'boolean'],
            'show_result' => ['sometimes', 'boolean'],
            'show_explanation' => ['sometimes', 'boolean'],
            'is_required_for_completion' => ['sometimes', 'boolean'],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }
}
