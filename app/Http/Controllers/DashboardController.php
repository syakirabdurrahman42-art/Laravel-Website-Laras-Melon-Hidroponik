<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\MonitoringNutrisi;
use App\Models\RumahTanam;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, LaporanService $laporan)
    {
        if (! $request->user()->pengelola()) {
            return redirect()->route('beranda');
        }

        return view('dashboard', [
            'rumah' => RumahTanam::where('status', 'aktif')->orderBy('kode')->get(),
            'panen' => $laporan->ringkasan(now()->format('Y-m')),
            'nutrisi' => MonitoringNutrisi::with('rumahTanam')->latest('dicatat_at')->first(),
            'jadwal' => Jadwal::where('status', 'terjadwal')->whereDate('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam')->first(),
        ]);
    }
}
