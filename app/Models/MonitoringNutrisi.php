<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringNutrisi extends Model
{
    protected $table = 'monitoring_nutrisi';

    protected $fillable = ['rumah_tanam_id', 'ph', 'ppm', 'suhu', 'dicatat_at'];

    protected $casts = ['dicatat_at' => 'datetime'];

    public function rumahTanam()
    {
        return $this->belongsTo(RumahTanam::class);
    }

    /** Batas wajar melon hidroponik. Daftar kosong berarti normal. */
    public function masalah(): array
    {
        return array_keys(array_filter([
            'pH terlalu rendah' => $this->ph < 5.5,
            'pH terlalu tinggi' => $this->ph > 6.5,
            'PPM terlalu rendah' => $this->ppm < 1000,
            'PPM terlalu tinggi' => $this->ppm > 1800,
            'Suhu terlalu tinggi' => $this->suhu > 32,
        ]));
    }
}
