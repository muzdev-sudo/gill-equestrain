@extends('layouts.app')

@section('title', 'Our Collections')

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[40vh] min-h-[300px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/70 backdrop-blur-sm z-10"></div>
        <img src="{{ asset('images/products-hero.jpg') }}" alt="Products Header" class="w-full h-full object-cover">
    </div>

    <div class="relative z-20 text-center container mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-serif-heading font-bold text-text-light mb-4 drop-shadow-lg">{{ __('messages.the_collection') }}</h1>
        <div class="w-24 h-1 bg-accent mx-auto mb-6"></div>
        <p class="text-xl text-text-light max-w-2xl mx-auto font-light tracking-wide">{{ __('messages.collection_subtitle') }}</p>
    </div>
</section>

<div id="collection-grid" class="container mx-auto px-4 lg:px-8 py-16 scroll-mt-24">
    <div class="flex flex-col lg:flex-row gap-12">

        <!-- Sidebar: Categories Filter -->
        <aside class="w-full lg:w-1/4">
            <div class="bg-secondary p-8 rounded-xl shadow-lg border border-gray-700/50 sticky top-24">
                <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-6 border-b border-gray-600 pb-4">{{ __('messages.categories') }}</h3>
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('products') }}#collection-grid" class="text-text-muted hover:text-accent font-medium transition-colors flex items-center justify-between group">
                            <span>{{ __('messages.all_products') }}</span>
                            <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>
                    </li>
                    @foreach($categories as $category)
                    @php
                        $isActiveParent = request('category') === $category->slug;
                        $isActiveSub = $category->subcategories->contains('slug', request('category'));
                        $isOpen = $isActiveParent || $isActiveSub;
                    @endphp
                    <li class="mb-3">
                        <div class="flex items-center justify-between group">
                            <a href="{{ route('products', ['category' => $category->slug]) }}#collection-grid" class="text-text-muted hover:text-accent font-medium flex-1 text-lg transition-colors {{ $isActiveParent ? 'text-accent font-bold' : '' }}">
                                {{ $category->name }}
                            </a>
                            @if($category->subcategories->count() > 0)
                                <button onclick="toggleSubcategory('sub-{{ $category->id }}', 'icon-{{ $category->id }}')" class="p-2 -mr-2 text-gray-400 hover:text-accent transition-colors focus:outline-none" aria-label="Toggle Subcategories">
                                    <i id="icon-{{ $category->id }}" class="fas fa-chevron-down text-xs transition-transform duration-300 {{ $isOpen ? 'rotate-180 text-accent' : '' }}"></i>
                                </button>
                            @else
                                <i class="fas fa-chevron-right text-xs opacity-0 group-hover:opacity-100 transition-opacity text-text-muted"></i>
                            @endif
                        </div>

                        <!-- Subcategories -->
                        @if($category->subcategories->count() > 0)
                        <ul id="sub-{{ $category->id }}" class="pl-4 mt-2 space-y-2 border-l border-gray-600/50 transition-all duration-300 {{ $isOpen ? '' : 'hidden' }}">
                            @foreach($category->subcategories as $sub)
                            <li>
                                <a href="{{ route('products', ['category' => $sub->slug]) }}#collection-grid" class="text-text-muted hover:text-accent font-medium text-sm transition-colors flex items-center group {{ request('category') === $sub->slug ? 'text-accent font-bold' : '' }}">
                                    <span class="-ml-[5px] w-2 h-2 rounded-full bg-gray-600 mr-3 group-hover:bg-accent transition-colors {{ request('category') === $sub->slug ? 'bg-accent' : '' }}"></span>
                                    <span>{{ $sub->name }}</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <!-- Dropdown Script -->
        <script>
            function toggleSubcategory(listId, iconId) {
                const list = document.getElementById(listId);
                const icon = document.getElementById(iconId);
                if (list.classList.contains('hidden')) {
                    list.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                } else {
                    list.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            }
        </script>

        <!-- Main Product Grid -->
        <div class="w-full lg:w-3/4">
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8">
                    @foreach($products as $product)
                        <div class="bg-secondary flex flex-col justify-between rounded-xl overflow-hidden shadow-lg border border-gray-700/50 group hover:-translate-y-2 transition-transform duration-300 h-full">
                            <a href="{{ route('product.show', $product->id) }}" class="block relative">
                                <!-- Product Image Container -->
                                <div class="relative h-64 overflow-hidden bg-primary flex items-center justify-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->designation }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    @else
                                        <i class="fas fa-horse text-6xl text-gray-600"></i>
                                    @endif

                                    <!-- Hover Overlay: View Details Button -->
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[1px]">
                                        <span class="bg-accent text-primary font-bold py-2 px-6 rounded-full transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 text-sm uppercase tracking-wider shadow-lg">
                                            View Details
                                        </span>
                                    </div>
                                </div>

                                <!-- Product Info -->
                                <div class="p-6 text-center">
                                    <p class="text-accent text-xs font-bold uppercase tracking-wider mb-2">{{ $product->category->name ?? __('messages.uncategorized') }}</p>
                                    <h3 class="text-xl font-bold text-text-light mb-3 font-serif-heading">{{ $product->designation }}</h3>
                                </div>
                            </a>

                            <!-- Add to cart remains at the bottom, separate from main link -->
                            <div class="px-6 pb-10 mt-auto border-t border-gray-700/30 pt-6 flex justify-between items-center">
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-primary font-bold py-3 px-4 rounded transition-colors duration-300 flex items-center justify-center gap-2 text-sm uppercase">
                                        <i class="fas fa-cart-plus"></i> {{ __('messages.add_to_cart') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12 flex justify-center">
                    {{ $products->fragment('collection-grid')->links('pagination::tailwind') }}
                </div>
            @else
                <div class="text-center py-20 bg-secondary rounded-xl border border-gray-700/50">
                    <i class="fas fa-box-open text-6xl text-gray-600 mb-4"></i>
                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-2">{{ __('messages.no_products') }}</h3>
                    <p class="text-text-muted">{{ __('messages.no_products_desc') }}</p>
                </div>
            @endif
        </div>

    </div>
</div>

@endsection
