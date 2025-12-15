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
    {{-- UBAH: Background halaman utama menjadi Biru Tua (bg-slate-900) --}}
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-900">
            
            {{-- UBAH: Navbar menjadi Biru Tua Sedang (bg-slate-800) dan border (border-slate-900) --}}
            <nav x-data="{ open: false }" class="bg-slate-800 border-b border-slate-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <a href="{{ route('dashboard') }}">
                                    <x-application-logo class="block h-9 w-auto fill-current text-white" /> 
                                </a>
                            </div>

                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                {{-- Link Navigasi (Hover diubah ke pink-300) --}}
                                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-pink-300">
                                    {{ __('Dashboard') }}
                                </x-nav-link>

                                @auth
                                    @if(Auth::user()->role === 'admin')
                                        <x-nav-link :href="route('admin.menus.index')" :active="request()->routeIs('admin.menus.*')" class="text-white hover:text-pink-300">
                                            {{ __('Manajemen Menu') }}
                                        </x-nav-link>
                                        <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')" class="text-white hover:text-pink-300">
                                            {{ __('Manajemen Pesanan') }}
                                        </x-nav-link>
                                    @else
                                        <x-nav-link :href="route('user.menus.index')" :active="request()->routeIs('user.menus.index')" class="text-white hover:text-pink-300">
                                            {{ __('Lihat Menu') }}
                                        </x-nav-link>
                                        <x-nav-link :href="route('user.orders.history')" :active="request()->routeIs('user.orders.history')" class="text-white hover:text-pink-300">
                                            {{ __('Riwayat Pesanan') }}
                                        </x-nav-link>
                                    @endif
                                @endauth
                            </div>
                        </div>

                        {{-- Dropdown Admin (Diubah ke bg-slate-800 dan hover pink-300) --}}
                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-slate-800 hover:text-pink-300 focus:outline-none transition ease-in-out duration-150">
                                        <div>{{ Auth::user()->name }}</div>

                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>

                        {{-- Mobile Navigation (Diubah ke pink-300 dan hover/focus slate-700) --}}
                        <div class="-me-2 flex items-center sm:hidden">
                            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-pink-300 hover:text-white hover:bg-slate-700 focus:outline-none focus:bg-slate-700 focus:text-white transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-700"> {{-- Diubah ke bg-slate-700 --}}
                    <div class="pt-2 pb-3 space-y-1">
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-responsive-nav-link>

                        @auth
                            @if(Auth::user()->role === 'admin')
                                <x-responsive-nav-link :href="route('admin.menus.index')" :active="request()->routeIs('admin.menus.*')">
                                    {{ __('Manajemen Menu') }}
                                </x-responsive-nav-link>
                                <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                                    {{ __('Manajemen Pesanan') }}
                                </x-responsive-nav-link>
                            @else
                                <x-responsive-nav-link :href="route('user.menus.index')" :active="request()->routeIs('user.menus.index')">
                                    {{ __('Lihat Menu') }}
                                </x-responsive-nav-link>
                                <x-responsive-nav-link :href="route('user.orders.history')" :active="request()->routeIs('user.orders.history')">
                                    {{ __('Riwayat Pesanan') }}
                                </x-responsive-nav-link>
                            @endif
                        @endauth
                    </div>

                    <div class="pt-4 pb-1 border-t border-pink-700"> {{-- Border diubah ke pink-700 --}}
                        <div class="px-4">
                            <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-pink-200">{{ Auth::user()->email }}</div> {{-- Teks diubah ke pink-200 --}}
                        </div>

                        <div class="mt-3 space-y-1">
                            <x-responsive-nav-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-responsive-nav-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-responsive-nav-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-responsive-nav-link>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            @if (isset($header))
                {{-- UBAH: Header halaman menjadi Biru Tua Sedang (bg-slate-700) --}}
                <header class="bg-slate-700 shadow"> 
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-white"> 
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
    </body>
</html>