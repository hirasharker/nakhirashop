{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<!-- PAGE HEADER -->
<div class="flex items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <p class="text-sm text-slate-500">Overview & quick actions</p>
    </div>

    <div class="flex items-center gap-3">
        <button id="notify-btn" class="px-3 py-2 border rounded">Notify</button>
        <button id="show-add-modal" class="px-4 py-2 bg-green-600 text-white rounded">Add Product</button>
        <button id="open-offcanvas" class="px-4 py-2 bg-blue-600 text-white rounded hidden md:inline-block">Quick Panel</button>
    </div>
</div>


<!-- MAIN GRID -->
<div class="grid md:grid-cols-3 gap-6">

    <!-- LEFT SIDE — STAT CARDS + TABLE -->
    <div class="md:col-span-2 space-y-6">

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-semibold">Total Orders</h4>
                <div class="text-2xl font-bold">1,324</div>
                <p class="text-sm text-slate-500 mt-1">Showing 10 of 1,324</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-semibold">Pending Shipments</h4>
                <div class="text-2xl font-bold">24</div>
                <p class="text-sm text-slate-500 mt-1">Awaiting dispatch</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h4 class="font-semibold">New Users</h4>
                <div class="text-2xl font-bold">62</div>
                <p class="text-sm text-slate-500 mt-1">Last 7 days</p>
            </div>
        </div>


        <!-- RECENT ORDERS TABLE -->
        <div class="bg-white p-6 rounded shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Recent Orders</h3>
                <p class="text-sm text-slate-500">Showing 10 of 1,324</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b text-left text-slate-600">
                            <th class="py-2 px-3">Order #</th>
                            <th class="py-2 px-3">Customer</th>
                            <th class="py-2 px-3">Total</th>
                            <th class="py-2 px-3">Status</th>
                            <th class="py-2 px-3">Date</th>
                            <th class="py-2 px-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">

                        <!-- SAMPLE ROW 1 -->
                        <tr>
                            <td class="py-3 px-3">#1024</td>
                            <td class="py-3 px-3">S. Rahman</td>
                            <td class="py-3 px-3">৳ 3,450</td>
                            <td class="py-3 px-3">
                                <span class="inline-block px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded">
                                    Processing
                                </span>
                            </td>
                            <td class="py-3 px-3">2025-11-21</td>
                            <td class="py-3 px-3">
                                <button class="text-blue-600 small-view-btn hover:underline" data-id="1024">View</button>
                                <button class="text-red-600 hover:underline ml-3">Cancel</button>
                            </td>
                        </tr>

                        <!-- SAMPLE ROW 2 -->
                        <tr>
                            <td class="py-3 px-3">#1023</td>
                            <td class="py-3 px-3">A. Ahmed</td>
                            <td class="py-3 px-3">৳ 12,000</td>
                            <td class="py-3 px-3">
                                <span class="inline-block px-2 py-1 text-xs bg-green-100 text-green-800 rounded">
                                    Delivered
                                </span>
                            </td>
                            <td class="py-3 px-3">2025-11-20</td>
                            <td class="py-3 px-3">
                                <button class="text-blue-600 small-view-btn hover:underline" data-id="1023">View</button>
                                <button class="text-red-600 hover:underline ml-3">Refund</button>
                            </td>
                        </tr>

                        <!-- You can repeat more dummy rows -->

                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="mt-4 flex items-center justify-between">
                <p class="text-sm text-slate-500">Showing <strong>1–10</strong></p>
                <div class="space-x-2">
                    <button class="px-3 py-1 border rounded">Prev</button>
                    <button class="px-3 py-1 border rounded">Next</button>
                </div>
            </div>
        </div>
    </div>


    <!-- RIGHT SIDE — QUICK PRODUCT FORM -->
    <div>
        <aside class="bg-white p-4 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-3">Quick Product Form</h3>

            <form id="product-form" class="space-y-3">

                <div>
                    <label class="text-sm block mb-1">Product name</label>
                    <input type="text" name="name"
                           class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-200"
                           placeholder="Example: Organic Fertilizer" required>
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
                        <input type="number" name="price" min="0"
                               class="w-full px-3 py-2 border rounded"
                               placeholder="1000">
                    </div>
                    <div class="w-32">
                        <label class="text-sm block mb-1">Stock</label>
                        <input type="number" name="stock" min="0"
                               class="w-full px-3 py-2 border rounded"
                               value="10">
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
                    <button type="button" id="reset-form" class="flex-1 border py-2 rounded hover:bg-slate-50">Reset</button>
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
    </div>
</div>

<button data-modal-open="quickProductModal">Open Quick Product Comp</button>

<button data-modal-open="quickCategoryModal">Open Quick Category Comp</button>



  {{-- Quick Product --}}
  <x-form-modal id="quickProductModal" title="Quick Product" sizeClass="max-w-md" name="quick-product-modal">
    <form id="quick-product-form"> 
        <h1>Hello from modal</h1>
        <input type="text" >
    </form>
  </x-form-modal>

  <x-form-modal id="quickCategoryModal" title="Quick Category" sizeClass="max-w-2xl" name="quick-category-modal">
    <form id="quick-product-form"> 
        <h1>Hello from modal</h1>
        <input type="text" >
        <input type="text" placeholder="test category">
    </form>
  </x-form-modal>

  {{-- User Edit --}}
  {{-- <x-modal id="editUserModal" title="Edit User" sizeClass="max-w-lg">
    <form id="edit-user-form"> ... </form>
  </x-modal> --}}



@endsection
