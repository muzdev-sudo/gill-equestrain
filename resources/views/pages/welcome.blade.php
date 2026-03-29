<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Gill Equestrian</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .font-serif-heading { font-family: 'Playfair Display', serif; }

        .crossfade-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 2s ease-in-out;
            z-index: 1;
        }
        .crossfade-img.active {
            opacity: 1;
        }
    </style>
</head>
<body class="bg-primary text-white h-screen w-screen overflow-hidden relative">

    <!-- Background Images Slider -->
    <div id="slider" class="absolute inset-0 z-0">
        <!-- Placeholder Image 1 -->
        <img src="{{ asset('images/welcome-1.jpg') }}" class="crossfade-img active" alt="Gill Equestrian 1">
        <!-- Placeholder Image 2 (Rider) -->
        <img src="{{ asset('images/welcome-2.jpg') }}" class="crossfade-img" alt="Gill Equestrian 2">
        <!-- Placeholder Image 3 (Gear/Details) -->
        <img src="{{ asset('images/welcome-3.jpg') }}" class="crossfade-img" alt="Gill Equestrian 3">
        <!-- Dark overlay to ensure text is always readable -->
        <div class="absolute inset-0 bg-black/40 z-10"></div>
    </div>

    <!-- Center Content -->
    <div class="relative z-20 h-full flex flex-col items-center justify-center p-4">

        <!-- Animated Logo or Title -->
        <h1 class="text-6xl md:text-8xl font-serif-heading font-bold mb-6 text-center drop-shadow-2xl tracking-wide text-white">
            Gill Equestrian
        </h1>
        <p class="text-xl md:text-3xl font-light mb-12 text-center text-gray-200 tracking-[0.2em] uppercase">
            A Legacy of Excellence
        </p>

        <!-- The Visit Button -->
        <a href="{{ route('home') }}" class="group relative inline-flex items-center justify-center px-12 py-5 text-lg font-bold text-white uppercase tracking-[0.2em] overflow-hidden rounded-full bg-accent hover:bg-white transition-all duration-500 shadow-[0_0_20px_rgba(195,139,88,0.5)] hover:shadow-[0_0_30px_rgba(255,255,255,0.7)] mt-4">
            <span class="relative z-10 transition-colors duration-300 group-hover:!text-primary">Visit Site</span>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const images = document.querySelectorAll('.crossfade-img');
            let currentIndex = 0;

            if (images.length > 1) {
                setInterval(() => {
                    images[currentIndex].classList.remove('active');
                    currentIndex = (currentIndex + 1) % images.length;
                    images[currentIndex].classList.add('active');
                }, 4000); // Change image every 4 seconds for a nice smooth pace
            }
        });
    </script>
</body>
</html>
