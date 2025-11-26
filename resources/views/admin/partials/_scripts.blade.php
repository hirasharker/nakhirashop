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
  // const modal = document.getElementById('modal');
  // const showAddModalBtn = document.getElementById('show-add-modal');
  // const closeModalBtns = [document.getElementById('close-modal'), document.getElementById('modal-cancel')];

  // function openModal() {
  //   modal.classList.remove('hidden');
  //   modal.classList.add('flex');
  //   document.body.style.overflow = 'hidden';
  // }
  // function closeModal() {
  //   modal.classList.add('hidden');
  //   modal.classList.remove('flex');
  //   document.body.style.overflow = '';
  // }
  // showAddModalBtn?.addEventListener('click', openModal);
  // closeModalBtns.forEach(b => b?.addEventListener('click', closeModal));
  // document.getElementById('modal-backdrop')?.addEventListener('click', closeModal);

  /* MODAL */
  function openModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }
  function closeModalById(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('hidden');
    el.classList.remove('flex');
    document.body.style.overflow = '';
  }

  // open buttons: data-modal-open="modalId"
  document.querySelectorAll('[data-modal-open]').forEach(btn =>
    btn.addEventListener('click', e => openModalById(btn.dataset.modalOpen))
  );

  // close buttons: data-modal-close="modalId"
  document.querySelectorAll('[data-modal-close]').forEach(btn =>
    btn.addEventListener('click', e => closeModalById(btn.dataset.modalClose))
  );

  // close on backdrop click
  document.addEventListener('click', (e) => {
    // modal backdrop elements have id like modalId-backdrop
    if (!e.target.id) return;
    if (e.target.id.endsWith('-backdrop')) {
      const modalId = e.target.id.replace('-backdrop','');
      closeModalById(modalId);
    }
  });

  // ESC key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('[id].flex').forEach(el => {
         // find only our modals/offcanvas showing as flex
         if (el.id && el.classList.contains('flex')) {
           // close modal style elements (modal use flex), offcanvas is different — we'll use aria-hidden on panel
           if (document.getElementById(el.id + '-panel')) {
             // offcanvas — call hideOffcanvas below
             hideOffcanvasById(el.id);
           } else {
             closeModalById(el.id);
           }
         }
      });
    }
  });

  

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
