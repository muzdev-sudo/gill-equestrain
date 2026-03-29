@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-text-muted hover:text-text-light mr-4">&larr; Back</a>
        <h1 class="text-3xl font-bold text-accent">Edit Product: {{ $product->designation }}</h1>
    </div>

    <div class="bg-secondary p-8 rounded-xl shadow-lg border border-gray-700 max-w-3xl">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="designation" class="block text-text-muted text-sm font-bold mb-2">Designation (Product Name)</label>
                    <input type="text" name="designation" id="designation" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('designation') border-red-500 @enderror" value="{{ old('designation', $product->designation) }}" required>
                    @error('designation')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-text-muted text-sm font-bold mb-2">Category</label>
                    <select name="category_id" id="category_id" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('category_id') border-red-500 @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="price" class="block text-text-muted text-sm font-bold mb-2">Price ($)</label>
                    <input type="number" step="0.01" name="price" id="price" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('price') border-red-500 @enderror" value="{{ old('price', $product->price) }}">
                    @error('price')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-text-muted text-sm font-bold mb-2">Update Product Image</label>
                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->designation }}" class="h-20 w-20 object-cover rounded border border-gray-600">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-2 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('image') border-red-500 @enderror" accept="image/*">
                    <p class="text-text-muted text-xs mt-1">Leave empty to keep the current image.</p>
                    @error('image')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-text-muted text-sm font-bold mb-2">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-accent hover:bg-accent-hover text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
