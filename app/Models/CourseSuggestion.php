<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SuggestionStatus;
use Database\Factories\CourseSuggestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSuggestion extends Model
{
    /** @use HasFactory<CourseSuggestionFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'status',
        'admin_note',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => SuggestionStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(SuggestionVote::class);
    }
}
