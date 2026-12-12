<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <div class="mb-4 flex justify-end gap-2">
                    <a href="{{ route('product.create') }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium">
                        + Tambah Product
                    </a>
                    <a href="{{ route('product.cetakPdf') }}"
                        target="_blank"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium">
                        Cetak PDF
                    </a>
                </div>
                <table id="productTable" class="display w-full text-gray-800 border border-gray-200" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Tanggal</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(function(){
            $('#productTable').DataTable({
                processing:true,
                serverSide:true,
                ajax:"{{ route('products.data') }}",
                columns:[
                    {
                        data:'DT_RowIndex',
                        name:'DT_RowIndex',
                        searchable:false,
                        orderable:false
                    },

                    {
                        data:'image',
                        name:'image',
                        searchable:false,
                        orderable:false
                    },

                    {
                        data:'name',
                        name:'name'
                    },

                    {
                        data:'descriptions',
                        name:'descriptions'
                    },

                    {
                        data:'price',
                        name:'price'
                    },

                    {
                        data:'created_at',
                        name:'created_at'
                    },

                    {
                        data:'action',
                        name:'action',
                        searchable:false,
                        orderable:false
                    }

                ]

            });

        });
    </script>
</x-app-layout>