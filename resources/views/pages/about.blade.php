@extends('layouts.app')

@section('title', 'About Our Heritage')

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[50vh] min-h-[400px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/80 backdrop-blur-sm z-10"></div>
        <img src="{{ asset('images/about-hero.jpg') }}" alt="About Header" class="w-full h-full object-cover opacity-50">
    </div>

    <div class="relative z-20 text-center container mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-serif-heading font-bold text-text-light mb-4 drop-shadow-lg">{{ __('messages.about_hero_title') }}</h1>
        <div class="w-24 h-1 bg-accent mx-auto mb-6"></div>
        <p class="text-xl text-text-light max-w-2xl mx-auto font-light tracking-wide">{{ __('messages.about_hero_subtitle') }}</p>
    </div>
</section>

<!-- Content Block 1: The Origin -->
<section class="py-24 bg-primary">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2 order-2 lg:order-1">
                <h2 class="text-SM text-accent uppercase font-bold tracking-[0.2em] mb-4">{{ __('messages.the_origin_subtitle') }}</h2>
                <h3 class="text-4xl md:text-5xl font-serif-heading font-bold text-text-light mb-6">{{ __('messages.gill_equestrian') }}</h3>
                <p class="text-text-muted text-lg leading-relaxed mb-6">
                    {{ __('messages.origin_p1') }}
                </p>
                <p class="text-text-muted text-lg leading-relaxed mb-8">
                    {{ __('messages.origin_p2') }}
                </p>
                <div class="grid grid-cols-2 gap-8 border-t border-gray-700/50 pt-8 mt-8">
                    <div>
                        <span class="block text-4xl font-bold text-text-light font-serif-heading mb-2">14+</span>
                        <span class="text-sm text-accent uppercase tracking-wider font-bold">{{ __('messages.years_experience') }}</span>
                    </div>
                    <div>
                        <span class="block text-4xl font-bold text-text-light font-serif-heading mb-2">100%</span>
                        <span class="text-sm text-accent uppercase tracking-wider font-bold">{{ __('messages.hand_finished') }}</span>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 order-1 lg:order-2">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                    <div class="absolute inset-0 bg-accent/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10 pointer-events-none"></div>
                    <img src="{{ asset('images/about-origin.jpg') }}" alt="Leather Crafting" class="w-full h-auto object-cover transform scale-100 group-hover:scale-105 transition-transform duration-700">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Promise Row -->
<section class="py-20 bg-secondary border-t border-b border-gray-800">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-serif-heading font-bold text-text-light mb-4">{{ __('messages.manufacturing_process') }}</h2>
            <div class="w-16 h-1 bg-accent mx-auto"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">

            <div class="p-8 rounded-xl bg-primary shadow-lg border border-gray-700/50 hover:border-accent/50 transition duration-300 group">
                <div class="w-16 h-16 mx-auto bg-accent/10 text-accent rounded-full flex items-center justify-center mb-6 text-2xl group-hover:bg-accent group-hover:text-primary transition-colors">
                    <i class="fas fa-microscope"></i>
                </div>
                <h4 class="text-xl font-bold text-text-light mb-4">{{ __('messages.metallurgy_testing') }}</h4>
                <p class="text-text-muted text-sm leading-relaxed">{{ __('messages.metallurgy_desc') }}</p>
            </div>

            <div class="p-8 rounded-xl bg-primary shadow-lg border border-gray-700/50 hover:border-accent/50 transition duration-300 group">
                <div class="w-16 h-16 mx-auto bg-accent/10 text-accent rounded-full flex items-center justify-center mb-6 text-2xl group-hover:bg-accent group-hover:text-primary transition-colors">
                    <i class="fas fa-industry"></i>
                </div>
                <h4 class="text-xl font-bold text-text-light mb-4">{{ __('messages.production_units') }}</h4>
                <p class="text-text-muted text-sm leading-relaxed">{{ __('messages.production_desc') }}</p>
            </div>

            <div class="p-8 rounded-xl bg-primary shadow-lg border border-gray-700/50 hover:border-accent/50 transition duration-300 group">
                <div class="w-16 h-16 mx-auto bg-accent/10 text-accent rounded-full flex items-center justify-center mb-6 text-2xl group-hover:bg-accent group-hover:text-primary transition-colors">
                    <i class="fas fa-hammer"></i>
                </div>
                <h4 class="text-xl font-bold text-text-light mb-4">{{ __('messages.assembling') }}</h4>
                <p class="text-text-muted text-sm leading-relaxed">{{ __('messages.assembling_desc') }}</p>
            </div>

             <div class="p-8 rounded-xl bg-primary shadow-lg border border-gray-700/50 hover:border-accent/50 transition duration-300 group">
                <div class="w-16 h-16 mx-auto bg-accent/10 text-accent rounded-full flex items-center justify-center mb-6 text-2xl group-hover:bg-accent group-hover:text-primary transition-colors">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <h4 class="text-xl font-bold text-text-light mb-4">{{ __('messages.quality_control') }}</h4>
                <p class="text-text-muted text-sm leading-relaxed">{{ __('messages.quality_control_desc') }}</p>
            </div>

        </div>
    </div>
</section>

<!-- Mission & Vision Split Section -->
<section class="py-24 bg-primary border-b border-gray-800">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <!-- Mission -->
            <div class="bg-secondary p-10 rounded-2xl shadow-xl border border-gray-700/50 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-bl-[100px] -z-0 transition-transform duration-500 group-hover:scale-110"></div>
                <div class="relative z-10">
                    <h3 class="text-3xl font-serif-heading font-bold text-text-light mb-6 flex items-center gap-3">
                        <i class="fas fa-bullseye text-accent"></i> {{ __('messages.our_mission') }}
                    </h3>
                    <p class="text-text-muted leading-relaxed mb-6">
                        {{ __('messages.mission_p1') }}
                    </p>
                    <p class="font-bold text-text-light mb-4">{{ __('messages.committed_to') }}</p>
                    <ul class="space-y-3 text-text-muted mb-8">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.m1') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.m2') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.m3') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.m4') }}</span></li>
                    </ul>
                    <p class="text-text-light font-medium italic border-l-4 border-accent pl-4">
                        {{ __('messages.mission_quote') }}
                    </p>
                </div>
            </div>

            <!-- Vision -->
            <div class="bg-secondary p-10 rounded-2xl shadow-xl border border-gray-700/50 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-bl-[100px] -z-0 transition-transform duration-500 group-hover:scale-110"></div>
                <div class="relative z-10">
                    <h3 class="text-3xl font-serif-heading font-bold text-text-light mb-6 flex items-center gap-3">
                        <i class="fas fa-eye text-accent"></i> {{ __('messages.our_vision') }}
                    </h3>
                    <p class="text-text-muted leading-relaxed mb-6">
                        {{ __('messages.vision_p1') }}
                    </p>
                    <p class="font-bold text-text-light mb-4">{{ __('messages.aim_to') }}</p>
                    <ul class="space-y-3 text-text-muted mb-8">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.v1') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.v2') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.v3') }}</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-accent mt-1"></i> <span>{{ __('messages.v4') }}</span></li>
                    </ul>
                    <p class="text-text-light font-medium italic border-l-4 border-accent pl-4">
                        {{ __('messages.vision_quote') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-24 bg-primary">
    <div class="container mx-auto px-4 lg:px-8 text-center max-w-4xl">
        <h2 class="text-sm text-accent uppercase font-bold tracking-[0.2em] mb-4">{{ __('messages.gill_advantage') }}</h2>
        <h3 class="text-4xl md:text-5xl font-serif-heading font-bold text-text-light mb-8">{{ __('messages.why_choose_us') }}</h3>

        <p class="text-text-muted text-lg leading-relaxed mb-6">
            {{ __('messages.why_p1') }}
        </p>
        <p class="text-text-muted text-lg leading-relaxed mb-6">
            {{ __('messages.why_p2') }}
        </p>
        <div class="bg-secondary/50 p-6 md:p-8 rounded-xl border border-accent/30 mt-10">
            <p class="text-text-light text-xl font-serif-heading leading-relaxed italic">
                {{ __('messages.why_quote') }}
            </p>
        </div>
    </div>
</section>

<!-- Our Clients -->
<section class="py-16 bg-secondary border-t border-gray-800">
    <div class="container mx-auto px-4 lg:px-8 text-center max-w-6xl">
        <div class="flex flex-row justify-center items-center gap-4 md:gap-8 lg:gap-12 w-full">
            <!-- Client 1 -->
            <div class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 rounded-xl md:rounded-2xl bg-primary shadow-md md:shadow-xl shadow-gray-900/50 flex flex-col items-center justify-center p-2 sm:p-4 border border-gray-700/50 transition-all duration-500 overflow-hidden group shrink-0">
                <img src="{{ asset('images/client-1.jpeg') }}" alt="Client 1" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500 opacity-80 group-hover:opacity-100 group-hover:scale-110">
            </div>
            <!-- Client 2 -->
            <div class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 rounded-xl md:rounded-2xl bg-primary shadow-md md:shadow-xl shadow-gray-900/50 flex flex-col items-center justify-center p-2 sm:p-4 border border-gray-700/50 transition-all duration-500 overflow-hidden group shrink-0">
                <img src="{{ asset('images/client-2.jpeg') }}" alt="Client 2" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500 opacity-80 group-hover:opacity-100 group-hover:scale-110">
            </div>
            <!-- Client 3 -->
            <div class="w-32 h-32 sm:w-40 sm:h-40 md:w-48 md:h-48 rounded-xl md:rounded-2xl bg-primary shadow-md md:shadow-xl shadow-gray-900/50 flex flex-col items-center justify-center p-2 sm:p-4 border border-gray-700/50 transition-all duration-500 overflow-hidden group shrink-0">
                <img src="{{ asset('images/client-3.jpeg') }}" alt="Client 3" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500 opacity-80 group-hover:opacity-100 group-hover:scale-110">
            </div>
        </div>
    </div>
</section>

@endsection
