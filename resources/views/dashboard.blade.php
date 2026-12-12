<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    selamat datang informasi
                </div>
            </div>

            <!-- List Produk dari API -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-1">List Produk</h3>
                    <p class="text-sm text-gray-600 mb-4">Data produk dimunculkan.</p>

                    <div id="status-message" class="hidden mb-4 p-3 rounded border border-gray-300 text-sm"></div>

                    <div id="product-list" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <p class="text-sm text-gray-600">Memuat produk...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const escapeHtml = (str) => String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));

        function showStatus(msg, isError = false) {
            const el = document.getElementById('status-message');
            el.innerHTML = msg;
            el.classList.remove('hidden');
            el.className = 'mb-4 p-3 rounded border text-sm ' + (isError
                ? 'border-red-300 bg-red-50 text-red-700'
                : 'border-green-300 bg-green-50 text-green-700');
        }

        async function loadProducts() {
            const container = document.getElementById('product-list');
            try {
                const res = await fetch('/api/products');
                const json = await res.json();
                const products = json.data || [];
                if (!products.length) {
                    container.innerHTML = '<p class="text-sm text-gray-600">Belum ada produk. Tambahkan produk di menu Product.</p>';
                    return;
                }
                container.innerHTML = products.map(p => `
                    <div class="p-4 rounded-lg border border-gray-200 bg-white flex flex-col justify-between gap-3">
                        <div>
                            ${p.image ? `<img src="/storage/${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" onerror="this.style.display='none'" class="w-full h-36 object-cover rounded mb-3">` : ''}
                            <div class="font-semibold text-base text-gray-900 mb-1">${escapeHtml(p.name)}</div>
                            <div class="text-sm text-gray-600 mb-2">${escapeHtml(p.descriptions || '-')}</div>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-indigo-600">${rupiah(p.price)}</span>
                            <button type="button" onclick="addToCart(${p.id})" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-medium">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                `).join('');
            } catch (e) {
                container.innerHTML = '<p class="text-sm text-red-600">Gagal memuat produk dari API.</p>';
            }
        }

        async function addToCart(productId) {
            const res = await fetch('/api/cart', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            });
            const json = await res.json();
            if (res.ok) {
                showStatus(`${escapeHtml(json.message || 'Produk ditambahkan ke keranjang.')} <a href="{{ route('keranjang') }}" class="underline font-semibold ml-1">Buka Keranjang →</a>`);
            } else {
                showStatus(escapeHtml(json.message || 'Gagal menambahkan ke keranjang'), true);
            }
        }

        loadProducts();
    </script>
</x-app-layout>
