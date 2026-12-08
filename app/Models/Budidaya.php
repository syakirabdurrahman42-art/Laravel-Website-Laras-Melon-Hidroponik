<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budidaya extends Model
{
    protected $table = 'budidaya';

    protected $fillable = ['user_id', 'kode_batch', 'varietas', 'tanggal_tanam', 'jumlah_tanaman', 'status', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal_tanam' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function panen()
    {
        return $this->hasMany(Panen::class);
    }
}
