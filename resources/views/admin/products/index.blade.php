@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-text-muted hover:text-text-light transition duration-300" title="Back to Dashboard">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-accent">Products</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-accent hover:bg-accent-hover text-white px-4 py-2 rounded-lg font-bold transition duration-300">
            + Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-700 text-white px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-text-light">
                    <thead class="border-b border-gray-600 bg-primary font-medium">
                        <tr>
                            <th scope="col" class="px-6 py-4">Image</th>
                            <th scope="col" class="px-6 py-4">Designation</th>
                            <th scope="col" class="px-6 py-4">Category</th>
                            <th scope="col" class="px-6 py-4">Price</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="border-b border-gray-700 hover:bg-primary transition duration-150">
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->designation }}" class="h-12 w-12 object-cover rounded">
                                    @else
                                        <div class="h-12 w-12 bg-gray-600 rounded flex items-center justify-center text-xs text-gray-300">No Img</div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-bold">{{ $product->designation }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-text-muted">{{ $product->category->name ?? 'N/A' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-green-400 font-bold">${{ number_format($product->price, 2) }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-400 hover:text-blue-300 mr-3">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this product?');">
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
                {{ $products->links() }}
            </div>
        @else
            <p class="text-text-muted text-center py-4">No products found. Click "Add New Product" to create one.</p>
        @endif
    </div>
</div>
@endsection
