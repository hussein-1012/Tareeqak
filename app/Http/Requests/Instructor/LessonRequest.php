<?php

declare(strict_types=1);

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $maxFile = (int) config('tareeqak.uploads.lesson_file_max_kb');

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'url' => ['nullable', 'url', 'max:500'],
            'position' => ['nullable', 'integer', 'min:1'],
            'file' => ['nullable', 'file', 'mimes:pdf,zip,jpg,jpeg,png,webp', "max:{$maxFile}"],
        ];
    }
}
