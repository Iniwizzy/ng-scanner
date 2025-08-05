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

            <div class="flex-grow p-4 space-y-2 text-white">
                <div class="space-y-2">

                    <a href="{{ route('dashboard') }}" class="w-full flex items-center p-3 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('products.index') }}" class="w-full flex items-center p-3 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('products.*') ? 'bg-slate-700' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span class="font-medium">NG Scanner</span>
                    </a>

                    <a href="{{ route('audit.index') }}" class="w-full flex items-center p-3 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('audit.*') ? 'bg-slate-700' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path fill="currentColor" fill-opacity="0" stroke-dasharray="20" stroke-dashoffset="20" d="M12 15h2v-6h2.5l-4.5 -4.5M12 15h-2v-6h-2.5l4.5 -4.5"><animate attributeName="d" begin="0.5s" dur="1.5s" 
                                repeatCount="indefinite" values="M12 15h2v-6h2.5l-4.5 -4.5M12 15h-2v-6h-2.5l4.5 -4.5;M12 15h2v-3h2.5l-4.5 -4.5M12 15h-2v-3h-2.5l4.5 -4.5;M12 15h2v-6h2.5l-4.5 -4.5M12 15h-2v-6h-2.5l4.5 -4.5"/>
                                <animate fill="freeze" attributeName="fill-opacity" begin="0.7s" dur="0.5s" values="0;1"/><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.4s" values="20;0"/></path><path stroke-dasharray="14" stroke-dashoffset="14" d="M6 19h12">
                                    <animate fill="freeze" attributeName="stroke-dashoffset" begin="0.5s" dur="0.2s" values="14;0"/>
                            </path></g></svg>
                        <span class="font-medium">Upload Log</span>
                    </a>

                    <div x-data="{ open: {{ request()->routeIs('master.*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="w-full flex justify-between items-center p-3 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('master.*') ? 'bg-slate-700' : '' }}">
                            <span class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="font-medium">Master</span>
                            </span>
                            <svg class="w-5 h-5 transform transition-transform duration-200" :class="{ 'rotate-180': open }" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition class="mt-2 space-y-2">
                            <a href="{{ route('admin.lines.index') }}" class="w-full flex items-center p-3 pl-12 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('master.line') ? 'bg-slate-700' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span class="font-medium">Line</span>
                            </a>
                            <a href="{{ route('admin.tipe.index') }}" class="w-full flex items-center p-3 pl-12 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('master.tipe') ? 'bg-slate-700' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 8v-3c0-1.1.9-2 2-2z" />
                                </svg>
                                <span class="font-medium">Tipe</span>
                            </a>
                            <a href="#" class="w-full flex items-center p-3 pl-12 rounded-lg transition duration-200 hover:bg-sky-600 {{ request()->routeIs('master.cost_ng') ? 'bg-slate-700' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span class="font-medium">Cost NG</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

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

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
