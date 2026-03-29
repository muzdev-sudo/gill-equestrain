@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="container mx-auto px-4 py-16 flex justify-center items-center min-h-[70vh]">
    <div class="w-full max-w-md bg-secondary p-8 rounded-2xl shadow-2xl border border-gray-700">
        <h2 class="text-3xl font-bold text-accent text-center mb-8">Admin Access</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-6">
                <label for="email" class="block text-text-muted text-sm font-bold mb-2">Email Address</label>
                <input id="email" type="email" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('email') border-red-500 @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label for="password" class="block text-text-muted text-sm font-bold mb-2">Password</label>
                <input id="password" type="password" class="w-full bg-primary text-text-light border border-gray-600 rounded-lg py-3 px-4 focus:outline-none focus:border-accent focus:ring-1 focus:ring-accent transition duration-200 @error('password') border-red-500 @enderror" name="password" required autocomplete="current-password">
                @error('password')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-6 flex items-center">
                <input class="w-4 h-4 text-accent bg-primary border-gray-600 rounded focus:ring-accent focus:ring-2" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="ml-2 text-sm text-text-muted" for="remember">
                    Remember Me
                </label>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-white font-bold py-3 px-4 rounded-lg shadow-lg transition duration-300">
                    Secure Login
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
