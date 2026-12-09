<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RumahTanam extends Model
{
    protected $table = 'rumah_tanam';

    protected $fillable = ['kode', 'nama', 'varietas', 'tanggal_tanam', 'jumlah_tanaman', 'status'];

    protected $casts = ['tanggal_tanam' => 'date'];
}
