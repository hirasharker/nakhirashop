<div id="offcanvas" class="fixed inset-0 z-40 pointer-events-none">
    <div id="offcanvas-backdrop" class="absolute inset-0 bg-black/30 opacity-0 transition-opacity"></div>

    <aside id="offcanvas-panel"
           class="absolute right-0 top-0 h-full w-80 bg-white shadow-lg transform translate-x-full transition-transform"
           aria-hidden="true">
        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="text-lg font-semibold">Quick Panel</h3>
            <button id="close-offcanvas" class="p-2 rounded hover:bg-slate-100">
                ✕
            </button>
        </div>

        <div class="p-4 space-y-4">

            <div>
                <p class="text-sm text-slate-500">Recent activity</p>
                <ul class="mt-2 space-y-2">
                    <li class="text-sm">Order #1024 moved to <strong>Processing</strong></li>
                    <li class="text-sm">Product "Slugger" stock updated</li>
                    <li class="text-sm">New user registered: <strong>jamal@example.com</strong></li>
                </ul>
            </div>

            <div>
                <p class="text-sm text-slate-500">Short settings</p>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" class="form-checkbox" checked>
                    <span>Maintenance mode</span>
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" class="form-checkbox">
                    <span>Enable registration</span>
                </label>
            </div>

            <div>
                <button class="w-full bg-blue-600 text-white py-2 rounded">Go to Reports</button>
            </div>

        </div>

        <div class="p-4 border-t mt-auto">
            <button id="close-offcanvas-2" class="w-full border py-2 rounded">Close</button>
        </div>
    </aside>
</div>
