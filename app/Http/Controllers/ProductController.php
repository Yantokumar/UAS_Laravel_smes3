<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index()
    {
        return view('product.index');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {

            $data = Product::select([
                'id',
                'name',
                'image',
                'descriptions',
                'price',
                'created_at'
            ]);

            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('image', function ($row) {
                    if (!$row->image || !Storage::disk('public')->exists($row->image)) {
                        return '<span class="text-gray-500 text-xs">Tidak ada gambar</span>';
                    }
                    return '<img src="' . asset('storage/' . $row->image) . '" alt="' . e($row->name) . '" width="80" class="rounded">';
                })

                ->editColumn('price', function ($row) {
                    return 'Rp ' . number_format($row->price, 0, ',', '.');
                })

                ->editColumn('created_at', function ($row) {
                    return $row->created_at
                        ? $row->created_at->format('d-m-Y')
                        : '-';
                })

                ->addColumn('action', function ($row) {

                    $btn = '
                    <a href="' . route('product.show', $row->id) . '" class="inline-block bg-green-600 hover:bg-green-700 text-white px-2.5 py-1 rounded text-xs">
                        Lihat
                    </a>

                    <a href="' . route('product.edit', $row->id) . '" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-2.5 py-1 rounded text-xs">
                        Edit
                    </a>

                    <form action="' . route('product.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '

                        <button class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded text-xs"
                        onclick="return confirm(\'Yakin ingin menghapus data?\')">
                            Hapus
                        </button>
                    </form>';

                    return $btn;
                })

                ->rawColumns(['image', 'action'])

                ->make(true);
        }
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'descriptions' => 'required',
            'price' => 'required|numeric'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('product')
            ->with('success', 'Product berhasil ditambahkan');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('product.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'descriptions' => 'required',
            'price' => 'required|numeric'
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('product')
            ->with('success', 'Product berhasil diupdate');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('product')
            ->with('success', 'Product berhasil dihapus');
    }

    public function cetakPdf()
    {
        $product = Product::all();

        $pdf = Pdf::loadView('product.cetak', [
            'product' => $product
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-product.pdf');
    }
}