@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.orders.index') }}" class="text-text-muted hover:text-text-light mr-4">&larr; Back to Orders</a>
            <h1 class="text-3xl font-bold text-accent">Order #{{ $order->id }}</h1>
        </div>
        <div class="text-text-muted">
            Placed on {{ $order->created_at->format('F d, Y h:i A') }}
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-600 border border-green-700 text-white px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Main Order Information -->
        <div class="md:col-span-2 space-y-8">
            <!-- Order Status Update -->
            <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
                <h2 class="text-xl font-bold text-text-light mb-4 border-b border-gray-600 pb-2">Update Order Status</h2>
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex items-center gap-4">
                    @csrf
                    @method('PUT')
                    <select name="status" class="bg-primary text-text-light border border-gray-600 rounded-lg py-2 px-4 focus:outline-none focus:border-accent">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="bg-accent hover:bg-accent-hover text-white px-4 py-2 rounded-lg font-bold transition duration-300">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Order Items -->
            <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
                <h2 class="text-xl font-bold text-text-light mb-4 border-b border-gray-600 pb-2">Order Items</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-primary border-b border-gray-700 text-text-muted text-xs uppercase tracking-wider">
                                <th class="p-4 font-bold">Product</th>
                                <th class="p-4 font-bold text-center">Quantity</th>
                                <th class="p-4 font-bold text-right">Unit Price</th>
                                <th class="p-4 font-bold text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 text-text-light">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-primary/50 transition-colors">
                                    <td class="p-4 flex items-center gap-3">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->designation }}" class="w-12 h-12 object-cover rounded shadow-sm border border-gray-600">
                                        @else
                                            <div class="w-12 h-12 bg-primary flex items-center justify-center rounded text-gray-400 border border-gray-600"><i class="fas fa-box"></i></div>
                                        @endif
                                        <span class="font-medium text-text-light">{{ $item->product ? $item->product->designation : 'Deleted Product' }}</span>
                                    </td>
                                    <td class="p-4 text-center">{{ $item->quantity }}</td>
                                    <td class="p-4 text-right">${{ number_format($item->price, 2) }}</td>
                                    <td class="p-4 text-right font-bold text-green-400">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-primary/50 border-t-2 border-gray-600">
                            <tr>
                                <td colspan="3" class="p-4 text-right font-bold text-text-light">Total Amount Paid:</td>
                                <td class="p-4 text-right font-bold text-green-400 text-xl">${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar / Customer Information -->
        <div class="space-y-8">
            <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
                 <h2 class="text-xl font-bold text-text-light mb-4 border-b border-gray-600 pb-2">Customer Details</h2>
                 <div class="space-y-3">
                     <div>
                         <p class="text-sm text-text-muted font-bold">Name</p>
                         <p class="text-text-light">{{ $order->customer_name }}</p>
                     </div>
                     <div>
                         <p class="text-sm text-text-muted font-bold">Email</p>
                         <p class="text-text-light">
                             <a href="mailto:{{ $order->customer_email }}" class="text-accent hover:underline">{{ $order->customer_email }}</a>
                         </p>
                     </div>
                     @if($order->customer_phone)
                     <div>
                         <p class="text-sm text-text-muted font-bold">Phone</p>
                         <p class="text-text-light">{{ $order->customer_phone }}</p>
                     </div>
                     @endif
                 </div>
            </div>

            <div class="bg-secondary p-6 rounded-xl shadow-lg border border-gray-700">
                 <h2 class="text-xl font-bold text-text-light mb-4 border-b border-gray-600 pb-2">Shipping Address</h2>
                 <p class="text-text-light whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
