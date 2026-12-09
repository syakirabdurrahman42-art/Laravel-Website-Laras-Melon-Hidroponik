<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\RumahTanam;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    public function index(Request $request)
    {
        return view('panen.index', ['data' => Panen::with('rumahTanam')->latest('tanggal')->latest('id')->paginate(10)]);
    }

    public function create()
    {
        return $this->form(new Panen);
    }

    public function edit(Panen $panen)
    {
        return $this->form($panen);
    }

    public function store(Request $request)
    {
        Panen::create($this->validasi($request));

        return redirect()->route('panen.index')->with('sukses', 'Data panen berhasil ditambahkan.');
    }

    public function update(Request $request, Panen $panen)
    {
        $panen->update($this->validasi($request, $panen));

        return redirect()->route('panen.index')->with('sukses', 'Data panen berhasil diperbarui.');
    }

    public function destroy(Panen $panen)
    {
        $panen->delete();

        return redirect()->route('panen.index')->with('sukses', 'Data panen berhasil dihapus.');
    }

    private function form(Panen $item)
    {
        return view('panen.form', ['item' => $item, 'rumah' => RumahTanam::orderBy('kode')->get()]);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'rumah_tanam_id' => ['required', 'exists:rumah_tanam,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'berat_kg' => ['required', 'numeric', 'min:0.01', 'max:999999'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
