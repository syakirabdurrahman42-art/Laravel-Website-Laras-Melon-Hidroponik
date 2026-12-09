<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request, LaporanService $laporan)
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        return view('laporan.index', ['bulan' => $bulan, 'data' => $laporan->ringkasan($bulan)]);
    }
}
