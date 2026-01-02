<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex-shrink-0 flex items-center group">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="bg-app-primary text-white p-2 rounded-lg group-hover:rotate-12 transition transform duration-300 shadow-lg shadow-red-500/30">
                        <i class="fas fa-face-smile-beam text-2xl"></i>
                    </div>
                    <span class="text-gray-800 text-2xl font-black tracking-tight group-hover:text-app-primary transition duration-300">
                        {{ config('name') }}
                    </span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-6">
                @auth
                    <div class="flex items-center space-x-4 ml-4">
                        <span class="text-sm text-gray-500">{{ __('Hello') }}, <span class="font-bold text-gray-800">{{ Auth::user()->first_name }}</span></span>

                        <a href="{{ route('dashboard') }}" class="bg-gray-800 text-white hover:bg-gray-800 px-5 py-2.5 rounded-full text-sm font-bold transition duration-300 shadow-lg transform hover:-translate-y-0.5">
                            {{ __('Go to Panel') }} <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @else
                    <div class="flex items-center space-x-3 ml-4 border-l border-gray-200 pl-6">
                        <a href="{{ route('login') }}" class="text-gray-900 hover:text-app-secondary font-semibold text-sm px-4 py-2 transition duration-150">
                            {{ __('Log in') }}
                        </a>
                        <a href="{{ route('register') }}" class="bg-app-primary text-white hover:bg-app-secondary px-5 py-2.5 rounded-full text-sm font-bold transition duration-300 shadow-lg shadow-red-500/30 transform hover:-translate-y-0.5 hover:shadow-red-500/50">
                            {{ __('Register') }}
                        </a>
                    </div>
                @endauth
            </div>

            <div class="-mr-2 flex md:hidden">
                <button @click="open = !open" type="button" class="text-gray-500 hover:text-app-primary focus:outline-none p-2 rounded-md transition duration-150">
                    <span class="sr-only">{{ _('Menu') }}</span>
                    <i x-show="!open" class="fas fa-bars h-6 w-6 transform transition-transform duration-200"></i>
                    <i x-show="open" x-cloak class="fas fa-times h-6 w-6 transform transition-transform duration-200"></i>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-t border-gray-100 absolute w-full shadow-xl"
         x-cloak
         @click.away="open = false">

        <div class="px-4 pt-4 pb-6 space-y-3">
            @auth
                <div class="border-t border-gray-100 my-2 pt-2">
                    <div class="px-4 py-2 mb-2">
                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">{{ __('User') }}</p>
                        <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-base font-medium bg-gray-800 text-white shadow-md text-center">
                        {{ __('Go to Panel') }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-gray-100 mt-2">
                    <a href="{{ route('login') }}" class="flex justify-center items-center px-4 py-3 rounded-lg border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">
                        {{ __('Log in') }}
                    </a>
                    <a href="{{ route('register') }}" class="flex justify-center items-center px-4 py-3 rounded-lg bg-app-primary text-white font-bold hover:bg-app-secondary transition shadow-md">
                        {{ __('Register') }}
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
