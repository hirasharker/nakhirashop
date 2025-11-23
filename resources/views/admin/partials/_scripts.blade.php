{{-- resources/views/admin/partials/_scripts.blade.php --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Sidebar mobile toggle
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const sidebar = document.getElementById('sidebar');
  const toggleSidebarBtn = document.getElementById('toggle-sidebar');

  function toggleSidebar() { sidebar.classList.toggle('hidden'); }
  mobileMenuBtn?.addEventListener('click', toggleSidebar);
  toggleSidebarBtn?.addEventListener('click', toggleSidebar);

  // Offcanvas
  const offcanvas = document.getElementById('offcanvas');
  const offcanvasPanel = document.getElementById('offcanvas-panel');
  const openOffcanvas = document.getElementById('open-offcanvas');
  const openOffcanvasMobile = document.getElementById('open-offcanvas-mobile');
  const closeOffcanvas = document.getElementById('close-offcanvas');
  const offBackdrop = document.getElementById('offcanvas-backdrop');

  function showOffcanvas() {
    offcanvas.classList.remove('pointer-events-none');
    offcanvasBackdrop = document.getElementById('offcanvas-backdrop');
    offcanvasBackdrop?.classList.add('opacity-100');
    offcanvasPanel?.classList.remove('translate-x-full');
    offcanvasPanel?.setAttribute('aria-hidden', 'false');
  }
  function hideOffcanvas() {
    const offcanvasBackdrop = document.getElementById('offcanvas-backdrop');
    offcanvasBackdrop?.classList.remove('opacity-100');
    offcanvasPanel?.classList.add('translate-x-full');
    offcanvasPanel?.setAttribute('aria-hidden', 'true');
    setTimeout(()=> offcanvas.classList.add('pointer-events-none'), 300);
  }

  openOffcanvas?.addEventListener('click', showOffcanvas);
  openOffcanvasMobile?.addEventListener('click', showOffcanvas);
  closeOffcanvas?.addEventListener('click', hideOffcanvas);
  document.getElementById('close-offcanvas-2')?.addEventListener('click', hideOffcanvas);
  document.getElementById('offcanvas-backdrop')?.addEventListener('click', hideOffcanvas);

  // Modal controls
  const modal = document.getElementById('modal');
  const showAddModalBtn = document.getElementById('show-add-modal');
  const closeModalBtns = [document.getElementById('close-modal'), document.getElementById('modal-cancel')];

  function openModal() {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  }
  showAddModalBtn?.addEventListener('click', openModal);
  closeModalBtns.forEach(b => b?.addEventListener('click', closeModal));
  document.getElementById('modal-backdrop')?.addEventListener('click', closeModal);

  // Toast helper
  function toast(message, opts={timeout:3000}) {
    const id = 't'+Date.now();
    const wrapper = document.createElement('div');
    wrapper.id = id;
    wrapper.className = 'bg-white px-4 py-2 rounded shadow flex items-center gap-3 min-w-[220px]';
    wrapper.innerHTML = `<div class="flex-1 text-sm">${message}</div>
      <button class="text-slate-400 hover:text-slate-600 close-toast">✕</button>`;
    document.getElementById('toast-container').appendChild(wrapper);

    wrapper.querySelector('.close-toast').addEventListener('click', ()=> wrapper.remove());
    setTimeout(()=> wrapper.remove(), opts.timeout);
  }

  document.getElementById('notify-btn')?.addEventListener('click', ()=> toast('New notification: 2 new orders received'));

  // Product form submit (demo)
  document.getElementById('product-form')?.addEventListener('submit', function(e){
    e.preventDefault();
    toast('Product saved successfully');
    this.reset();
    closeModal();
  });

  document.getElementById('reset-form')?.addEventListener('click', ()=> document.getElementById('product-form').reset());

  // Small-view open (order detail)
  document.querySelectorAll('.small-view-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = e.currentTarget.dataset.id;
      toast('Open order detail: ' + id);
      // open modal or offcanvas to show details
    });
  });

  // keyboard: close modal on ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (!modal.classList.contains('hidden')) closeModal();
      if (!offcanvasPanel.classList.contains('translate-x-full')) hideOffcanvas();
    }
  });

  // click outside sidebar on mobile hide it
  document.addEventListener('click', (e) => {
    const target = e.target;
    if (window.innerWidth < 768 && !sidebar.classList.contains('hidden')) {
      if (target.closest('#sidebar') == null && target.closest('#mobile-menu-btn') == null) {
        sidebar.classList.add('hidden');
      }
    }
  });
});
</script>
