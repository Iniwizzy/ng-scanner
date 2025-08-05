<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div x-data="{ open: false }" class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <aside class="bg-white dark:bg-gray-800 border-r border-gray-100 dark:border-gray-700 w-64 h-screen fixed top-0 left-0 hidden lg:flex flex-col">
            <div class="shrink-0 flex items-center justify-center h-16 border-b border-gray-100 dark:border-gray-700">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/akebono-logo.png') }}" alt="PT Akebono Brake Indonesia" class="block h-9 w-auto" />
                </a>
            </div>

            <nav class="flex-grow p-4 space-y-2">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>
                <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                    {{ __('Produk Akebono') }}
                </x-nav-link>
            </nav>

            <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </aside>

        <div class="lg:ml-64 flex-1 flex flex-col">
            <header class="bg-white dark:bg-gray-800 shadow lg:hidden">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <a href="{{ route('dashboard') }}">
                       <img src="{{ asset('images/akebono-logo.png') }}" alt="PT Akebono Brake Indonesia" class="block h-9 w-auto" />
                    </a>
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </header>
            
            <div x-show="open" x-cloak class="lg:hidden">
                 <div class="fixed inset-0 bg-black bg-opacity-25 z-10" @click="open = false"></div>
                 <div class="fixed top-0 left-0 h-full w-64 bg-white dark:bg-gray-800 z-20 p-4">
                      <a href="{{ route('dashboard') }}" class="flex justify-center mb-4">
                           <img src="{{ asset('images/akebono-logo.png') }}" alt="PT Akebono Brake Indonesia" class="block h-9 w-auto" />
                      </a>
                      <nav class="space-y-2">
                          <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                              {{ __('Dashboard') }}
                          </x-responsive-nav-link>
                          <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                              {{ __('Produk Akebono') }}
                          </x-responsive-nav-link>
                      </nav>
                      <div class="absolute bottom-0 left-0 w-full p-4 border-t border-gray-100 dark:border-gray-700">
                          </div>
                 </div>
            </div>

            <main>
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>