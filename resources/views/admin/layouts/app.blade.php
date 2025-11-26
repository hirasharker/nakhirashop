{{-- resources/views/admin/layouts/app.blade.php --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', config('app.name').' — Admin')</title>

  <!-- Tailwind CDN (kept from original file). Replace with Vite build later if desired. -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root { --sidebar-width: 260px; }
    ::-webkit-scrollbar { height: 10px; width: 10px; }
    ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 10px; }
  </style>

  @stack('head')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

  <div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    @include('admin.partials._sidebar')

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col min-h-screen">
      @include('admin.partials._mobile_topbar')

      <main class="flex-1 p-6">
        @yield('content')
      </main>

      <footer class="text-center text-sm text-slate-500 p-4">
        &copy; {{ date('Y') }} {{ config('app.name') }}
      </footer>
    </div>
  </div>

  {{-- Offcanvas quick panel (kept from original file) --}}
  @include('admin.partials._offcanvas')

  {{-- Modal (Add product / quick product form) --}}
  {{-- @include('admin.partials._modal') --}}


  {{-- Toast container --}}
  <div id="toast-container" class="fixed bottom-6 right-6 space-y-2 z-50"></div>

  {{-- Scripts partial includes the full original JS from your HTML --}}
  @include('admin.partials._scripts')

  @stack('scripts')
</body>
</html>
