@extends('layouts.app')

@section('title', 'Categories — Admin')
@section('page-title', 'Categories')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Courses</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </x-slot:head>
                @foreach($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->courses_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <x-button x-data size="sm" variant="secondary" @click="$dispatch('open-modal', 'edit-cat-{{ $category->id }}')">Edit</x-button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete category?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" size="sm" variant="ghost" class="text-rose-500">Delete</x-button>
                                </form>
                            </div>

                            <x-modal name="edit-cat-{{ $category->id }}" title="Edit Category">
                                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4 text-left">
                                    @csrf
                                    @method('PUT')
                                    <x-input label="Name" name="name" :value="$category->name" required />
                                    <div class="flex justify-end gap-2">
                                        <x-button variant="secondary" @click="$dispatch('close-modal', 'edit-cat-{{ $category->id }}')">Cancel</x-button>
                                        <x-button type="submit">Save</x-button>
                                    </div>
                                </form>
                            </x-modal>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$categories" />
        </div>

        <x-card class="h-fit">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">Add Category</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-4 space-y-4">
                @csrf
                <x-input label="Name" name="name" required placeholder="e.g. Cloud Architecture" />
                <x-button type="submit" class="w-full">Create Category</x-button>
            </form>
        </x-card>
    </div>
@endsection
