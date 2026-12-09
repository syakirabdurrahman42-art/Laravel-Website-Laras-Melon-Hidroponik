<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $data = Produk::when($q !== '', fn ($query) => $query->where(
            fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%")
        ))->latest('id')->paginate(10)->withQueryString();

        return view('produk.index', compact('data', 'q'));
    }

    public function create()
    {
        return view('produk.form', ['item' => new Produk]);
    }

    public function edit(Produk $produk)
    {
        return view('produk.form', ['item' => $produk]);
    }

    public function store(Request $request)
    {
        Produk::create($this->validasi($request));

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $lama = $produk->gambar;
        $produk->update($this->validasi($request));

        if ($lama && $lama !== $produk->gambar) {
            File::delete(public_path($lama));
        }

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            File::delete(public_path($produk->gambar));
        }
        $produk->delete();

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'between:0,1000000000'],
            'satuan' => ['required', Rule::in(['kg', 'pack', 'buah', 'paket'])],
            'stok' => ['required', 'integer', 'between:0,1000000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($data['gambar']);

        if ($file = $request->file('gambar')) {
            $nama = $file->hashName();
            $file->move(public_path('assets/images/produk'), $nama);
            $data['gambar'] = 'assets/images/produk/' . $nama;
        }

        return $data;
    }
}
