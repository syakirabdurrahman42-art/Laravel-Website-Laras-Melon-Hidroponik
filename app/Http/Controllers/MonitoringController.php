<?php

namespace App\Http\Controllers;

use App\Models\MonitoringNutrisi;
use App\Models\RumahTanam;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        return view('monitoring.index', ['data' => MonitoringNutrisi::with('rumahTanam')->latest('dicatat_at')->paginate(10)]);
    }

    public function create()
    {
        return $this->form(new MonitoringNutrisi);
    }

    public function edit(MonitoringNutrisi $monitoring)
    {
        return $this->form($monitoring);
    }

    public function store(Request $request)
    {
        MonitoringNutrisi::create($this->validasi($request));

        return redirect()->route('monitoring.index')->with('sukses', 'Catatan nutrisi berhasil ditambahkan.');
    }

    public function update(Request $request, MonitoringNutrisi $monitoring)
    {
        $monitoring->update($this->validasi($request, $monitoring));

        return redirect()->route('monitoring.index')->with('sukses', 'Catatan nutrisi berhasil diperbarui.');
    }

    public function destroy(MonitoringNutrisi $monitoring)
    {
        $monitoring->delete();

        return redirect()->route('monitoring.index')->with('sukses', 'Catatan nutrisi berhasil dihapus.');
    }

    private function form(MonitoringNutrisi $item)
    {
        return view('monitoring.form', ['item' => $item, 'rumah' => RumahTanam::orderBy('kode')->get()]);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'rumah_tanam_id' => ['required', 'exists:rumah_tanam,id'],
            'dicatat_at' => ['required', 'date', 'before_or_equal:+1 day'],
            'ph' => ['required', 'numeric', 'between:0,14'],
            'ppm' => ['required', 'integer', 'between:0,5000'],
            'suhu' => ['required', 'numeric', 'between:0,60'],
        ]);
    }
}
