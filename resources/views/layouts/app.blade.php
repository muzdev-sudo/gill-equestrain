<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gill Equestrian | @yield('title', 'Premium Equestrian Gear')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body { font-family: 'Outfit', sans-serif; }
        .font-serif-heading { font-family: 'Playfair Display', serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.90); /* White with high opacity */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-primary text-text-light antialiased selection:bg-accent selection:text-white flex flex-col min-h-screen overflow-x-hidden w-full max-w-[100vw]">

    <!-- Top Contact Bar -->
    <div class="bg-secondary py-2 border-b border-gray-700/50 text-xs md:text-sm font-medium tracking-wide">
        <div class="container mx-auto px-4 lg:px-8 flex justify-between items-center text-text-muted">
            <div class="flex items-center space-x-6 rtl:space-x-reverse">
                <a href="tel:+923280365310" class="hover:text-accent transition duration-300 flex items-center gap-2">
                    <i class="fas fa-phone-alt"></i> <span>+923280365310</span>
                </a>
                <a href="mailto:Info@gillequestrian.com" class="hover:text-accent transition duration-300 hidden md:flex items-center gap-2">
                    <i class="fas fa-envelope"></i> <span>Info@gillequestrian.com</span>
                </a>
            </div>

            <!-- Language Switcher -->
            @if(!request()->is('admin*'))
            <div class="flex items-center space-x-3">
                <i class="fas fa-globe text-accent"></i>
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" class="uppercase hover:text-accent transition-colors {{ app()->getLocale() == $localeCode ? 'text-accent font-bold border-b border-accent' : '' }}">
                        {{ $localeCode }}
                    </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="glass-nav sticky top-0 z-50 shadow-[0_4px_30px_rgba(0,0,0,0.1)] border-b border-gray-700/30 transition-all duration-300" id="mainHeader">
        <div class="container mx-auto px-4 lg:px-8 py-4 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="h-12 w-12 md:h-14 md:w-14 bg-white rounded-full flex items-center justify-center shadow-lg shadow-accent/20 group-hover:scale-105 transition-transform duration-300 overflow-hidden border border-gray-200">
                    <img src="{{ asset('images/logo.jpeg') }}" alt="Gill Equestrian Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-2xl font-serif-heading font-bold tracking-wider text-text-light group-hover:text-accent transition-colors duration-300">
                    GILL <span class="text-accent font-light italic">Equestrian</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center space-x-8 rtl:space-x-reverse font-medium tracking-wide">
                <a href="{{ route('home') }}" class="text-text-light hover:text-accent transition duration-300 relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-accent after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left uppercase text-sm {{ request()->routeIs('home') ? 'text-accent' : '' }}">{{ __('messages.home') }}</a>
                <a href="{{ route('about') }}" class="text-text-light hover:text-accent transition duration-300 relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-accent after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left uppercase text-sm {{ request()->routeIs('about') ? 'text-accent' : '' }}">{{ __('messages.about') }}</a>
                <a href="{{ route('products') }}" class="text-text-light hover:text-accent transition duration-300 relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-accent after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left uppercase text-sm {{ request()->routeIs('products') ? 'text-accent' : '' }}">{{ __('messages.products') }}</a>
                <a href="{{ route('contact') }}" class="text-text-light hover:text-accent transition duration-300 relative after:content-[''] after:absolute after:w-full after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:bg-accent after:origin-bottom-right after:transition-transform after:duration-300 hover:after:scale-x-100 hover:after:origin-bottom-left uppercase text-sm {{ request()->routeIs('contact') ? 'text-accent' : '' }}">{{ __('messages.contact') }}</a>
            </nav>

            <!-- Actions (Cart/Mobile Toggle) -->
            <div class="flex items-center gap-4">
                <a href="{{ route('cart.index') }}" class="relative text-text-light hover:text-accent transition duration-300">
                    <i class="fas fa-shopping-bag text-2xl"></i>
                    @php $cartCount = count((array) session('cart')); @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-2 bg-accent text-primary text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-primary">
                            {{ $cartCount }}
                        </span>
                    @else
                        <span class="absolute -top-1 -right-2 bg-accent text-primary text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-primary">0</span>
                    @endif
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-text-light hover:text-accent focus:outline-none transition-transform duration-300">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu moved to bottom of body -->
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Premium Footer -->
    <footer class="bg-secondary relative mt-20 border-t border-gray-700/50 overflow-hidden">
        <!-- Decorative Top Border -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-accent to-transparent opacity-50"></div>

        <div class="container mx-auto px-4 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left rtl:text-right">

                <!-- Brand Info -->
                <div class="space-y-6">
                    <div class="flex items-center justify-center md:justify-start gap-3">
                        <div class="h-12 w-12 bg-white rounded-full flex items-center justify-center shadow-lg overflow-hidden border border-gray-200">
                            <img src="{{ asset('images/logo.jpeg') }}" alt="Gill Equestrian Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-2xl font-serif-heading font-bold text-text-light">
                            GILL <span class="text-accent italic font-light">Equestrian</span>
                        </span>
                    </div>
                    <p class="text-text-muted leading-relaxed max-w-sm mx-auto md:mx-0">
                        {{ __('messages.footer_desc') }}
                    </p>
                    <div class="flex justify-center md:justify-start gap-4 pt-2">
                        <a href="https://www.facebook.com/gill.equestrian" target="_blank" class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:bg-primary/80 transition-all border border-gray-700 hover:border-accent">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/gillequestrian?utm_source=qr&igsh=MWVzdndjejF6dzlldQ==" target="_blank" class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:bg-primary/80 transition-all border border-gray-700 hover:border-accent">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://wa.me/923280365310" target="_blank" class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:bg-primary/80 transition-all border border-gray-700 hover:border-accent">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://x.com/gilleq310" target="_blank" class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:bg-primary/80 transition-all border border-gray-700 hover:border-accent">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold text-text-light mb-6 uppercase tracking-wider relative inline-block pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-1/2 after:h-0.5 after:bg-accent">{{ __('messages.resources') }}</h4>
                    <ul class="space-y-3 font-medium text-text-muted">
                        <li><a href="{{ route('home') }}" class="hover:text-accent hover:pl-2 transition-all duration-300 block">{{ __('messages.home') }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-accent hover:pl-2 transition-all duration-300 block">{{ __('messages.about') }}</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-accent hover:pl-2 transition-all duration-300 block">{{ __('messages.all_collections') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-accent hover:pl-2 transition-all duration-300 block">{{ __('messages.get_in_touch') }}</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold text-text-light mb-6 uppercase tracking-wider relative inline-block pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-1/2 after:h-0.5 after:bg-accent">{{ __('messages.contact_us') }}</h4>
                    <ul class="space-y-4 text-text-muted">
                        <li class="flex items-start justify-center md:justify-start gap-3">
                            <i class="fas fa-map-marker-alt text-accent mt-1"></i>
                            <span class="leading-relaxed">{!! __('messages.address') !!}</span>
                        </li>
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <i class="fas fa-phone-alt text-accent"></i>
                            <a href="tel:+923280365310" class="hover:text-accent transition">+923280365310</a>
                        </li>
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <i class="fas fa-envelope text-accent"></i>
                            <a href="mailto:Info@gillequestrian.com" class="hover:text-accent transition break-all">Info@gillequestrian.com</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Copyright Bottom -->
        <div class="bg-primary py-6 border-t border-gray-800">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm text-gray-500 font-medium tracking-wide">
                    &copy; {{ date('Y') }} <span class="text-accent font-semibold">Gill Equestrian</span>. {{ __('messages.rights_reserved') }}
                </p>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Popup -->
    <div id="mobileMenu" class="md:hidden fixed inset-0 bg-white opacity-0 pointer-events-none transition-opacity duration-300 flex flex-col pt-24 px-8 border-l border-gray-200 shadow-2xl" style="z-index: 99999; background-color: #ffffff !important;">
        <button id="closeMobileMenuBtn" class="absolute top-6 right-6 text-gray-900 hover:text-accent focus:outline-none text-3xl">
            <i class="fas fa-times"></i>
        </button>

        <nav class="flex flex-col space-y-6 text-center text-xl font-serif-heading font-medium tracking-wide mt-8">
            <a href="{{ route('home') }}" class="text-gray-900 hover:text-accent transition duration-300 block py-2 border-b border-gray-200 {{ request()->routeIs('home') ? 'text-accent' : '' }}">{{ __('messages.home') }}</a>
            <a href="{{ route('about') }}" class="text-gray-900 hover:text-accent transition duration-300 block py-2 border-b border-gray-200 {{ request()->routeIs('about') ? 'text-accent' : '' }}">{{ __('messages.about') }}</a>
            <a href="{{ route('products') }}" class="text-gray-900 hover:text-accent transition duration-300 block py-2 border-b border-gray-200 {{ request()->routeIs('products') ? 'text-accent' : '' }}">{{ __('messages.products') }}</a>
            <a href="{{ route('contact') }}" class="text-gray-900 hover:text-accent transition duration-300 block py-2 border-b border-gray-200 {{ request()->routeIs('contact') ? 'text-accent' : '' }}">{{ __('messages.contact') }}</a>
        </nav>

        <div class="mt-auto mb-12 flex justify-center gap-6">
            <a href="https://www.facebook.com/gill.equestrian" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-accent border border-gray-300 shadow-lg hover:bg-accent hover:text-gray-900 transition-colors duration-300"><i class="fab fa-facebook-f text-xl"></i></a>
            <a href="https://www.instagram.com/gillequestrian?utm_source=qr&igsh=MWVzdndjejF6dzlldQ==" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-accent border border-gray-300 shadow-lg hover:bg-accent hover:text-gray-900 transition-colors duration-300"><i class="fab fa-instagram text-xl"></i></a>
            <a href="https://x.com/gilleq310" target="_blank" class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-accent border border-gray-300 shadow-lg hover:bg-accent hover:text-gray-900 transition-colors duration-300"><i class="fab fa-twitter text-xl"></i></a>
        </div>
    </div>

    <!-- Scripts for UI Interactivity -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Header Scroll Effect
            const header = document.getElementById('mainHeader');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    header.classList.add('py-2', 'bg-primary/95');
                    header.classList.remove('py-4', 'bg-primary/85');
                } else {
                    header.classList.add('py-4', 'bg-primary/85');
                    header.classList.remove('py-2', 'bg-primary/95');
                }
            });

            // Mobile Menu Toggle
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const closeMobileMenuBtn = document.getElementById('closeMobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const body = document.body;

            function openMenu() {
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100', 'pointer-events-auto');
                body.style.overflow = 'hidden'; // Prevent background scrolling
            }

            function closeMenu() {
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
                mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                body.style.overflow = '';
            }

            if (mobileMenuBtn && closeMobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', openMenu);
                closeMobileMenuBtn.addEventListener('click', closeMenu);
            }
        });
    </script>
</body>
</html>
