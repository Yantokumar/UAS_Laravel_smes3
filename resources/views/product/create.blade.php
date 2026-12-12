<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Product
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2 dark:text-gray-200">
                            Foto Produk
                        </label>

                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="w-full border rounded px-3 py-2 dark:text-gray-200">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Nama Product
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full border rounded px-3 py-2"
                            required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Deskripsi
                        </label>

                        <textarea
                            name="descriptions"
                            rows="5"
                            class="w-full border rounded px-3 py-2"
                            required>{{ old('descriptions') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Harga
                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ old('price') }}"
                            class="w-full border rounded px-3 py-2"
                            required>
                    </div>

                    <div class="flex gap-2">

                        <button
                            type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded">
                            Simpan
                        </button>

                        <a
                            href="{{ route('product') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>