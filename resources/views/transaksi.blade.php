<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-1">Riwayat & Bukti Transaksi</h3>
                    <p class="text-sm text-gray-600 mb-4">Kelola riwayat transaksi (edit pelanggan, hapus, atau cetak bukti transaksi PDF).</p>

                    <div id="transaction-list" class="space-y-2">
                        <p class="text-sm text-gray-600">Memuat transaksi...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const escapeHtml = (str) => String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));

        async function loadTransactions() {
            const container = document.getElementById('transaction-list');
            try {
                const res = await fetch('/api/transactions');
                const json = await res.json();
                const list = json.data || [];
                if (!list.length) {
                    container.innerHTML = '<p class="text-sm text-gray-600">Belum ada transaksi.</p>';
                    return;
                }
                container.innerHTML = list.map(t => `
                    <div class="flex flex-wrap items-center justify-between py-2 border-b border-gray-200 gap-3 text-sm">
                        <div>
                            <span class="font-medium text-gray-900">${escapeHtml(t.transaction_code)}</span>
                            <span class="text-gray-600"> - ${escapeHtml(t.customer_name || 'Pelanggan')} (${rupiah(t.total_price)})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="/transactions/${t.id}/cetak" target="_blank" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">Cetak Bukti</a>
                            <button type="button" onclick="editTransaction(${t.id}, '${escapeHtml(t.customer_name || 'Pelanggan').replace(/'/g, "\\'")}')" class="px-2.5 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-xs">Edit</button>
                            <button type="button" onclick="deleteTransaction(${t.id})" class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">Hapus</button>
                        </div>
                    </div>
                `).join('');
            } catch (e) {
                container.innerHTML = '<p class="text-sm text-red-600">Gagal memuat riwayat transaksi.</p>';
            }
        }

        async function editTransaction(id, currentName) {
            const newName = prompt('Ubah nama pelanggan:', currentName);
            if (!newName || !newName.trim()) return;
            await fetch('/api/transactions/' + id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ customer_name: newName.trim() })
            });
            loadTransactions();
        }

        async function deleteTransaction(id) {
            if (!confirm('Yakin ingin menghapus riwayat & bukti transaksi ini?')) return;
            await fetch('/api/transactions/' + id, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });
            loadTransactions();
        }

        loadTransactions();
    </script>
</x-app-layout>
