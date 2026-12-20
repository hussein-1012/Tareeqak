<?php

declare(strict_types=1);

namespace App\Http\Controllers\Instructor;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Services\InstructorDashboardStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, InstructorDashboardStats $statsService): View
    {
        $stats = $statsService->get($request->user());

        return view('instructor.dashboard', compact('stats'));
    }

    public function pending(Request $request): RedirectResponse|View
    {
        if ($request->user()->status === UserStatus::Active) {
            return redirect()->route('instructor.dashboard');
        }

        return view('instructor.pending');
    }
}
