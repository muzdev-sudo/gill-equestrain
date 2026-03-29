@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[30vh] min-h-[250px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/70 backdrop-blur-sm z-10"></div>
        <img src="{{ asset('images/checkout-hero.jpg') }}" alt="Checkout Header" class="w-full h-full object-cover">
    </div>

    <div class="relative z-20 text-center container mx-auto px-4 mt-8">
        <h1 class="text-4xl md:text-5xl font-serif-heading font-bold text-white mb-4 drop-shadow-lg">{{ __('messages.checkout') }}</h1>
        <div class="w-16 h-1 bg-accent mx-auto"></div>
    </div>
</section>

<div class="container mx-auto px-4 py-16">

    @if($errors->any())
        <div class="bg-red-600/20 border border-red-500 text-red-400 px-6 py-4 rounded-lg mb-8">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-12">
        @csrf

        <!-- Billing Details -->
        <div class="w-full lg:w-2/3">
            <div class="bg-secondary rounded-xl shadow-2xl border border-gray-700 p-8">
                <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-6 border-b border-gray-600 pb-4">{{ __('messages.shipping_info') }}</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                    <div class="md:col-span-2">
                        <label for="customer_name" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.full_name') }}</label>
                        <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300" required>
                    </div>

                    <div>
                        <label for="customer_email" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.email_address') }} *</label>
                        <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300" required>
                    </div>

                    <div>
                        <label for="customer_phone" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.phone_number') }}</label>
                        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300">
                    </div>

                    <div class="md:col-span-2">
                        <label for="shipping_address" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.full_address') }}</label>
                        <textarea id="shipping_address" name="shipping_address" rows="4" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300 resize-none" required>{{ old('shipping_address') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary & Payment -->
        <div class="w-full lg:w-1/3">
            <div class="bg-secondary rounded-xl shadow-2xl border border-gray-700 p-8 sticky top-24">
                <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-6 border-b border-gray-600 pb-4">{{ __('messages.your_order') }}</h3>

                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($cart as $id => $details)
                    <div class="flex justify-between items-center bg-primary/50 p-3 rounded border border-gray-700/50">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold text-primary bg-text-muted px-2 py-0.5 rounded-full">{{ $details['quantity'] }}</span>
                            <span class="text-text-light text-sm font-medium truncate max-w-[150px]">{{ $details['name'] }}</span>
                        </div>
                        <span class="text-accent text-sm font-bold">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="space-y-3 text-text-muted mb-6 pt-4 border-t border-gray-600">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">{{ __('messages.subtotal') }}</span>
                        <span class="text-text-light font-medium">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span>{{ __('messages.shipping') }}</span>
                        <span class="text-accent font-medium">{{ __('messages.free') }}</span>
                    </div>
                </div>

                <div class="border-t border-gray-600 pt-6 mb-8 flex justify-between items-center">
                    <span class="text-xl font-bold text-text-light uppercase tracking-wider">{{ __('messages.total') }}</span>
                    <span class="text-3xl font-bold text-accent">${{ number_format($total, 2) }}</span>
                </div>

                <div class="bg-primary/50 border border-gray-700 rounded-lg p-4 mb-8">
                    <p class="text-sm text-text-muted flex items-start gap-2">
                        <i class="fas fa-info-circle text-accent mt-0.5"></i>
                        <span>{{ __('messages.payment_info') }}</span>
                    </p>
                </div>

                <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-primary font-bold uppercase tracking-widest text-sm py-4 rounded-lg shadow-lg shadow-accent/20 transition duration-300 flex items-center justify-center gap-2 group">
                    {{ __('messages.place_order') }} <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    </form>
</div>

@endsection
