<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $instructorId = $this->instructor();

            foreach ($this->data() as $categoryName => $courses) {
                $categoryId = $this->save('categories', 'name', [
                    'name' => $categoryName,
                    'slug' => Str::slug($categoryName),
                    'description' => "$categoryName courses",
                ]);

                foreach ($courses as [$title, $level, $description, $lessons]) {
                    $courseId = $this->save('courses', 'title', [
                        'title' => $title,
                        'slug' => Str::slug($title),
                        'description' => $description,
                        'short_description' => $description,
                        'level' => $level,
                        'category_id' => $categoryId,
                        'instructor_id' => $instructorId,
                        'user_id' => $instructorId,
                        'status' => 'published',
                        'is_published' => true,
                        'published_at' => now(),
                        'price' => 0,
                    ]);

                    foreach ($lessons as $i => $lesson) {
                        $this->save('lessons', 'title', [
                            'course_id' => $courseId,
                            'title' => $lesson,
                            'slug' => Str::slug("$title $lesson"),
                            'content' => "In this lesson of $title, you will learn: $lesson. Read the explanation, try the examples yourself, then mark the lesson complete.",
                            'description' => $lesson,
                            'order' => $i + 1,
                            'position' => $i + 1,
                            'sort_order' => $i + 1,
                        ], ['course_id']);
                    }
                }
            }
        });
    }

    private function instructor(): int
    {
        $email = 'demo.instructor@tareeqak.test';
        $id = DB::table('users')->where('email', $email)->value('id');

        return $id ?? DB::table('users')->insertGetId($this->only('users', [
            'name' => 'Demo Instructor',
            'email' => $email,
            'password' => Hash::make(Str::random(32)),
            'role' => 'instructor',
            'status' => 'approved',
            'instructor_status' => 'approved',
            'is_approved' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }

    // Keeps only the columns that exist in the table
    private function only(string $table, array $data): array
    {
        return array_intersect_key($data, array_flip(Schema::getColumnListing($table)));
    }

    // Inserts the row once; running the seeder again does not duplicate it
    private function save(string $table, string $key, array $data, array $extraKeys = []): int
    {
        $query = DB::table($table)->where($key, $data[$key]);
        foreach ($extraKeys as $k) {
            $query->where($k, $data[$k]);
        }

        return $query->value('id') ?? DB::table($table)->insertGetId(
            $this->only($table, $data + ['created_at' => now(), 'updated_at' => now()])
        );
    }

    private function data(): array
    {
        return [
            'Web Development' => [
                ['HTML & CSS Fundamentals', 'beginner', 'Build responsive web pages from scratch.', ['HTML structure', 'CSS selectors and box model', 'Flexbox and Grid', 'Responsive design']],
                ['JavaScript Essentials', 'beginner', 'Learn the language that powers interactive websites.', ['Variables and types', 'Functions', 'DOM and events', 'Fetch and async']],
                ['Laravel from Zero to Deployment', 'intermediate', 'Create and deploy a complete Laravel application.', ['Routing and controllers', 'Blade templates', 'Eloquent and migrations', 'Authentication', 'Deployment']],
            ],
            'Programming' => [
                ['Python for Beginners', 'beginner', 'Start programming with clear, practical Python.', ['Setup and first script', 'Conditions and loops', 'Lists and dictionaries', 'Functions and files']],
                ['Data Structures and Algorithms', 'advanced', 'Sharpen your problem-solving skills.', ['Big O notation', 'Stacks and queues', 'Trees and graphs', 'Sorting and searching']],
            ],
            'Databases' => [
                ['SQL and MySQL Essentials', 'beginner', 'Query and design relational databases.', ['SELECT and filtering', 'Joins', 'Grouping', 'Schema design']],
            ],
            'Design' => [
                ['UI/UX Design with Figma', 'beginner', 'Design usable and attractive interfaces.', ['User research', 'Wireframes', 'Components', 'Prototyping']],
            ],
            'DevOps' => [
                ['Git, GitHub and Docker', 'intermediate', 'Version your code and ship it in containers.', ['Git basics', 'Branches and pull requests', 'Docker images', 'Docker Compose']],
            ],
        ];
    }
}
