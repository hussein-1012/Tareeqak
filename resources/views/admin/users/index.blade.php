@extends('layouts.app')

@section('title', 'Users & Approvals — Admin')
@section('page-title', 'Users & Instructor Approvals')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
            <form method="GET" class="grid flex-1 gap-3 sm:grid-cols-4">
                <x-input name="search" :value="$search" placeholder="Search name or email..." />
                <x-select name="role" :selected="$role" placeholder="All roles" :options="collect($roles)->mapWithKeys(fn($r) => [$r->value => $r->label()])->all()" />
                <x-select name="status" :selected="$status" placeholder="All statuses" :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />
                <div class="flex gap-2">
                    <x-button type="submit" size="sm">Filter</x-button>
                    <x-button :href="route('admin.users.index')" variant="ghost" size="sm">Reset</x-button>
                </div>
            </form>

            <x-button x-data @click="$dispatch('open-modal', 'create-admin')">+ Create Admin</x-button>
        </div>

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </x-slot:head>
            @foreach($users as $user)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.02]">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <x-avatar :user="$user" size="sm" />
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3"><x-badge :color="$user->role->color()">{{ $user->role->label() }}</x-badge></td>
                    <td class="px-4 py-3"><x-badge :color="$user->status->color()">{{ $user->status->label() }}</x-badge></td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                            @if($user->isInstructor() && $user->status === \App\Enums\UserStatus::Pending)
                                <x-button x-data size="sm" variant="success" @click="$dispatch('open-modal', 'approve-{{ $user->id }}')">Approve</x-button>
                                <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                    @csrf
                                    <x-button type="submit" size="sm" variant="danger">Reject</x-button>
                                </form>
                            @elseif($user->status === \App\Enums\UserStatus::Active && $user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.suspend', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" size="sm" variant="secondary">Suspend</x-button>
                                </form>
                            @elseif($user->status === \App\Enums\UserStatus::Suspended)
                                <form method="POST" action="{{ route('admin.users.reactivate', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" size="sm" variant="success">Reactivate</x-button>
                                </form>
                            @endif

                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" size="sm" variant="ghost" class="text-rose-500">Delete</x-button>
                                </form>
                            @endif
                        </div>

                        @if($user->isInstructor() && $user->status === \App\Enums\UserStatus::Pending)
                            <x-modal name="approve-{{ $user->id }}" title="Approve {{ $user->name }}">
                                <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="space-y-4 text-left">
                                    @csrf
                                    <p class="text-sm text-slate-600 dark:text-slate-300">
                                        Approve this instructor account and select which requested course assignments to approve:
                                    </p>

                                    @if($user->teachingCourses->isNotEmpty())
                                        <div class="space-y-2">
                                            @foreach($user->teachingCourses as $course)
                                                <label class="flex items-center gap-2.5 rounded-xl border border-slate-200/70 p-2.5 text-sm dark:border-white/10">
                                                    <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" checked class="rounded border-slate-300 text-violet-600">
                                                    <span class="text-slate-800 dark:text-slate-200">{{ $course->title }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-slate-400">No pending course assignments requested.</p>
                                    @endif

                                    <div class="flex justify-end gap-2">
                                        <x-button variant="secondary" @click="$dispatch('close-modal', 'approve-{{ $user->id }}')">Cancel</x-button>
                                        <x-button type="submit" variant="success">Confirm Approval</x-button>
                                    </div>
                                </form>
                            </x-modal>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$users" />
    </div>

    <x-modal name="create-admin" title="Create Administrator">
        <form method="POST" action="{{ route('admin.users.create-admin') }}" class="space-y-4">
            @csrf
            <x-input label="Name" name="name" required />
            <x-input label="Email" name="email" type="email" required />
            <x-input label="Password" name="password" type="password" required />
            <x-input label="Confirm Password" name="password_confirmation" type="password" required />
            <div class="flex justify-end gap-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'create-admin')">Cancel</x-button>
                <x-button type="submit">Create Admin</x-button>
            </div>
        </form>
    </x-modal>
@endsection
