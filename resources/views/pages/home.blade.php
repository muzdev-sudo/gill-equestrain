@extends('layouts.app')

@section('title', 'Premium Equestrian Gear & Accessories')

@section('content')

<!-- Hero Section -->
<section class="relative h-[80vh] min-h-[600px] flex items-center justify-center overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0A192F] via-[#112240] to-accent opacity-90"></div>
        <img src="{{ asset('images/hero-bg.jpeg') }}" alt="Equestrian Riding" class="w-full h-full object-cover opacity-30 mix-blend-overlay">
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 container mx-auto px-4 text-center">
        <span class="block text-accent font-bold tracking-[0.3em] uppercase mb-4 animate-fade-in-up">{{ __('messages.hero_since') }}</span>
        <h1 class="text-5xl md:text-7xl font-serif-heading font-bold text-white mb-6 leading-tight drop-shadow-lg">
            {{ __('messages.hero_title_1') }} <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-accent to-[#fff8d6] italic font-light">{{ __('messages.hero_title_2') }}</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto mb-10 font-medium leading-relaxed drop-shadow-md">
            {{ __('messages.hero_subtitle') }}
        </p>
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
            <a href="{{ route('products') }}" class="px-8 py-4 bg-accent text-primary font-bold uppercase tracking-wider text-sm rounded-none border border-accent hover:bg-transparent hover:text-accent transition duration-300 w-full sm:w-auto">
                {{ __('messages.shop_collection') }}
            </a>
            <a href="{{ route('about') }}" class="px-8 py-4 bg-transparent text-white font-bold uppercase tracking-wider text-sm rounded-none border border-white hover:bg-white hover:text-primary transition duration-300 w-full sm:w-auto flex items-center justify-center gap-2">
                <i class="fas fa-play-circle text-lg"></i> {{ __('messages.our_story') }}
            </a>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-24 bg-primary relative">
    <div class="container mx-auto px-4 lg:px-8">

        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md::text-5xl font-serif-heading font-bold text-text-light mb-4">{{ __('messages.curated_excellence') }}</h2>
            <div class="w-24 h-1 bg-accent mx-auto"></div>
            <p class="mt-6 text-text-muted max-w-2xl mx-auto text-lg">{{ __('messages.curated_subtitle') }}</p>
        </div>

        <!-- Category Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Category 1 -->
            <a href="{{ route('products') }}" class="group relative h-96 overflow-hidden rounded-lg shadow-2xl block border border-gray-200">
                <img src="{{ asset('images/saddles.jpg') }}" alt="Saddles" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <!-- Removed bottom gradient, optionally keeping a very subtle dark overlay for image contrast if needed, or none at all. Since user wants no white, we just remove the `via-primary/50 to-transparent` part that might have looked white/light. -->
                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 bg-white/90 backdrop-blur-sm">
                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-2">{{ __('messages.premium_saddles') }}</h3>
                    <p class="text-accent uppercase text-xs font-bold tracking-widest opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100">{{ __('messages.explore') }} &rarr;</p>
                </div>
            </a>

            <!-- Category 2 -->
            <a href="{{ route('products') }}" class="group relative h-96 overflow-hidden rounded-lg shadow-2xl block md:-translate-y-8 border border-gray-200">
                <img src="{{ asset('images/apparel.jpg') }}" alt="Apparel" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 bg-white/90 backdrop-blur-sm">
                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-2">{{ __('messages.rider_apparel') }}</h3>
                    <p class="text-accent uppercase text-xs font-bold tracking-widest opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100">{{ __('messages.explore') }} &rarr;</p>
                </div>
            </a>

            <!-- Category 3 -->
            <a href="{{ route('products') }}" class="group relative h-96 overflow-hidden rounded-lg shadow-2xl block border border-gray-200">
                <img src="{{ asset('images/accessories.jpeg') }}" alt="Accessories" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors duration-300"></div>
                <div class="absolute bottom-0 left-0 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 bg-white/90 backdrop-blur-sm">
                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-2">{{ __('messages.horse_care') }}</h3>
                    <p class="text-accent uppercase text-xs font-bold tracking-widest opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100">{{ __('messages.explore') }} &rarr;</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Our Craftsmanship Section -->
<section class="py-24 bg-secondary border-t border-gray-800">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2">
                <div class="relative">
                    <img src="{{ asset('images/craftsmanship.jpg') }}" alt="Craftsmanship" class="rounded-xl shadow-2xl relative z-10 w-full">
                    <!-- Decorative Behind Image -->
                    <div class="absolute -top-6 -right-6 w-full h-full border-2 border-accent rounded-xl z-0 hidden md:block"></div>
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <span class="text-accent uppercase font-bold tracking-[0.2em] text-sm">{{ __('messages.gill_difference') }}</span>
                <h2 class="text-4xl md:text-5xl font-serif-heading font-bold text-text-light mt-4 mb-6 leading-tight">{{ __('messages.heritage_innovation') }}</h2>
                <p class="text-text-muted text-lg mb-8 leading-relaxed">
                    {{ __('messages.heritage_desc') }}
                </p>

                <ul class="space-y-4 mb-10">
                    <li class="flex items-start gap-4">
                        <div class="h-8 w-8 rounded-full bg-accent/20 flex items-center justify-center shrink-0 mt-1">
                            <i class="fas fa-check text-accent text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-text-light font-bold text-lg">{{ __('messages.premium_leather') }}</h4>
                            <p class="text-text-muted text-sm">{{ __('messages.premium_leather_desc') }}</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="h-8 w-8 rounded-full bg-accent/20 flex items-center justify-center shrink-0 mt-1">
                            <i class="fas fa-check text-accent text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-text-light font-bold text-lg">{{ __('messages.ergonomic_design') }}</h4>
                            <p class="text-text-muted text-sm">{{ __('messages.ergonomic_design_desc') }}</p>
                        </div>
                    </li>
                </ul>

                <a href="{{ route('products') }}" class="inline-flex items-center gap-2 text-accent font-bold uppercase tracking-wider hover:text-white transition-colors group">
                    {{ __('messages.learn_more') }}
                    <i class="fas fa-long-arrow-alt-right transform group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
