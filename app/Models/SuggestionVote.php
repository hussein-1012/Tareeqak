<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuggestionVote extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'course_suggestion_id',
        'user_id',
    ];

    public function suggestion(): BelongsTo
    {
        return $this->belongsTo(CourseSuggestion::class, 'course_suggestion_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
