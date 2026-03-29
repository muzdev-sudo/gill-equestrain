@extends('layouts.app')

@section('title', 'Manage Orders')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-text-muted hover:text-text-light transition duration-300" title="Back to Dashboard">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-accent">Recent Orders</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-700 text-white px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-text-light">
                    <thead class="border-b border-gray-600 bg-primary font-medium">
                        <tr>
                            <th scope="col" class="px-6 py-4">Order ID</th>
                            <th scope="col" class="px-6 py-4">Customer</th>
                            <th scope="col" class="px-6 py-4">Total Amount</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Date</th>
                            <th scope="col" class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border-b border-gray-700 hover:bg-primary transition duration-150">
                                <td class="whitespace-nowrap px-6 py-4 font-bold text-accent">#{{ $order->id }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-bold">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-text-muted">{{ $order->customer_email }}</div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-green-400 font-bold">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full font-bold uppercase
                                        @if($order->status == 'pending') bg-yellow-600 text-white
                                        @elseif($order->status == 'processing') bg-blue-600 text-white
                                        @elseif($order->status == 'completed') bg-green-600 text-white
                                        @elseif($order->status == 'cancelled') bg-red-600 text-white
                                        @endif
                                    ">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-400 hover:text-blue-300 mr-3">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @else
            <p class="text-text-muted text-center py-4">No orders have been placed yet.</p>
        @endif
    </div>
</div>
@endsection
