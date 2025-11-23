{{-- resources/views/admin/partials/_topbar.blade.php --}}

<header class="bg-white border-b p-4 flex items-center justify-between">
    <div class="flex items-center space-x-3">
        <button id="sidebarToggle" class="md:hidden p-2 rounded hover:bg-gray-100">☰</button>
        <h2 class="text-xl font-semibold">@yield('page-title', 'Dashboard')</h2>
    </div>

    <div class="flex items-center space-x-4">
        <div class="text-sm">
            {{ auth()->user()?->name ?? 'Guest' }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-red-600">Logout</button>
        </form>
    </div>
</header>
