<?php

declare(strict_types=1);

namespace App\Http\Controllers\Instructor;

use App\Events\AnnouncementPosted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\AnnouncementRequest;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    public function store(AnnouncementRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('create', [Announcement::class, $course]);

        $announcement = $course->announcements()->create([
            ...$request->validated(),
            'instructor_id' => $request->user()->id,
        ]);

        event(new AnnouncementPosted($announcement));

        return back()->with('success', 'Announcement posted and students notified.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        Gate::authorize('delete', $announcement);

        $announcement->delete();

        return back()->with('status', 'Announcement removed.');
    }
}
