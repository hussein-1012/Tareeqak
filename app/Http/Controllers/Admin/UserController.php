<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\ApproveInstructor;
use App\Enums\CourseInstructorStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveInstructorRequest;
use App\Http\Requests\Admin\CreateAdminRequest;
use App\Mail\InstructorRejectedMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();

        $users = User::query()
            ->with(['teachingCourses' => fn ($q) => $q->select(['courses.id', 'courses.title'])->wherePivot('status', CourseInstructorStatus::Pending->value)])
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))
            ->when($role && Role::tryFrom($role), fn ($q) => $q->where('role', $role))
            ->when($status && UserStatus::tryFrom($status), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate((int) config('tareeqak.pagination.table'))
            ->withQueryString();

        $roles = Role::cases();
        $statuses = UserStatus::cases();

        return view('admin.users.index', compact('users', 'roles', 'statuses', 'search', 'role', 'status'));
    }

    public function createAdmin(CreateAdminRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => Role::Admin,
            'status' => UserStatus::Active,
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'New administrator created.');
    }

    public function approveInstructor(ApproveInstructorRequest $request, User $user, ApproveInstructor $action): RedirectResponse
    {
        if (! $user->isInstructor()) {
            return back()->with('error', 'Only instructor accounts can be approved.');
        }

        $courseIds = array_map('intval', $request->validated('course_ids', []));
        $action->execute($user, $courseIds);

        return back()->with('success', "{$user->name} has been approved.");
    }

    public function rejectInstructor(User $user): RedirectResponse
    {
        if (! $user->isInstructor()) {
            return back()->with('error', 'Invalid user role.');
        }

        $user->update(['status' => UserStatus::Suspended]);
        $user->teachingCourses()->detach();

        Mail::to($user->email)->queue(new InstructorRejectedMail($user));

        return back()->with('status', "{$user->name} was rejected.");
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot suspend your own account.');
        }

        if ($user->isAdmin() && User::query()->role(Role::Admin)->status(UserStatus::Active)->count() <= 1) {
            return back()->with('error', 'Cannot suspend the last active admin.');
        }

        $user->update(['status' => UserStatus::Suspended]);

        return back()->with('status', "{$user->name} has been suspended.");
    }

    public function reactivate(User $user): RedirectResponse
    {
        $user->update(['status' => UserStatus::Active]);

        return back()->with('success', "{$user->name} has been reactivated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isAdmin() && User::query()->role(Role::Admin)->count() <= 1) {
            return back()->with('error', 'Cannot delete the last remaining admin.');
        }

        $user->delete();

        return back()->with('status', "{$user->name} has been deleted.");
    }
}
