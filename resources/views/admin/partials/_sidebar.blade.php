{{-- resources/views/admin/partials/_sidebar.blade.php --}}
<aside id="sidebar" class="bg-white border-r hidden md:block w-[var(--sidebar-width)]">
  <div class="p-5 border-b">
    <h1 class="text-xl font-bold text-slate-800">ShopAdmin</h1>
    <p class="text-sm text-slate-500 mt-1">E-commerce dashboard</p>
  </div>

  <nav class="p-4">
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="{{ route('dashboard') }}">Dashboard</a>
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="#">Products</a>
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="#">Orders</a>
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="#">Customers</a>
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="#">Reports</a>
    <a class="block px-3 py-2 rounded-md text-slate-800 hover:bg-slate-50" href="#">Settings</a>
  </nav>

  <div class="mt-auto p-4 border-t">
    <button id="open-offcanvas" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">Quick Panel</button>
  </div>
</aside>
