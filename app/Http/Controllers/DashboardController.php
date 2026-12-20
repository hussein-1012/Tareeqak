<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isInstructor() && $user->status !== UserStatus::Active) {
            return redirect()->route('instructor.pending');
        }

        return redirect()->route($user->role->dashboardRoute());
    }
}
