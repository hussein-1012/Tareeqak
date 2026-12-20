# Tareeqak — Learning Management System

**Tareeqak** ("Your Way") is a role-based Learning Management System built with Laravel, Blade, Tailwind CSS v4, Alpine.js, and Chart.js.

## Roles & Capabilities

- **Admin**: Platform analytics (Chart.js), user & instructor approval management, course & category CRUD, course suggestion moderation & conversion to draft courses.
- **Instructor**: Personal teaching analytics, course creation (submitted as pending for admin publish), lesson management with ordering and attachments, student progress tracking, and course announcements.
- **Student**: Public course catalog browsing, transactional capacity-checked enrolment, lesson progress tracking (auto-completes at 100%), course reviews, and course suggestions with upvoting.

## Requirements

- PHP 8.3+
- Composer
- Node.js 20+ & npm
- MySQL / SQLite (configured via `.env`)

## Setup

1. Install dependencies:
   ```bash
   composer install
   npm install
   ```

2. Configure environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set your database, mail, and initial admin credentials in `.env`:
   - `ADMIN_NAME`
   - `ADMIN_EMAIL`
   - `ADMIN_PASSWORD`

3. Run migrations and seeders (creates the admin user and, in `local` environment, demo categories, instructors, students, courses, lessons, and suggestions):
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

4. Build frontend assets:
   ```bash
   npm run build
   ```

5. Run the queue worker (required for queued mail and notifications):
   ```bash
   php artisan queue:work
   ```

6. Run tests:
   ```bash
   php artisan test
   ```

## Test / Demo Accounts

- **Admin**: Created from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` (verified, active).
- **Demo Instructors & Students** (when `APP_ENV=local`): Generated via factories in `Database\Seeders\DemoSeeder` with standard factory password.
