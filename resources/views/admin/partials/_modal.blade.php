<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center">
    <div id="modal-backdrop" class="absolute inset-0 bg-black/40"></div>

    <div class="relative bg-white rounded-lg w-full max-w-2xl p-6 shadow-lg">
        <header class="flex items-start justify-between mb-4">
            <h3 id="modal-title" class="text-xl font-semibold">Add New Product</h3>
            <button id="close-modal" class="p-2 rounded hover:bg-slate-100">✕</button>
        </header>

        <form id="product-form" class="space-y-3">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                <div>
                    <label class="text-sm block mb-1">Name</label>
                    <input type="text" name="name" class="w-full px-3 py-2 border rounded">
                </div>

                <div>
                    <label class="text-sm block mb-1">Price</label>
                    <input type="number" name="price" class="w-full px-3 py-2 border rounded">
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm block mb-1">Description</label>
                    <textarea name="description" class="w-full px-3 py-2 border rounded" rows="4"></textarea>
                </div>

            </div>

            <div class="flex justify-end gap-2">
                <button type="button" id="modal-cancel" class="px-4 py-2 rounded border">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Save Product</button>
            </div>
        </form>
    </div>
</div>
