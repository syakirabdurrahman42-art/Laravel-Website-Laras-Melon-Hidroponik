<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $table = 'panen';

    protected $fillable = ['budidaya_id', 'tanggal_panen', 'jumlah_buah', 'berat_total_kg', 'grade', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal_panen' => 'date', 'berat_total_kg' => 'decimal:2'];
    }

    public function budidaya()
    {
        return $this->belongsTo(Budidaya::class);
    }
}
