<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CourseInstructorStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'summary',
        'description',
        'thumbnail_path',
        'level',
        'status',
        'capacity',
        'starts_at',
        'ends_at',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'level' => CourseLevel::class,
            'status' => CourseStatus::class,
            'capacity' => 'integer',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_instructor')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function approvedInstructors(): BelongsToMany
    {
        return $this->instructors()
            ->wherePivot('status', CourseInstructorStatus::Approved->value);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeEnrollments(): HasMany
    {
        return $this->enrollments()
            ->whereIn('status', [EnrollmentStatus::Active->value, EnrollmentStatus::Completed->value]);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class)->latest();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Published->value);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where('title', 'like', '%'.trim($term).'%');
    }

    public function scopeFilterCategory(Builder $query, ?string $categorySlug): Builder
    {
        if (! $categorySlug) {
            return $query;
        }

        return $query->whereHas('category', fn (Builder $q): Builder => $q->where('slug', $categorySlug));
    }

    public function scopeFilterLevel(Builder $query, ?string $level): Builder
    {
        if (! $level || ! CourseLevel::tryFrom($level)) {
            return $query;
        }

        return $query->where('level', $level);
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->orderByDesc('active_enrollments_count');
    }

    public function scopeTopRated(Builder $query): Builder
    {
        return $query->orderByDesc('reviews_avg_rating');
    }

    public function thumbnailUrl(): ?string
    {
        if (! $this->thumbnail_path) {
            return null;
        }

        return Storage::disk('public')->url($this->thumbnail_path);
    }

    public function remainingSeats(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        $taken = $this->active_enrollments_count ?? $this->activeEnrollments()->count();

        return max(0, $this->capacity - $taken);
    }

    public function isFull(): bool
    {
        $remaining = $this->remainingSeats();

        return $remaining !== null && $remaining <= 0;
    }
}
