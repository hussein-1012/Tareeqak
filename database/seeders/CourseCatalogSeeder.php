<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CourseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->role(Role::Admin)->value('id');

        $instructorProfiles = [
            'Backend Engineering' => [
                'name' => 'Omar Hassan',
                'email' => 'omar.hassan@tareeqak.test',
                'headline' => 'Senior Backend & Laravel Architect',
                'bio' => '10+ years building scalable PHP, Laravel, and distributed backend systems.',
            ],
            'Database & SQL' => [
                'name' => 'Nour El-Din',
                'email' => 'nour.eldin@tareeqak.test',
                'headline' => 'Database Architect & Performance Engineer',
                'bio' => 'Specializes in MySQL, PostgreSQL, MongoDB, and high-throughput query tuning.',
            ],
            'DevOps & Cloud' => [
                'name' => 'Karim Tarek',
                'email' => 'karim.tarek@tareeqak.test',
                'headline' => 'Cloud & Kubernetes Platform Engineer',
                'bio' => 'Helps teams automate CI/CD, Docker, AWS, and Kubernetes infrastructure.',
            ],
            'Frontend Architecture' => [
                'name' => 'Salma Adel',
                'email' => 'salma.adel@tareeqak.test',
                'headline' => 'Principal Frontend & React Engineer',
                'bio' => 'Passionate about TypeScript, React, Next.js, and accessible web architecture.',
            ],
            'UI/UX Design' => [
                'name' => 'Yara Mansour',
                'email' => 'yara.mansour@tareeqak.test',
                'headline' => 'Lead Product Designer & Design Systems Specialist',
                'bio' => 'Designs user-centered mobile and web products with scalable Figma systems.',
            ],
        ];

        $instructorsByCategory = [];
        foreach ($instructorProfiles as $categoryName => $profile) {
            $instructorsByCategory[$categoryName] = User::query()->firstOrCreate(
                ['email' => $profile['email']],
                [
                    'name' => $profile['name'],
                    'password' => Hash::make('password'),
                    'role' => Role::Instructor,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                    'headline' => $profile['headline'],
                    'bio' => $profile['bio'],
                ]
            );
        }

        $catalog = [
            'Backend Engineering' => [
                [
                    'title' => 'Laravel & PHP Backend Mastery',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Build clean, scalable backend applications with Laravel, Eloquent ORM, and MVC architecture.',
                    'description' => "Start your backend engineering journey with PHP 8 and Laravel.\n\nYou will learn routing, controllers, Blade templates, Eloquent relationships, form validation, queues, and automated testing.",
                    'capacity' => 40,
                    'lessons' => [
                        'Routing, Controllers & Request Lifecycle',
                        'Database Migrations & Eloquent Models',
                        'Form Requests, Policies & RBAC',
                        'Queues, Events & Notifications',
                    ],
                ],
                [
                    'title' => 'RESTful API Design & Performance',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Design reliable APIs with versioning, pagination, rate limiting, and caching strategies.',
                    'description' => "Learn how to architect production-grade APIs.\n\nCovers resource modeling, status codes, filtering, caching, N+1 query elimination, and clean error handling.",
                    'capacity' => 35,
                    'lessons' => [
                        'REST Principles & Resource Naming',
                        'Pagination, Filtering & Rate Limiting',
                        'Query Optimization & Response Caching',
                        'API Testing & Error Contracts',
                    ],
                ],
                [
                    'title' => 'Backend Security & Authentication',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Master JWT, OAuth, access control and backend security practices.',
                    'description' => "Protect your applications against common vulnerabilities.\n\nDeep dive into authentication flows, JWT vs sessions, OAuth 2.0, role-based access control, CSRF/XSS protection, and secure file uploads.",
                    'capacity' => 30,
                    'lessons' => [
                        'Session Auth, JWT & OAuth 2.0 Flows',
                        'Role-Based Access Control & Policies',
                        'Preventing SQL Injection, XSS & CSRF',
                        'Rate Limiting, Hashing & Secrets Management',
                    ],
                ],
                [
                    'title' => 'Microservices Architecture with Node.js',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Learn service communication, API gateways and distributed systems.',
                    'description' => "Transition from monoliths to distributed architectures.\n\nExplore service boundaries, synchronous vs asynchronous messaging, API gateways, circuit breakers, and observability.",
                    'capacity' => 25,
                    'lessons' => [
                        'Monolith vs Microservices Trade-offs',
                        'API Gateways & Service Discovery',
                        'Event-Driven Communication & Message Brokers',
                        'Resilience, Retries & Distributed Tracing',
                    ],
                ],
            ],
            'Database & SQL' => [
                [
                    'title' => 'SQL Fundamentals & Database Design',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Learn SQL queries, relationships, constraints and database design.',
                    'description' => "Build a rock-solid foundation in relational databases.\n\nLearn how to model entities, define primary and foreign keys, enforce constraints, and write clean SELECT, JOIN, and aggregate queries.",
                    'capacity' => 50,
                    'lessons' => [
                        'Relational Modeling & ERD Basics',
                        'SELECT, Filtering & Aggregations',
                        'Primary Keys, Foreign Keys & Constraints',
                        'Joins & Multi-Table Queries',
                    ],
                ],
                [
                    'title' => 'Complete MySQL Database Development',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Work with MySQL, joins, subqueries, indexes and transactions.',
                    'description' => "Practical MySQL development for modern web applications.\n\nCovers joins, subqueries, B-Tree indexes, ACID transactions, locking, and schema migrations.",
                    'capacity' => 45,
                    'lessons' => [
                        'MySQL Data Types & Schema Design',
                        'Subqueries, CTEs & Window Functions',
                        'Indexing Strategies & EXPLAIN',
                        'Transactions, Isolation Levels & Locks',
                    ],
                ],
                [
                    'title' => 'MongoDB & NoSQL Databases',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Learn document databases, aggregation, indexing and schema design.',
                    'description' => "Understand when and how to use document databases.\n\nMaster MongoDB CRUD operations, embedding vs referencing, aggregation pipelines, and compound indexes.",
                    'capacity' => 35,
                    'lessons' => [
                        'Document Modeling: Embedding vs Referencing',
                        'CRUD & Query Operators',
                        'Aggregation Pipeline Mastery',
                        'Indexing & Atlas Performance',
                    ],
                ],
                [
                    'title' => 'PostgreSQL from Zero to Hero',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Master PostgreSQL queries, advanced features and administration.',
                    'description' => "Harness the power of PostgreSQL for production workloads.\n\nExplore JSONB, full-text search, partitioning, views, backups, and performance tuning.",
                    'capacity' => 35,
                    'lessons' => [
                        'PostgreSQL Architecture & Data Types',
                        'Working with JSONB & Full-Text Search',
                        'Views, Materialized Views & Triggers',
                        'Backups, Restore & Vacuuming',
                    ],
                ],
                [
                    'title' => 'Database Architecture & Optimization',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Explore normalization, query optimization and database performance.',
                    'description' => "Scale databases under heavy read and write loads.\n\nDive into normalization vs denormalization, query execution plans, composite indexing, read replicas, and connection pooling.",
                    'capacity' => 25,
                    'lessons' => [
                        'Normalization Forms & Strategic Denormalization',
                        'Reading Query Execution Plans',
                        'Composite & Covering Indexes',
                        'Replication, Sharding & Connection Pooling',
                    ],
                ],
            ],
            'DevOps & Cloud' => [
                [
                    'title' => 'Docker & Containerization',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Learn containers, images, volumes, networks and Docker Compose.',
                    'description' => "Package and run applications consistently everywhere.\n\nWrite optimized multi-stage Dockerfiles, manage persistent volumes, configure container networks, and orchestrate local stacks with Docker Compose.",
                    'capacity' => 45,
                    'lessons' => [
                        'Images, Containers & Registries',
                        'Writing Multi-Stage Dockerfiles',
                        'Volumes, Bind Mounts & Networking',
                        'Multi-Container Apps with Docker Compose',
                    ],
                ],
                [
                    'title' => 'Linux System Administration',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Master Linux commands, permissions, processes and server management.',
                    'description' => "Gain confidence working on Linux production servers.\n\nCovers shell navigation, users and file permissions, systemd services, process monitoring, SSH hardening, and firewall configuration.",
                    'capacity' => 40,
                    'lessons' => [
                        'Filesystem, Shell & Text Processing',
                        'Users, Groups & File Permissions',
                        'Processes, Systemd & Log Inspection',
                        'SSH Hardening & Firewall Basics',
                    ],
                ],
                [
                    'title' => 'AWS Cloud Fundamentals',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Understand cloud computing, EC2, S3 and cloud infrastructure.',
                    'description' => "Get started with Amazon Web Services.\n\nLearn IAM security, EC2 compute instances, S3 object storage, RDS managed databases, and VPC networking fundamentals.",
                    'capacity' => 40,
                    'lessons' => [
                        'Cloud Concepts & IAM Security',
                        'EC2 Instances & Load Balancing',
                        'S3 Storage & CloudFront CDN',
                        'VPC Networking & Managed RDS',
                    ],
                ],
                [
                    'title' => 'CI/CD with GitHub Actions',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Automate testing, building and deployment workflows.',
                    'description' => "Ship code faster and with fewer bugs.\n\nBuild automated pipelines in GitHub Actions for linting, running PHPUnit/Jest tests, building Docker images, and zero-downtime deployments.",
                    'capacity' => 35,
                    'lessons' => [
                        'Workflows, Jobs & Runners',
                        'Automated Testing & Code Quality Gates',
                        'Building & Pushing Container Images',
                        'Deployment Strategies & Secrets',
                    ],
                ],
                [
                    'title' => 'Kubernetes for DevOps Engineers',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Manage containerized applications using Kubernetes.',
                    'description' => "Orchestrate containers at scale with Kubernetes.\n\nCovers Pods, Deployments, Services, Ingress controllers, ConfigMaps, Secrets, autoscaling, and health probes.",
                    'capacity' => 25,
                    'lessons' => [
                        'Cluster Architecture & Pods',
                        'Deployments, ReplicaSets & Rolling Updates',
                        'Services, Ingress & TLS Termination',
                        'ConfigMaps, Secrets & Horizontal Autoscaling',
                    ],
                ],
            ],
            'Frontend Architecture' => [
                [
                    'title' => 'Modern HTML, CSS & JavaScript',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Build responsive and interactive web interfaces.',
                    'description' => "Master the core building blocks of the web.\n\nLearn semantic HTML5, modern CSS Grid and Flexbox, responsive design, and ES6+ JavaScript DOM manipulation.",
                    'capacity' => 50,
                    'lessons' => [
                        'Semantic HTML & Accessibility Foundations',
                        'Flexbox, CSS Grid & Responsive Layouts',
                        'Modern JavaScript (ES6+) & Async Fetch',
                        'DOM Events & Interactive UI Patterns',
                    ],
                ],
                [
                    'title' => 'React.js Complete Developer Course',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Learn components, hooks, state management and routing.',
                    'description' => "Build dynamic single-page applications with React.\n\nCovers component composition, hooks, forms, client-side routing, and data fetching best practices.",
                    'capacity' => 40,
                    'lessons' => [
                        'Components, Props & JSX',
                        'useState, useEffect & Custom Hooks',
                        'Routing & Form Handling',
                        'Performance Optimization & Memoization',
                    ],
                ],
                [
                    'title' => 'TypeScript for JavaScript Developers',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Write scalable and maintainable frontend applications.',
                    'description' => "Add static type safety to your JavaScript codebase.\n\nLearn interfaces, union types, generics, type narrowing, and integrating TypeScript with React and Vite.",
                    'capacity' => 35,
                    'lessons' => [
                        'Type Annotations, Interfaces & Unions',
                        'Generics & Utility Types',
                        'Type Narrowing & Strict Config',
                        'TypeScript with React Components',
                    ],
                ],
                [
                    'title' => 'Next.js & Full Stack React Development',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Build production-ready applications with Next.js.',
                    'description' => "Master modern React with Next.js App Router.\n\nCovers Server Components, SSR/SSG, Server Actions, caching, and SEO optimization.",
                    'capacity' => 30,
                    'lessons' => [
                        'App Router & Nested Layouts',
                        'Server vs Client Components',
                        'Data Fetching, Caching & Revalidation',
                        'Authentication & Production Deployment',
                    ],
                ],
                [
                    'title' => 'Frontend Architecture & State Management',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Explore scalable frontend structures and state management patterns.',
                    'description' => "Architect large frontend codebases that stay maintainable.\n\nCompare server state vs client state, feature-sliced folder structures, micro-frontends, and testing strategies.",
                    'capacity' => 25,
                    'lessons' => [
                        'Feature-Based Project Architecture',
                        'Server State vs Client State Patterns',
                        'Performance Profiling & Bundle Splitting',
                        'Component & Integration Testing',
                    ],
                ],
            ],
            'UI/UX Design' => [
                [
                    'title' => 'Figma UI/UX Design Fundamentals',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Learn Figma tools, layouts, components and prototyping.',
                    'description' => "Design clean interfaces in Figma from scratch.\n\nMaster frames, Auto Layout, reusable components, variants, typography scales, and interactive prototypes.",
                    'capacity' => 45,
                    'lessons' => [
                        'Figma Workspace, Frames & Grids',
                        'Mastering Auto Layout & Constraints',
                        'Components, Variants & Styles',
                        'Interactive Prototyping & Handoff',
                    ],
                ],
                [
                    'title' => 'User Research & UX Fundamentals',
                    'level' => CourseLevel::Beginner,
                    'summary' => 'Understand user research, personas and user journeys.',
                    'description' => "Design products rooted in real user needs.\n\nLearn user interviews, persona synthesis, user journey mapping, information architecture, and usability testing.",
                    'capacity' => 40,
                    'lessons' => [
                        'Conducting Effective User Interviews',
                        'Personas & Empathy Mapping',
                        'User Flows & Information Architecture',
                        'Wireframing & Usability Testing',
                    ],
                ],
                [
                    'title' => 'Mobile App UI Design',
                    'level' => CourseLevel::Intermediate,
                    'summary' => 'Design beautiful and user-friendly mobile interfaces.',
                    'description' => "Craft intuitive iOS and Android experiences.\n\nExplore mobile navigation patterns, touch targets, dark mode adaptation, micro-interactions, and platform guidelines.",
                    'capacity' => 35,
                    'lessons' => [
                        'iOS & Android Design Guidelines',
                        'Navigation Patterns & Touch Ergonomics',
                        'Dark Mode & Visual Hierarchy',
                        'Micro-Interactions & Motion Specs',
                    ],
                ],
                [
                    'title' => 'Design Systems & UI Components',
                    'level' => CourseLevel::Advanced,
                    'summary' => 'Create reusable components, design tokens and consistent interfaces.',
                    'description' => "Scale design across teams and products.\n\nLearn design tokens, color and spacing systems, accessible component APIs, documentation, and designer-developer workflows.",
                    'capacity' => 30,
                    'lessons' => [
                        'Foundations: Color, Typography & Spacing Tokens',
                        'Accessible Component Architecture',
                        'Multi-Theme Systems (Light & Dark)',
                        'Governance & Developer Handoff',
                    ],
                ],
            ],
        ];

        foreach ($catalog as $categoryName => $courses) {
            $category = Category::query()->firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            $instructor = $instructorsByCategory[$categoryName] ?? null;

            foreach ($courses as $item) {
                $slug = Str::slug($item['title']);

                $course = Course::query()->firstOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'created_by' => $instructor?->id ?? $adminId,
                        'title' => $item['title'],
                        'summary' => $item['summary'],
                        'description' => $item['description'],
                        'level' => $item['level'],
                        'status' => CourseStatus::Published,
                        'capacity' => $item['capacity'],
                        'starts_at' => now()->addDays(7),
                        'ends_at' => now()->addDays(60),
                    ]
                );

                if ($instructor) {
                    $course->instructors()->syncWithoutDetaching([
                        $instructor->id => ['status' => CourseInstructorStatus::Approved->value],
                    ]);
                }

                if ($course->lessons()->count() === 0) {
                    foreach ($item['lessons'] as $index => $lessonTitle) {
                        Lesson::query()->create([
                            'course_id' => $course->id,
                            'title' => $lessonTitle,
                            'description' => "In this lesson we cover {$lessonTitle} with practical examples and exercises.",
                            'position' => $index + 1,
                        ]);
                    }
                }
            }
        }
    }
}
