<!-- resources/views/components/navbar.blade.php -->
<nav class="bg-gray-900 sticky top-0 z-50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="shrink-0">
                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="CreativeStudio" class="size-8" />
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('home') }}" 
                           class="rounded-md px-3 py-2 text-sm font-medium transition duration-300 {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                            Home
                        </a>
                        <a href="{{ route('product') }}" 
                           class="rounded-md px-3 py-2 text-sm font-medium transition duration-300 {{ request()->routeIs('product') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                            Product
                        </a>
                        <a href="{{ route('about') }}" 
                           class="rounded-md px-3 py-2 text-sm font-medium transition duration-300 {{ request()->routeIs('about') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                            About Us
                        </a>
                        <a href="{{ route('portofolio') }}" 
                          class="rounded-md px-3 py-2 text-sm font-medium transition duration-300 {{ request()->routeIs('portofolio') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                            Portfolio
                        </a>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6 space-x-4">
                    @auth
                        <!-- User Dropdown untuk Desktop -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white">
                                <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center">
                                    <span class="text-white font-medium text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                                <span class="text-gray-300">{{ auth()->user()->name }}</span>
                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" 
                                 class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2 w-4 text-center"></i>Your Profile
                                </a>
                                <a href="{{ route('settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2 w-4 text-center"></i>Settings
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i>Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-300">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300 text-sm font-medium">
                                Register
                            </a>
                        </div>
                    @endauth
                    
                    <a href="{{ route('consultation') }}" 
                       class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300 text-sm font-medium">
                        Konsultasi Gratis
                    </a>
                </div>
            </div>
            <div class="-mr-2 flex md:hidden">
                <button type="button" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white" onclick="toggleMobileMenu()">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button> 
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden hidden" id="mobile-menu">
        <div class="space-y-1 px-2 pb-3 pt-2 sm:px-3">
            <a href="{{ route('home') }}" 
               class="block rounded-md px-3 py-2 text-base font-medium transition duration-300 {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                Home
            </a>
            <a href="{{ route('product') }}" 
               class="block rounded-md px-3 py-2 text-base font-medium transition duration-300 {{ request()->routeIs('product') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                Product
            </a> 
            <a href="{{ route('about') }}" 
               class="block rounded-md px-3 py-2 text-base font-medium transition duration-300 {{ request()->routeIs('about') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                About Us
            </a>
            <a href="{{ route('portofolio') }}" 
               class="block rounded-md px-3 py-2 text-base font-medium transition duration-300 {{ request()->routeIs('portofolio') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                Portfolio
            </a>
        </div>
        
        @auth
        <div class="border-t border-white/10 pb-3 pt-4">
            <div class="flex items-center px-5">
                <div class="shrink-0">
                    <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center">
                        <span class="text-white font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                </div>
                <div class="ml-3">
                    <div class="text-base font-medium text-white">{{ auth()->user()->name }}</div>
                    <div class="text-sm font-medium text-gray-400">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1 px-2">
                <a href="{{ route('profile') }}" class="flex items-center rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">
                    <i class="fas fa-user mr-3 w-4 text-center"></i>Your Profile
                </a>
                <a href="{{ route('settings') }}" class="flex items-center rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">
                    <i class="fas fa-cog mr-3 w-4 text-center"></i>Settings
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full text-left rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">
                        <i class="fas fa-sign-out-alt mr-3 w-4 text-center"></i>Sign out
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="border-t border-white/10 pb-3 pt-4">
            <div class="space-y-1 px-2">
                <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">
                    Login
                </a>
                <a href="{{ route('register') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">
                    Register
                </a>
            </div>
        </div>
        @endauth
        
        <div class="border-t border-white/10 px-2 py-3">
            <a href="{{ route('consultation') }}" 
               class="block rounded-md bg-indigo-600 px-3 py-2 text-base font-medium text-white hover:bg-indigo-700 transition duration-300 text-center">
                Konsultasi Gratis
            </a>
        </div>
    </div>
</nav>

<script>
// JavaScript untuk toggle mobile menu
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('hidden');
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuButton = document.querySelector('button[onclick="toggleMobileMenu()"]');
    
    if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
        mobileMenu.classList.add('hidden');
    }
});
</script>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>