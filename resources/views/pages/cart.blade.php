@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[30vh] min-h-[250px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/70 backdrop-blur-sm z-10"></div>
        <img src="{{ asset('images/cart-hero.webp') }}" alt="Cart Header" class="w-full h-full object-cover">
    </div>

    <div class="relative z-20 text-center container mx-auto px-4 mt-8">
        <h1 class="text-4xl md:text-5xl font-serif-heading font-bold text-white mb-4 drop-shadow-lg">{{ __('messages.shopping_cart') }}</h1>
        <div class="w-16 h-1 bg-accent mx-auto"></div>
    </div>
</section>

<div class="container mx-auto px-4 py-16">

    @if(session('success'))
        <div class="bg-green-600/20 border border-green-500 text-green-400 px-6 py-4 rounded-lg mb-8 flex items-center gap-3 w-full max-w-4xl mx-auto">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            <!-- Cart Items List -->
            <div class="w-full lg:w-2/3">
                <div class="bg-secondary rounded-xl shadow-2xl border border-gray-700 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-primary border-b border-gray-700 text-text-muted text-xs uppercase tracking-wider">
                                <th class="p-6 font-bold">{{ __('messages.product') }}</th>
                                <th class="p-6 font-bold text-center">{{ __('messages.quantity') }}</th>
                                <th class="p-6 font-bold text-right">{{ __('messages.price') }}</th>
                                <th class="p-6 font-bold text-center">{{ __('messages.action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 text-text-light">
                            @foreach(session('cart') as $id => $details)
                                <tr class="hover:bg-primary/50 transition-colors">
                                    <td class="p-6 flex items-center gap-4">
                                        <div class="w-20 h-20 rounded-lg overflow-hidden bg-primary shrink-0 border border-gray-700">
                                            @if($details['image'])
                                                <img src="{{ Storage::url($details['image']) }}" alt="{{ $details['name'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fas fa-horse fa-2x"></i></div>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-serif-heading font-bold text-lg leading-tight">{{ $details['name'] }}</h4>
                                            <p class="text-accent text-sm font-medium mt-1">${{ number_format($details['price'], 2) }}</p>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <span class="inline-block bg-primary border border-gray-600 px-4 py-2 rounded text-sm font-bold">
                                            x{{ $details['quantity'] }}
                                        </span>
                                    </td>
                                    <td class="p-6 text-right font-bold text-lg text-green-400">
                                        ${{ number_format($details['price'] * $details['quantity'], 2) }}
                                    </td>
                                    <td class="p-6 text-center">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 w-10 h-10 rounded-full flex items-center justify-center transition-colors mx-auto" title="Remove Item">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    <a href="{{ route('products') }}" class="text-text-muted hover:text-accent font-medium flex items-center gap-2 group transition-colors">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> {{ __('messages.continue_shopping') }}
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-full lg:w-1/3">
                <div class="bg-secondary rounded-xl shadow-2xl border border-gray-700 p-8 sticky top-24">
                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-6 border-b border-gray-600 pb-4">{{ __('messages.order_summary') }}</h3>

                    <div class="space-y-4 text-text-muted mb-6">
                        <div class="flex justify-between items-center">
                            <span>{{ __('messages.subtotal') }}</span>
                            <span class="text-text-light font-medium">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>{{ __('messages.shipping') }}</span>
                            <span class="text-text-light font-medium">{{ __('messages.calculated_checkout') }}</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-600 pt-6 mb-8 flex justify-between items-center">
                        <span class="text-lg font-bold text-text-light uppercase tracking-wider">{{ __('messages.total') }}</span>
                        <span class="text-3xl font-bold text-accent">${{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full bg-accent hover:bg-accent-hover text-primary font-bold uppercase tracking-widest text-sm py-4 rounded-lg shadow-lg shadow-accent/20 transition duration-300 text-center flex items-center justify-center gap-2 group">
                        {{ __('messages.proceed_checkout') }} <i class="fas fa-lock group-hover:translate-x-1 text-xs opacity-70 transition-transform"></i>
                    </a>

                    <div class="mt-6 flex justify-center gap-4 text-gray-500 text-xl">
                        <i class="fab fa-cc-visa hover:text-text-muted transition-colors"></i>
                        <i class="fab fa-cc-mastercard hover:text-text-muted transition-colors"></i>
                        <i class="fab fa-cc-paypal hover:text-text-muted transition-colors"></i>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-24 bg-secondary rounded-xl border border-gray-700 shadow-2xl max-w-4xl mx-auto">
            <div class="w-24 h-24 bg-primary rounded-full flex items-center justify-center mx-auto mb-6 border border-gray-600 text-text-muted shadow-inner">
                <i class="fas fa-shopping-basket text-4xl"></i>
            </div>
            <h3 class="text-3xl font-serif-heading font-bold text-text-light mb-4">{{ __('messages.cart_empty') }}</h3>
            <p class="text-text-muted mb-8 max-w-md mx-auto text-lg leading-relaxed">{{ __('messages.cart_empty_desc') }}</p>
            <a href="{{ route('products') }}" class="bg-accent hover:bg-accent-hover text-primary font-bold uppercase tracking-wider px-8 py-4 rounded-full transition duration-300 inline-block shadow-lg">
                {{ __('messages.start_shopping') }}
            </a>
        </div>
    @endif
</div>

@endsection
