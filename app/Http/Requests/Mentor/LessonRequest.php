<?php

namespace App\Http\Requests\Mentor;

use App\Enums\LessonType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LessonRequest extends FormRequest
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
            'lesson_type' => ['required', 'string', Rule::in(array_column(LessonType::cases(), 'value'))],
            'content' => ['nullable', 'string'],
            'video_provider' => ['nullable', 'string', 'max:50'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'is_preview' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'resource_title' => ['nullable', 'string', 'max:255'],
            'resource_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,xlsx,pptx,txt', 'max:20480'],
        ];
    }
}
