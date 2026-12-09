<?php

namespace App\Services;

use App\Models\Panen;
use Illuminate\Support\Carbon;

class LaporanService
{
    /** $bulan berformat "2026-12" */
    public function ringkasan(string $bulan): array
    {
        $awal = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay();

        $data = Panen::with('rumahTanam')
            ->whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
            ->get();

        return [
            'total' => (float) $data->sum('berat_kg'),
            'jumlah' => $data->count(),
            'perRumah' => $data->groupBy('rumah_tanam_id')->map(fn ($baris) => [
                'kode' => $baris->first()->rumahTanam->kode,
                'varietas' => $baris->first()->rumahTanam->varietas,
                'jumlah' => $baris->count(),
                'total' => (float) $baris->sum('berat_kg'),
            ])->sortBy('kode')->values(),
        ];
    }
}
