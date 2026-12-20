<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\ConvertSuggestionToCourse;
use App\Enums\SuggestionStatus;
use App\Events\SuggestionStatusUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateSuggestionRequest;
use App\Models\CourseSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuggestionController extends Controller
{
    public function index(): View
    {
        $suggestions = CourseSuggestion::query()
            ->with(['user:id,name', 'category:id,name'])
            ->withCount('votes')
            ->orderByDesc('votes_count')
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'));

        return view('admin.suggestions.index', compact('suggestions'));
    }

    public function approve(ModerateSuggestionRequest $request, CourseSuggestion $suggestion): RedirectResponse
    {
        $suggestion->update([
            'status' => SuggestionStatus::Approved,
            'admin_note' => $request->validated('admin_note'),
        ]);

        event(new SuggestionStatusUpdated($suggestion));

        return back()->with('success', 'Suggestion approved.');
    }

    public function reject(ModerateSuggestionRequest $request, CourseSuggestion $suggestion): RedirectResponse
    {
        $suggestion->update([
            'status' => SuggestionStatus::Rejected,
            'admin_note' => $request->validated('admin_note'),
        ]);

        event(new SuggestionStatusUpdated($suggestion));

        return back()->with('status', 'Suggestion rejected.');
    }

    public function convert(Request $request, CourseSuggestion $suggestion, ConvertSuggestionToCourse $action): RedirectResponse
    {
        $course = $action->execute($suggestion, $request->user());

        return redirect()->route('admin.courses.edit', $course)
            ->with('success', 'Suggestion converted to a draft course! You can now refine and publish it.');
    }
}
