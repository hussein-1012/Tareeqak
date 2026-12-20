<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\SuggestionStatus;
use App\Events\SuggestionStatusUpdated;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConvertSuggestionToCourse
{
    public function execute(CourseSuggestion $suggestion, User $admin): Course
    {
        $course = DB::transaction(function () use ($suggestion, $admin): Course {
            $categoryId = $suggestion->category_id
                ?? Category::query()->value('id')
                ?? Category::query()->create(['name' => 'General', 'slug' => 'general'])->id;

            $course = Course::query()->create([
                'category_id' => $categoryId,
                'created_by' => $admin->id,
                'title' => $suggestion->title,
                'slug' => Str::slug($suggestion->title).'-'.Str::lower(Str::random(5)),
                'summary' => Str::limit($suggestion->description, 250),
                'description' => $suggestion->description,
                'level' => CourseLevel::Beginner,
                'status' => CourseStatus::Draft,
            ]);

            $suggestion->update([
                'status' => SuggestionStatus::Converted,
            ]);

            return $course;
        });

        event(new SuggestionStatusUpdated($suggestion));

        return $course;
    }
}
