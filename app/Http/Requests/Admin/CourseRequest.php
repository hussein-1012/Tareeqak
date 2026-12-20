<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $maxThumb = (int) config('tareeqak.uploads.thumbnail_max_kb');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'level' => ['required', Rule::enum(CourseLevel::class)],
            'status' => ['required', Rule::enum(CourseStatus::class)],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxThumb}"],
            'instructor_ids' => ['nullable', 'array'],
            'instructor_ids.*' => ['integer', 'exists:users,id'],
        ];
    }
}
