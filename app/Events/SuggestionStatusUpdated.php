<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\CourseSuggestion;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SuggestionStatusUpdated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly CourseSuggestion $suggestion) {}
}
