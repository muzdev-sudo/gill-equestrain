@extends('layouts.app')

@section('title', $product->designation)

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[30vh] min-h-[200px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/80 backdrop-blur-sm z-10"></div>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="Header" class="w-full h-full object-cover">
        @else
            <img src="{{ asset('images/products-hero.jpg') }}" alt="Header" class="w-full h-full object-cover">
        @endif
    </div>

    <div class="relative z-20 text-center container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-serif-heading font-bold text-text-light mb-4 drop-shadow-lg">{{ $product->designation }}</h1>
        <div class="w-24 h-1 bg-accent mx-auto mb-4"></div>
        <p class="text-lg text-accent uppercase tracking-widest font-bold">{{ $product->category->name ?? __('messages.uncategorized') }}</p>
    </div>
</section>

<div class="container mx-auto px-4 lg:px-8 py-16">

    <!-- Top Row: Breadcrumb -->
    <nav class="mb-10 text-sm text-gray-400 font-medium tracking-wide">
        <a href="{{ route('home') }}" class="hover:text-accent transition-colors">{{ __('messages.home') }}</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products') }}" class="hover:text-accent transition-colors">{{ __('messages.all_collections') }}</a>
        <span class="mx-2">/</span>
        @if($product->category)
            <a href="{{ route('products', ['category' => $product->category->slug]) }}" class="hover:text-accent transition-colors">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
        @endif
        <span class="text-accent">{{ $product->designation }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-16 items-start">

        <!-- Left: Large Image View -->
        <div class="w-full lg:w-1/2">
            <div class="bg-secondary rounded-2xl overflow-hidden shadow-2xl border border-gray-700/50 relative aspect-square flex items-center justify-center p-4">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->designation }}" class="w-full h-full object-contain rounded-xl hover:scale-105 transition-transform duration-700">
                @else
                    <i class="fas fa-horse text-9xl text-gray-600"></i>
                @endif
            </div>
        </div>

        <!-- Right: Product Details & Description -->
        <div class="w-full lg:w-1/2 space-y-8">
            <div>
                <p class="text-accent text-sm font-bold uppercase tracking-widest mb-3 flex items-center gap-2">
                    <i class="fas fa-tag"></i> {{ $product->category->name ?? __('messages.uncategorized') }}
                </p>
                <h2 class="text-4xl md:text-5xl font-serif-heading font-bold text-text-light leading-tight mb-6">
                    {{ $product->designation }}
                </h2>

                <!-- Price is intentionally hidden per user request, but layout preserved for aesthetics -->
                <div class="w-16 h-1 bg-accent mb-8"></div>
            </div>

            <div class="prose prose-invert prose-lg max-w-none text-text-muted leading-relaxed font-light">
                @if($product->description)
                    {!! nl2br(e($product->description)) !!}
                @else
                    <p class="italic text-gray-500">No detailed description is available for this product at the moment.</p>
                @endif
            </div>

            <!-- Action Area -->
            <div class="pt-8 border-t border-gray-800">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                    @csrf
                    <button type="submit" class="flex-1 bg-accent hover:bg-accent-hover text-primary font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-accent/20 transition-all duration-300 flex items-center justify-center gap-3 text-lg uppercase tracking-wide">
                        <i class="fas fa-cart-plus"></i> {{ __('messages.add_to_cart') }}
                    </button>
                    <a href="{{ route('contact') }}" class="flex-1 bg-secondary hover:bg-gray-700 text-text-light border border-gray-600 font-bold py-4 px-8 rounded-lg transition-all duration-300 flex items-center justify-center gap-3 text-lg uppercase tracking-wide">
                        <i class="fas fa-envelope"></i> Inquire Now
                    </a>
                </form>
            </div>

            <!-- Features / Guarantees -->
            <div class="grid grid-cols-2 gap-4 pt-6">
                <div class="flex items-center gap-3 text-gray-400 text-sm">
                    <i class="fas fa-check-circle text-accent text-lg"></i> Premium Quality
                </div>
                <div class="flex items-center gap-3 text-gray-400 text-sm">
                    <i class="fas fa-globe text-accent text-lg"></i> Global Shipping
                </div>
                <div class="flex items-center gap-3 text-gray-400 text-sm">
                    <i class="fas fa-shield-alt text-accent text-lg"></i> Secure Checkout
                </div>
                <div class="flex items-center gap-3 text-gray-400 text-sm">
                    <i class="fas fa-headset text-accent text-lg"></i> 24/7 Support
                </div>
            </div>

        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-24 pt-16 border-t border-gray-800">
        <div class="text-center mb-12">
            <h3 class="text-3xl font-serif-heading font-bold text-text-light mb-4">You May Also Like</h3>
            <div class="w-16 h-1 bg-accent mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($relatedProducts as $related)
                <div class="bg-secondary rounded-xl overflow-hidden shadow-lg border border-gray-700/50 group hover:-translate-y-2 transition-transform duration-300">
                    <a href="{{ route('product.show', $related->id) }}" class="block">
                        <div class="relative h-48 overflow-hidden bg-primary flex items-center justify-center">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->designation }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <i class="fas fa-horse text-4xl text-gray-600"></i>
                            @endif
                        </div>
                        <div class="p-5 text-center">
                            <h4 class="text-lg font-bold text-text-light mb-2 font-serif-heading truncate">{{ $related->designation }}</h4>
                            <p class="text-accent text-xs font-bold uppercase tracking-wider">{{ $related->category->name ?? '' }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
