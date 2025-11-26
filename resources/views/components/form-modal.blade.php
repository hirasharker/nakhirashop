@props([
  'id' => 'modal',
  'title' => null,
  'sizeClass' => 'max-w-2xl'
])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center">
  <div id="{{ $id }}-backdrop" class="absolute inset-0 bg-black/40"></div>

  <div class="relative bg-white rounded-lg w-full {{ $sizeClass }} p-6 z-50">
    @if($title)
      <header class="flex items-start justify-between mb-4">
        <h3 class="text-lg font-semibold">{{ $title }}</h3>
        <button type="button" data-modal-close="{{ $id }}" class="p-2 rounded hover:bg-slate-100">✕</button>
      </header>
    @endif

    <div class="modal-body">
      {{ $slot }}
    </div>
  </div>
</div>
