<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = ['rumah_tanam_id', 'judul', 'tanggal', 'jam', 'petugas', 'status'];

    protected $casts = ['tanggal' => 'date'];

    public function rumahTanam()
    {
        return $this->belongsTo(RumahTanam::class);
    }
}
