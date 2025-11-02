<!-- resources/views/auth/register.blade.php -->
@extends('layouts.app')

@section('title', 'Register - Creative Studio')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-indigo-50 py-4 sm:py-8 px-3 sm:px-4 lg:px-8">
    <div class="w-full max-w-xs sm:max-w-sm md:max-w-md space-y-6 sm:space-y-8">
        <div>
            <div class="flex justify-center">
                <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="CreativeStudio" class="h-10 w-10 sm:h-12 sm:w-12" />
            </div>
            <h2 class="mt-4 sm:mt-6 text-center text-2xl sm:text-3xl font-bold text-gray-900">
                Create your account
            </h2>
            <p class="mt-2 text-center text-xs sm:text-sm text-gray-600 px-2">
                Or
                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition duration-300">
                    sign in to existing account
                </a>
            </p>
        </div>
        
        <form class="mt-4 sm:mt-6 space-y-4 sm:space-y-6" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-3 sm:space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                    <div class="mt-1">
                        <input id="name" name="name" type="text" autocomplete="name" required 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base @error('name') border-red-500 @enderror"
                               placeholder="Enter your full name" value="{{ old('name') }}">
                        @error('name')
                            <p class="mt-1 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base @error('email') border-red-500 @enderror"
                               placeholder="Enter your email" value="{{ old('email') }}">
                        @error('email')
                            <p class="mt-1 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <div class="mt-1">
                        <input id="phone" name="phone" type="tel" autocomplete="tel" 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base @error('phone') border-red-500 @enderror"
                               placeholder="Enter your phone number" value="{{ old('phone') }}">
                        @error('phone')
                            <p class="mt-1 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700">Company (Optional)</label>
                    <div class="mt-1">
                        <input id="company" name="company" type="text" 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base"
                               placeholder="Enter your company name" value="{{ old('company') }}">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="new-password" required 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base @error('password') border-red-500 @enderror"
                               placeholder="Create a password">
                        @error('password')
                            <p class="mt-1 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required 
                               class="appearance-none relative block w-full px-3 py-2 sm:py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 text-sm sm:text-base"
                               placeholder="Confirm your password">
                    </div>
                </div>
            </div>

            <div class="flex items-start">
                <input id="terms" name="terms" type="checkbox" required
                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mt-1">
                <label for="terms" class="ml-2 block text-xs sm:text-sm text-gray-900">
                    I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-500 transition duration-300">Terms and Conditions</a>
                </label>
            </div>

            <div>
                <button type="submit" 
                        class="group relative w-full flex justify-center py-2 sm:py-3 px-4 border border-transparent text-sm sm:text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 shadow-sm">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-user-plus text-indigo-500 group-hover:text-indigo-400 text-sm sm:text-base"></i>
                    </span>
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Improve touch targets on mobile */
@media (max-width: 640px) {
    input, button {
        font-size: 16px; /* Prevent zoom on iOS */
    }
    
    .min-h-screen {
        min-height: calc(100vh - 4rem); /* Account for navbar height */
    }
}
</style>
@endsection