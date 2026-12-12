<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Product
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                @if($product->image)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mx-auto w-48 h-48 object-cover rounded-lg shadow">
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block font-bold mb-2">
                        Nama Product
                    </label>

                    <input
                        type="text"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                        value="{{ $product->name }}"
                        readonly>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        rows="5"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                        readonly>{{ $product->descriptions }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">
                        Harga
                    </label>

                    <input
                        type="text"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                        value="Rp {{ number_format($product->price,0,',','.') }}"
                        readonly>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">
                        Tanggal Dibuat
                    </label>

                    <input
                        type="text"
                        class="w-full border rounded px-3 py-2 bg-gray-100"
                        value="{{ $product->created_at->format('d-m-Y H:i') }}"
                        readonly>
                </div>

                <a href="{{ route('product') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded">
                    Kembali
                </a>

            </div>

        </div>
    </div>
</x-app-layout>