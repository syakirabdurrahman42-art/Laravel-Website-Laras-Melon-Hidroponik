<?php

namespace App\Http\Controllers;

use App\Models\RumahTanam;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class BudidayaController extends Controller
{
    public function index(Request $request)
    {
        return view('budidaya.index', ['data' => RumahTanam::orderBy('kode')->paginate(10)]);
    }

    public function create()
    {
        return $this->form(new RumahTanam);
    }

    public function edit(RumahTanam $budidaya)
    {
        return $this->form($budidaya);
    }

    public function store(Request $request)
    {
        RumahTanam::create($this->validasi($request));

        return redirect()->route('budidaya.index')->with('sukses', 'Data budidaya berhasil ditambahkan.');
    }

    public function update(Request $request, RumahTanam $budidaya)
    {
        $budidaya->update($this->validasi($request, $budidaya));

        return redirect()->route('budidaya.index')->with('sukses', 'Data budidaya berhasil diperbarui.');
    }

    public function destroy(RumahTanam $budidaya)
    {
        $budidaya->delete();

        return redirect()->route('budidaya.index')->with('sukses', 'Data budidaya berhasil dihapus.');
    }

    private function form(RumahTanam $item)
    {
        return view('budidaya.form', ['item' => $item]);
    }

    private function validasi(Request $request, ?RumahTanam $item = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('rumah_tanam')->ignore($item?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'varietas' => ['required', 'string', 'max:100'],
            'tanggal_tanam' => ['required', 'date'],
            'jumlah_tanaman' => ['required', 'integer', 'between:0,1000000'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
    }
}
