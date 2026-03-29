@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-text-muted hover:text-text-light transition duration-300" title="Back to Dashboard">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-accent">Categories</h1>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-accent hover:bg-accent-hover text-white px-4 py-2 rounded-lg font-bold transition duration-300">
            + Add New Category
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-700 text-white px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
        @if($categories->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-text-light">
                    <thead class="border-b border-gray-600 bg-primary font-medium">
                        <tr>
                            <th scope="col" class="px-6 py-4">ID</th>
                            <th scope="col" class="px-6 py-4">Name</th>
                            <th scope="col" class="px-6 py-4">Parent Category</th>
                            <th scope="col" class="px-6 py-4">Slug</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="border-b border-gray-700 hover:bg-primary transition duration-150">
                                <td class="whitespace-nowrap px-6 py-4">{{ $category->id }}</td>
                                <td class="whitespace-nowrap px-6 py-4 font-bold">
                                    {{ $category->name }}
                                    @if($category->parent_id)
                                        <span class="text-xs font-normal text-text-muted ml-2">(Subcategory)</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-accent">
                                    {{ $category->parent ? $category->parent->name : '-' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-text-muted">{{ $category->slug }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-400 hover:text-blue-300 mr-3">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category? All related products will also be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @else
            <p class="text-text-muted text-center py-4">No categories found. Click "Add New Category" to create one.</p>
        @endif
    </div>
</div>
@endsection
