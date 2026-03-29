@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-accent">Admin Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold transition duration-300">
                Logout
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Products Card -->
        <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
            <h2 class="text-xl font-bold text-text-light mb-2">Products</h2>
            <p class="text-text-muted mb-4">Manage your catalog, add new items, or edit existing ones.</p>
            <a href="{{ route('admin.products.index') }}" class="text-accent hover:text-accent-hover font-semibold">View Products &rarr;</a>
        </div>

        <!-- Categories Card -->
        <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
            <h2 class="text-xl font-bold text-text-light mb-2">Categories</h2>
            <p class="text-text-muted mb-4">Organize your products into categories.</p>
            <a href="{{ route('admin.categories.index') }}" class="text-accent hover:text-accent-hover font-semibold">View Categories &rarr;</a>
        </div>

        <!-- Orders Activity Placeholder -->
        <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
            <h2 class="text-xl font-bold text-text-light mb-2">Recent Orders</h2>
            <p class="text-text-muted mb-4">View recent customer orders and manage their status.</p>
            <a href="{{ route('admin.orders.index') }}" class="text-accent hover:text-accent-hover font-semibold">View Orders &rarr;</a>
        </div>
    </div>
</div>
@endsection
