<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Keranjang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-1">Keranjang Transaksi</h3>
                    <p class="text-sm text-gray-600 mb-4">Kelola pilihan produk di keranjang lalu checkout untuk masuk ke halaman Transaksi.</p>

                    <div id="status-message" class="hidden mb-4 p-3 rounded border text-sm"></div>

                    <div id="cart-items" class="mb-4">
                        <p class="text-sm text-gray-600">Memuat keranjang...</p>
                    </div>

                    <div class="pt-4 border-t border-gray-200 flex flex-col gap-3">
                        <div class="flex items-center justify-between font-semibold">
                            <span>Total Pembayaran</span>
                            <span id="cart-total">Rp 0</span>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input id="customer-name" type="text" placeholder="Nama Pelanggan (opsional)" class="flex-1 rounded-md border-gray-300 bg-white text-gray-900 text-sm">
                            <button type="button" onclick="checkout()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium">
                                Checkout
                            </button>
                        </div>
                    </div>

                    <div id="receipt-box" class="hidden mt-4 p-3 rounded border border-green-300 bg-green-50 text-green-800 text-sm"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const escapeHtml = (str) => String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));

        function showStatus(msg, isError = false) {
            const el = document.getElementById('status-message');
            el.textContent = msg;
            el.classList.remove('hidden');
            el.className = 'mb-4 p-3 rounded border text-sm ' + (isError
                ? 'border-red-300 bg-red-50 text-red-700'
                : 'border-green-300 bg-green-50 text-green-700');
        }

        async function loadCart() {
            const container = document.getElementById('cart-items');
            const totalEl = document.getElementById('cart-total');
            try {
                const res = await fetch('/api/cart');
                const json = await res.json();
                const items = json.data || [];
                totalEl.textContent = rupiah(json.total_price || 0);
                if (!items.length) {
                    container.innerHTML = '<p class="text-sm text-gray-600">Keranjang masih kosong. Tambahkan produk dari halaman Dashboard.</p>';
                    return;
                }
                container.innerHTML = items.map(item => `
                    <div class="flex items-center justify-between py-2 border-b border-gray-200 gap-3 text-sm">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900">${escapeHtml(item.product?.name || 'Produk')}</div>
                            <div class="text-gray-600">${rupiah(item.product?.price || 0)} x ${item.quantity}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="updateCart(${item.id}, ${item.quantity - 1})" class="px-2 py-0.5 border border-gray-300 rounded">-</button>
                            <span>${item.quantity}</span>
                            <button type="button" onclick="updateCart(${item.id}, ${item.quantity + 1})" class="px-2 py-0.5 border border-gray-300 rounded">+</button>
                            <button type="button" onclick="removeCart(${item.id})" class="px-2 py-0.5 text-red-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                `).join('');
            } catch (e) {
                container.innerHTML = '<p class="text-sm text-red-600">Gagal memuat keranjang.</p>';
            }
        }

        async function updateCart(cartId, qty) {
            if (qty < 1) return removeCart(cartId);
            await fetch('/api/cart/' + cartId, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ quantity: qty })
            });
            loadCart();
        }

        async function removeCart(cartId) {
            await fetch('/api/cart/' + cartId, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
            loadCart();
        }

        async function checkout() {
            const customerName = document.getElementById('customer-name').value;
            const res = await fetch('/api/transactions', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ customer_name: customerName })
            });
            const json = await res.json();
            if (!res.ok) {
                showStatus(json.message || 'Gagal checkout transaksi', true);
                return;
            }
            document.getElementById('customer-name').value = '';
            const receiptBox = document.getElementById('receipt-box');
            receiptBox.classList.remove('hidden');
            receiptBox.innerHTML = `
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span>Checkout berhasil: <strong>${escapeHtml(json.data.transaction_code)}</strong> (${rupiah(json.data.total_price)}).</span>
                    <div class="flex items-center gap-3">
                        <a href="${json.receipt_url}" target="_blank" class="font-semibold text-indigo-700 underline">Cetak Bukti (PDF)</a>
                        <a href="{{ route('transaksi') }}" class="font-semibold text-green-800 underline">Lihat Halaman Transaksi →</a>
                    </div>
                </div>
            `;
            loadCart();
        }

        loadCart();
    </script>
</x-app-layout>
