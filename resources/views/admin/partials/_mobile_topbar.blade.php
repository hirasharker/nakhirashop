{{-- resources/views/admin/partials/_mobile_topbar.blade.php --}}
<header class="md:hidden bg-white w-full border-b flex items-center justify-between px-4 py-3">
  <div class="flex items-center gap-3">
    <button id="mobile-menu-btn" class="p-2 rounded-md hover:bg-slate-100">
      <!-- burger -->
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div>
      <h2 class="text-lg font-semibold">ShopAdmin</h2>
      <p class="text-xs text-slate-500">Admin panel</p>
    </div>
  </div>

  <div class="flex items-center gap-2">
    <button id="open-offcanvas-mobile" class="p-2 rounded-md hover:bg-slate-100" aria-label="Open quick panel">
      <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
    </button>
    <img src="https://via.placeholder.com/36" alt="avatar" class="w-9 h-9 rounded-full border">
  </div>
</header>
