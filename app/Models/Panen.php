<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $table = 'panen';

    protected $fillable = ['rumah_tanam_id', 'tanggal', 'berat_kg', 'catatan'];

    protected $casts = ['tanggal' => 'date'];

    public function rumahTanam()
    {
        return $this->belongsTo(RumahTanam::class);
    }
}
