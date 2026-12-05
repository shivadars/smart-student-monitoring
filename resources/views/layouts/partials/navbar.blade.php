<header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-6">
        <div class="flex items-center space-x-6">
            <a href="{{ $homeRoute }}" class="flex items-center space-x-3">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-600 text-white font-bold text-lg shadow-sm">
                    PM
                </span>
                <div>
                    <h1 class="text-base font-bold text-slate-900 leading-tight">Project Management System</h1>
                    <p class="text-xs text-slate-500">{{ $portalLabel }}</p>
                </div>
            </a>

            <!-- Role Navigation Links -->
            <nav class="hidden md:flex items-center space-x-1">
                @yield('nav-links')
            </nav>
        </div>

        <div class="flex items-center space-x-4">
            <!-- User Profile & Role Badge -->
            <div class="text-right hidden sm:block">
                <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full uppercase tracking-wider {{ $badgeClasses }}">
                    {{ Auth::user()->role }}
                </span>
            </div>

            <!-- Logout Form -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-1.5 text-sm font-medium text-slate-600 hover:text-rose-600 hover:bg-rose-50 border border-slate-300 rounded-lg transition-colors duration-150">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
