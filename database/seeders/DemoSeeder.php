<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\SuggestionStatus;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSuggestion;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\Review;
use App\Models\SuggestionVote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Backend Engineering',
            'Frontend Architecture',
            'Database & SQL',
            'DevOps & Cloud',
            'UI/UX Design',
        ];

        $categories = collect($categoryNames)->map(fn (string $name): Category => Category::query()->firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));

        $instructors = User::factory()->count(4)->instructor()->create();
        $pendingInstructors = User::factory()->count(2)->pendingInstructor()->create();
        $students = User::factory()->count(15)->student()->create();

        $courses = collect();

        foreach ($categories as $index => $category) {
            for ($i = 1; $i <= 3; $i++) {
                $instructor = $instructors[($index + $i) % $instructors->count()];
                $course = Course::factory()->create([
                    'category_id' => $category->id,
                    'created_by' => $instructor->id,
                    'level' => CourseLevel::cases()[($index + $i) % 3],
                    'status' => CourseStatus::Published,
                    'capacity' => $i === 1 ? 25 : null,
                ]);

                $course->instructors()->attach($instructor->id, [
                    'status' => CourseInstructorStatus::Approved->value,
                ]);

                for ($pos = 1; $pos <= 5; $pos++) {
                    Lesson::factory()->create([
                        'course_id' => $course->id,
                        'title' => "Lesson {$pos}: ".fake()->sentence(3),
                        'position' => $pos,
                    ]);
                }

                $courses->push($course);
            }
        }

        // Pending course waiting for admin approval
        $pendingCourse = Course::factory()->pending()->create([
            'category_id' => $categories->first()->id,
            'created_by' => $instructors->first()->id,
        ]);
        $pendingCourse->instructors()->attach($instructors->first()->id, [
            'status' => CourseInstructorStatus::Approved->value,
        ]);

        // Pending instructor course assignment
        $pendingInstructors->first()->teachingCourses()->attach($courses->first()->id, [
            'status' => CourseInstructorStatus::Pending->value,
        ]);

        // Enrollments, progress, reviews, announcements
        foreach ($courses->take(10) as $course) {
            $courseStudents = $students->random(fake()->numberBetween(3, 7));
            $lessons = $course->lessons()->get();

            foreach ($courseStudents as $student) {
                $completedCount = fake()->numberBetween(0, $lessons->count());
                $isCompleted = $completedCount === $lessons->count() && $lessons->count() > 0;

                Enrollment::factory()->create([
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                    'status' => $isCompleted ? EnrollmentStatus::Completed : EnrollmentStatus::Active,
                    'enrolled_at' => now()->subDays(fake()->numberBetween(1, 150)),
                    'completed_at' => $isCompleted ? now()->subDays(fake()->numberBetween(0, 10)) : null,
                ]);

                foreach ($lessons->take($completedCount) as $lesson) {
                    LessonProgress::query()->create([
                        'lesson_id' => $lesson->id,
                        'user_id' => $student->id,
                        'completed_at' => now()->subDays(fake()->numberBetween(0, 20)),
                    ]);
                }

                if (fake()->boolean(60)) {
                    Review::factory()->create([
                        'course_id' => $course->id,
                        'user_id' => $student->id,
                    ]);
                }
            }

            $leadInstructor = $course->approvedInstructors()->first();
            if ($leadInstructor) {
                Announcement::factory()->create([
                    'course_id' => $course->id,
                    'instructor_id' => $leadInstructor->id,
                ]);
            }
        }

        // Course suggestions + votes
        $suggestions = collect([
            SuggestionStatus::Pending,
            SuggestionStatus::Pending,
            SuggestionStatus::Approved,
            SuggestionStatus::Rejected,
        ])->map(fn (SuggestionStatus $status, int $idx): CourseSuggestion => CourseSuggestion::factory()->create([
            'user_id' => $students[$idx]->id,
            'category_id' => $categories[$idx % $categories->count()]->id,
            'status' => $status,
            'admin_note' => $status === SuggestionStatus::Rejected ? 'Already covered in an upcoming course.' : null,
        ]));

        foreach ($suggestions as $suggestion) {
            foreach ($students->random(fake()->numberBetween(2, 6)) as $voter) {
                SuggestionVote::query()->firstOrCreate([
                    'course_suggestion_id' => $suggestion->id,
                    'user_id' => $voter->id,
                ]);
            }
        }
    }
}
