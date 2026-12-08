<?php

namespace Database\Seeders;

use App\Models\Budidaya;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Akun contoh untuk development lokal saja
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@laras.test', 'password' => 'password', 'role' => 'admin']);
        $petani = User::create(['name' => 'Petani', 'email' => 'petani@laras.test', 'password' => 'password', 'role' => 'petani']);

        $batch = Budidaya::create([
            'user_id' => $petani->id,
            'kode_batch' => 'MLN-001',
            'varietas' => 'Golden Melon',
            'tanggal_tanam' => '2026-10-01',
            'jumlah_tanaman' => 100,
            'status' => 'panen',
        ]);

        $batch->panen()->create([
            'tanggal_panen' => '2026-12-05',
            'jumlah_buah' => 90,
            'berat_total_kg' => 126.5,
            'grade' => 'A',
        ]);
    }
}
