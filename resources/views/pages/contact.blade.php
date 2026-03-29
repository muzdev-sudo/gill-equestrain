@extends('layouts.app')

@section('title', 'Get in Touch')

@section('content')

<!-- Page Header Landscape -->
<section class="relative h-[40vh] min-h-[300px] flex items-center justify-center overflow-hidden border-b border-gray-800">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-primary/80 backdrop-blur-sm z-10"></div>
        <img src="{{ asset('images/contact-hero.jpg') }}" alt="Contact Header" class="w-full h-full object-cover">
    </div>

    <div class="relative z-20 text-center container mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-serif-heading font-bold text-text-light mb-4 drop-shadow-lg">Let's Connect</h1>
        <div class="w-24 h-1 bg-accent mx-auto mb-6"></div>
        <p class="text-xl text-text-light max-w-2xl mx-auto font-light tracking-wide">Have a question about our gear, custom orders, or wholesale? We're here.</p>
    </div>
</section>

<section class="py-24 bg-primary relative">
    <div class="container mx-auto px-4 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row gap-16">

            <!-- Contact Info Sidebar -->
            <div class="w-full lg:w-1/3">
                <div class="bg-secondary p-10 rounded-2xl shadow-2xl border border-gray-700/50 relative overflow-hidden">
                    <!-- Accent background glow -->
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>

                    <h3 class="text-2xl font-serif-heading font-bold text-text-light mb-8">Contact Information</h3>

                    <div class="space-y-8">
                        <div class="flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-accent shrink-0 border border-gray-700 group-hover:border-accent group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-map-marker-alt text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-text-light font-bold mb-1">Our Location</h4>
                                <p class="text-text-muted text-sm leading-relaxed">Small industry estate<br>Sialkot 51310, Pakistan</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-accent shrink-0 border border-gray-700 group-hover:border-accent group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-phone-alt text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-text-light font-bold mb-1">Phone Number</h4>
                                <a href="tel:+923280365310" class="text-text-muted text-sm hover:text-accent transition duration-300">+923280365310</a><br>
                                <a href="https://wa.me/923280365310" target="_blank" class="text-accent text-sm font-bold flex items-center gap-1 mt-1 hover:underline">
                                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-accent shrink-0 border border-gray-700 group-hover:border-accent group-hover:bg-accent group-hover:text-primary transition-all duration-300">
                                <i class="fas fa-envelope text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-text-light font-bold mb-1">Email Address</h4>
                                <a href="mailto:Info@gillequestrian.com" class="text-text-muted text-sm hover:text-accent transition duration-300 break-all">Info@gillequestrian.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-700/50">
                        <h4 class="text-text-light font-bold mb-4">Follow Us</h4>
                        <div class="flex gap-4 border border-gray-700 hover:border-accent">
                            <a href="https://www.facebook.com/gill.equestrian" target="_blank" class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:border transition-all">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com/gillequestrian?utm_source=qr&igsh=MWVzdndjejF6dzlldQ==" target="_blank" class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-text-muted hover:text-accent hover:border transition-all">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Area -->
            <div class="w-full lg:w-2/3">
                <div class="bg-secondary/50 p-8 lg:p-12 rounded-2xl border border-gray-800 backdrop-blur-sm">
                    <h3 class="text-3xl font-serif-heading font-bold text-text-light mb-2">Send Us a Message</h3>
                    <p class="text-text-muted mb-8">We would love to hear from you. Fill out the form below and we'll reply as soon as possible.</p>

                    @if(session('success'))
                        <div class="bg-green-600/20 border border-green-500 text-green-400 px-6 py-4 rounded-lg mb-8 flex items-center gap-3">
                            <i class="fas fa-check-circle text-xl"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.your_name') }}</label>
                                <input type="text" id="name" name="name" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300" required>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.email_address') }}</label>
                                <input type="email" id="email" name="email" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300" required>
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.subject_optional') }}</label>
                            <input type="text" id="subject" name="subject" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300">
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-bold text-text-muted mb-2 uppercase tracking-wide">{{ __('messages.your_message') }}</label>
                            <textarea id="message" name="message" rows="6" class="w-full bg-primary text-text-light border border-gray-700 focus:border-accent focus:ring-1 focus:ring-accent rounded-lg py-3 px-4 transition duration-300 resize-none" required></textarea>
                        </div>

                        <button type="submit" class="bg-accent hover:bg-accent-hover text-primary font-bold uppercase tracking-widest text-sm py-4 px-8 rounded-lg shadow-lg shadow-accent/20 transition duration-300 flex items-center gap-2 group">
                            {{ __('messages.btn_send_message') }} <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
