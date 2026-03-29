@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-text-muted hover:text-text-light mr-4">&larr; Back</a>
        <h1 class="text-3xl font-bold text-accent">Edit Category: {{ $category->name }}</h1>
    </div>

    <div class="bg-secondary p-8 rounded-xl shadow-lg border border-gray-700 max-w-2xl">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="name" class="block text-text-muted text-sm font-bold mb-2">Category Name</label>
                <input type="text" name="name" id="name" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('name') border-red-500 @enderror" value="{{ old('name', $category->name) }}" required>
                @error('name')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="parent_id" class="block text-text-muted text-sm font-bold mb-2">Parent Category (Optional)</label>
                <select name="parent_id" id="parent_id" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200">
                    <option value="">None (Top Level Category)</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-accent hover:bg-accent-hover text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
