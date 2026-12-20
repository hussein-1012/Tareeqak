<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Actions\ToggleSuggestionVote;
use App\Enums\SuggestionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CourseSuggestionRequest;
use App\Models\Category;
use App\Models\CourseSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SuggestionController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $suggestions = CourseSuggestion::query()
            ->with(['user:id,name', 'category:id,name'])
            ->withCount('votes')
            ->withExists(['votes as user_has_voted' => fn ($q) => $q->where('user_id', $userId)])
            ->orderByDesc('votes_count')
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'));

        return view('student.suggestions.index', compact('suggestions'));
    }

    public function create(): View
    {
        Gate::authorize('create', CourseSuggestion::class);

        $categories = Category::query()->orderBy('name')->pluck('name', 'id')->all();

        return view('student.suggestions.create', compact('categories'));
    }

    public function store(CourseSuggestionRequest $request): RedirectResponse
    {
        Gate::authorize('create', CourseSuggestion::class);

        CourseSuggestion::query()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'status' => SuggestionStatus::Pending,
        ]);

        return redirect()->route('student.suggestions.index')
            ->with('success', 'Course suggestion submitted!');
    }

    public function vote(Request $request, CourseSuggestion $suggestion, ToggleSuggestionVote $action): RedirectResponse
    {
        Gate::authorize('vote', $suggestion);

        $added = $action->execute($request->user(), $suggestion);

        return back()->with('success', $added ? 'Upvoted suggestion!' : 'Vote removed.');
    }
}
