<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'MicroCRM') }} - Customer Relationship Management</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100">
        <div class="min-h-screen flex flex-col">
            <header class="border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16">
                        <div class="flex items-center gap-2">
                            <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xl font-bold text-gray-900 dark:text-white">MicroCRM</span>
                        </div>
                        <nav class="flex items-center gap-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/admin') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 text-white text-sm font-medium rounded-lg hover:bg-amber-700 transition-colors">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('filament.admin.auth.login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition-colors">Log in</a>
                                    @if (Route::has('filament.admin.auth.register'))
                                        <a href="{{ route('filament.admin.auth.register') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 text-white text-sm font-medium rounded-lg hover:bg-amber-700 transition-colors">
                                            Get Started
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </nav>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <section class="py-20 lg:py-28">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white leading-tight">
                            Manage Your Customer<br>
                            <span class="text-amber-600">Relationships with Ease</span>
                        </h1>
                        <p class="mt-6 max-w-2xl mx-auto text-lg sm:text-xl text-gray-500 dark:text-gray-400 leading-relaxed">
                            Track deals, manage customers, and collaborate with your team — all in one simple, powerful CRM platform.
                        </p>
                        <div class="mt-10 flex items-center justify-center gap-4">
                            @if (Route::has('filament.admin.auth.register'))
                                <a href="{{ route('filament.admin.auth.register') }}" class="inline-flex items-center px-6 py-3 bg-amber-600 text-white text-base font-medium rounded-lg hover:bg-amber-700 transition-colors shadow-sm">
                                    Start Free Trial
                                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </a>
                            @endif
                            <a href="{{ route('filament.admin.auth.login') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 text-base font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                Sign In
                            </a>
                        </div>
                    </div>
                </section>

                <section class="py-20 bg-white dark:bg-gray-900">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white">Everything you need to grow</h2>
                        <p class="mt-4 text-center text-gray-500 dark:text-gray-400 max-w-xl mx-auto">Powerful features to help you manage your sales pipeline and customer relationships.</p>
                        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="p-8 border border-gray-200 dark:border-gray-700 rounded-xl hover:shadow-lg dark:hover:shadow-2xl dark:hover:shadow-black/30 transition-shadow bg-white dark:bg-gray-800">
                                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Contact Management</h3>
                                <p class="mt-3 text-gray-500 dark:text-gray-400 leading-relaxed">Store and organize all your customer information in one place. Search, filter, and manage with ease.</p>
                            </div>
                            <div class="p-8 border border-gray-200 dark:border-gray-700 rounded-xl hover:shadow-lg dark:hover:shadow-2xl dark:hover:shadow-black/30 transition-shadow bg-white dark:bg-gray-800">
                                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Pipeline Kanban</h3>
                                <p class="mt-3 text-gray-500 dark:text-gray-400 leading-relaxed">Visualize your sales pipeline with a drag-and-drop Kanban board. Move deals through stages effortlessly.</p>
                            </div>
                            <div class="p-8 border border-gray-200 dark:border-gray-700 rounded-xl hover:shadow-lg dark:hover:shadow-2xl dark:hover:shadow-black/30 transition-shadow bg-white dark:bg-gray-800">
                                <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white">Team Collaboration</h3>
                                <p class="mt-3 text-gray-500 dark:text-gray-400 leading-relaxed">Work together with role-based access. Assign deals, add notes, and track activities across your team.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Ready to streamline your sales?</h2>
                        <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-xl mx-auto">Join and start managing your customer relationships like a pro.</p>
                        <div class="mt-8">
                            @if (Route::has('filament.admin.auth.register'))
                                <a href="{{ route('filament.admin.auth.register') }}" class="inline-flex items-center px-6 py-3 bg-amber-600 text-white text-base font-medium rounded-lg hover:bg-amber-700 transition-colors shadow-sm">
                                    Get Started Now
                                </a>
                            @endif
                        </div>
                    </div>
                </section>
            </main>

            <footer class="border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <p class="text-center text-sm text-gray-400 dark:text-gray-500">
                        &copy; {{ date('Y') }} {{ config('app.name', 'MicroCRM') }}. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </body>
</html>
