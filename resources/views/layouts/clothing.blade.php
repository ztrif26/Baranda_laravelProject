<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clothing Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important;}</style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-indigo-50 text-gray-900 antialiased dark:from-gray-900 dark:via-purple-900/20 dark:to-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation Bar -->
        <nav class="border-b border-purple-200/50 bg-white/80 backdrop-blur-lg shadow-lg dark:border-purple-800/50 dark:bg-gray-900/80">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-purple-600 to-pink-600 shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Clothing Management</h1>
                            <p class="text-xs text-purple-600/70 dark:text-purple-400/70">Fashion System</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden md:flex items-center gap-6">
                            <a href="{{ route('items.index') }}"
                               class="text-sm font-semibold transition-all duration-200
                               {{ request()->routeIs('items.index') || request()->routeIs('items.store') || request()->routeIs('items.update') || request()->routeIs('items.destroy') || request()->routeIs('items.export') ? 'text-purple-600 dark:text-purple-400 border-b-2 border-purple-600 dark:border-purple-400 pb-1' : 'text-gray-600 hover:text-purple-600 dark:text-gray-400 dark:hover:text-purple-400' }}">
                                Items
                            </a>
                            <a href="{{ route('categories.index') }}"
                               class="text-sm font-semibold transition-all duration-200
                               {{ request()->routeIs('categories.*') ? 'text-purple-600 dark:text-purple-400 border-b-2 border-purple-600 dark:border-purple-400 pb-1' : 'text-gray-600 hover:text-purple-600 dark:text-gray-400 dark:hover:text-purple-400' }}">
                                Categories
                            </a>
                            <a href="{{ route('items.trash') }}"
                               class="text-sm font-semibold transition-all duration-200
                               {{ request()->routeIs('items.trash') || request()->routeIs('items.restore') || request()->routeIs('items.force-delete') ? 'text-purple-600 dark:text-purple-400 border-b-2 border-purple-600 dark:border-purple-400 pb-1' : 'text-gray-600 hover:text-purple-600 dark:text-gray-400 dark:hover:text-purple-400' }}">
                                Trash
                            </a>
                        </div>

                        <div class="flex items-center gap-3 border-l border-purple-200/50 pl-4 dark:border-purple-700/50">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ auth()->user()?->name ?? 'Admin' }}</p>
                                <p class="text-xs text-purple-600/70 dark:text-purple-400/70">{{ auth()->user()?->email ?? 'admin@clothing.com' }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="rounded-lg bg-gradient-to-r from-purple-600 to-pink-600 px-4 py-2 text-sm font-semibold text-white transition-all duration-200 hover:from-purple-700 hover:to-pink-700 hover:shadow-lg transform hover:scale-105">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Navigation -->
        <nav class="border-b border-purple-200/50 bg-white/80 backdrop-blur-lg dark:border-purple-800/50 dark:bg-gray-900/80 md:hidden">
            <div class="flex space-x-1 px-2 py-2">
                <a href="{{ route('items.index') }}"
                   class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-semibold transition-all duration-200
                   {{ request()->routeIs('items.index') || request()->routeIs('items.store') || request()->routeIs('items.update') || request()->routeIs('items.destroy') || request()->routeIs('items.export') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' : 'text-gray-600 hover:bg-purple-100 dark:text-gray-400 dark:hover:bg-purple-900/30' }}">
                    Items
                </a>
                <a href="{{ route('categories.index') }}"
                   class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-semibold transition-all duration-200
                   {{ request()->routeIs('categories.*') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' : 'text-gray-600 hover:bg-purple-100 dark:text-gray-400 dark:hover:bg-purple-900/30' }}">
                    Categories
                </a>
                <a href="{{ route('items.trash') }}"
                   class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-semibold transition-all duration-200
                   {{ request()->routeIs('items.trash') || request()->routeIs('items.restore') || request()->routeIs('items.force-delete') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' : 'text-gray-600 hover:bg-purple-100 dark:text-gray-400 dark:hover:bg-purple-900/30' }}">
                    Trash
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 rounded-xl border-2 border-emerald-300 bg-gradient-to-r from-emerald-50 to-green-50 p-4 shadow-lg dark:border-emerald-700/50 dark:from-emerald-900/30 dark:to-green-900/30">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500">
                                    <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-xl border-2 border-rose-300 bg-gradient-to-r from-rose-50 to-red-50 p-4 shadow-lg dark:border-rose-700/50 dark:from-rose-900/30 dark:to-red-900/30">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-500">
                                    <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-semibold text-rose-800 dark:text-rose-200">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border-2 border-rose-300 bg-gradient-to-r from-rose-50 to-red-50 p-4 shadow-lg dark:border-rose-700/50 dark:from-rose-900/30 dark:to-red-900/30">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-500">
                                    <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-semibold text-rose-800 dark:text-rose-200">Please fix the following errors:</h3>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm font-medium text-rose-700 dark:text-rose-300">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>


