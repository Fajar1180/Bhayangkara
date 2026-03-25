<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - SIAKAD</title>

        <!-- Fonts: Inter & Poppins -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- Tailwind CSS -->
        @vite(['resources/css/app.css'])

        <!-- Theme CSS (Global Styling) -->
        <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">

        <!-- Alpine.js for interactivity -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- App JS -->
        @vite(['resources/js/app.js'])

        <!-- Additional Styles (Can be overridden per page) -->
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50" style="color: var(--color-text-primary);" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex flex-col bg-gray-50">
            <!-- Top Navigation Bar -->
            @include('partials.navbar')

            <div class="flex flex-1">
                <!-- Sidebar Navigation - Desktop -->
                <div class="hidden md:block">
                    @include('partials.sidebar')
                </div>

                <!-- Sidebar Navigation - Mobile (Drawer) -->
                <div x-show="sidebarOpen" @click.away="sidebarOpen = false" class="md:hidden fixed inset-0 z-40 bg-black/50 transition-opacity">
                    <div @click.stop class="fixed left-0 top-0 bottom-0 w-64 overflow-y-auto">
                        @include('partials.sidebar')
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="flex-1 flex flex-col bg-gray-50">
                    <!-- Page Header (Optional) -->
                    @isset($header)
                        <header class="bg-white border-b border-gray-200 page-header shadow-sm sticky top-0 z-30">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                                <div style="color: #0B1F3B;">
                                    {{ $header }}
                                </div>
                            </div>
                        </header>
                    @endisset

                    <!-- Flash Messages & Alerts -->
                    <div class="px-4 sm:px-6 lg:px-8 pt-4">
                        @include('partials.alerts')
                    </div>

                    <!-- Page Content -->
                    <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 bg-gray-50">
                        @stack('before-content')

                        {{ $slot }}

                        @stack('after-content')
                    </main>

                    <!-- Footer -->
                    <footer class="bg-white border-t border-gray-200 mt-auto">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                            <div class="flex items-center justify-center gap-4 text-sm">
                                <span style="color: var(--color-primary); font-weight: 600;">
                                    © {{ date('Y') }} SIAKAD &mdash; Sistem Karang Taruna Saka Bhayangkara
                                </span>
                                <span style="color: var(--color-text-tertiary);">•</span>
                                <span style="color: var(--color-accent); font-weight: 700;">v1.0.0</span>
                            </div>
                            <p class="text-center text-xs text-gray-500 mt-2">Dirancang untuk manajemen data Karang Taruna yang lebih efisien</p>
                        </div>
                    </footer>
                </div>
            </div>
        </div>

        @stack('scripts')
