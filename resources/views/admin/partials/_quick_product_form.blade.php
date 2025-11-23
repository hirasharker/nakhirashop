{{-- resources/views/admin/partials/_quick_product.blade.php --}}
<aside class="bg-white p-4 rounded-lg shadow">
  <h3 class="text-lg font-semibold mb-3">Quick Product Form</h3>

  <form id="product-form" class="space-y-3" enctype="multipart/form-data">
    <div>
      <label class="text-sm block mb-1">Product name</label>
      <input type="text" name="name" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200" placeholder="Example: Organic Fertilizer" required>
    </div>

    <div>
      <label class="text-sm block mb-1">Category</label>
      <select name="category" class="w-full px-3 py-2 border rounded">
        <option>Seeds</option>
        <option>Fertilizers</option>
        <option>Pesticides</option>
      </select>
    </div>

    <div class="flex gap-2">
      <div class="flex-1">
        <label class="text-sm block mb-1">Price (৳)</label>
        <input type="number" name="price" min="0" class="w-full px-3 py-2 border rounded" placeholder="1000">
      </div>
      <div class="w-32">
        <label class="text-sm block mb-1">Stock</label>
        <input type="number" name="stock" min="0" class="w-full px-3 py-2 border rounded" value="10">
      </div>
    </div>

    <div>
      <label class="text-sm block mb-1">Upload Image</label>
      <input type="file" name="image" accept="image/*" class="w-full">
    </div>

    <div class="flex items-center gap-2">
      <label class="flex items-center gap-2">
        <input type="checkbox" name="featured" class="form-checkbox h-4 w-4 text-blue-600">
        <span class="text-sm">Featured</span>
      </label>
      <label class="flex items-center gap-2 ml-auto">
        <input id="enabled-switch" type="checkbox" checked class="form-checkbox h-4 w-4 text-green-600">
        <span class="text-sm">Enabled</span>
      </label>
    </div>

    <div class="flex gap-2">
      <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Save</button>
      <button type="button" class="flex-1 border py-2 rounded hover:bg-slate-50" id="reset-form">Reset</button>
    </div>
  </form>

  <hr class="my-4">

  <h4 class="text-sm font-semibold mb-2">Shortcuts</h4>
  <div class="flex flex-col gap-2">
    <button class="px-3 py-2 rounded bg-indigo-50 text-indigo-700 text-left">Create Discount</button>
    <button class="px-3 py-2 rounded bg-yellow-50 text-yellow-800 text-left">Manage Inventory</button>
    <button class="px-3 py-2 rounded bg-red-50 text-red-700 text-left">Purge Old Orders</button>
  </div>
</aside>
