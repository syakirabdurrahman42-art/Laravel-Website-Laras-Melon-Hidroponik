<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Produk;
use App\Models\RumahTanam;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Data contoh untuk development lokal
    public function run(): void
    {
        foreach ([['Lara Rahma', 'lara@larasmelon.id', 'pemilik'], ['Admin Kebun', 'admin@larasmelon.id', 'admin']] as [$name, $email, $role]) {
            User::create(['name' => $name, 'email' => $email, 'role' => $role, 'password' => 'lara12345']);
        }

        Produk::create(['nama' => 'Melon Golden', 'deskripsi' => 'Daging buah renyah, manis segar.', 'harga' => 25000, 'satuan' => 'kg', 'stok' => 40]);
        Produk::create(['nama' => 'Melon Rock', 'deskripsi' => 'Manis seimbang dan lembut.', 'harga' => 22000, 'satuan' => 'kg', 'stok' => 35]);
        Produk::create(['nama' => 'Paket Bibit', 'deskripsi' => 'Benih pilihan siap semai.', 'harga' => 15000, 'satuan' => 'pack', 'stok' => 4]);

        $gh1 = RumahTanam::create(['kode' => 'GH-01', 'nama' => 'Rumah Tanam 1', 'varietas' => 'Golden Aroma', 'tanggal_tanam' => now()->subDays(45), 'jumlah_tanaman' => 130]);
        $gh2 = RumahTanam::create(['kode' => 'GH-02', 'nama' => 'Rumah Tanam 2', 'varietas' => 'Inthanon', 'tanggal_tanam' => now()->subDays(20), 'jumlah_tanaman' => 110]);

        foreach ([[$gh1, 22], [$gh1, 18.5], [$gh1, 20], [$gh2, 19.5], [$gh2, 21], [$gh2, 19]] as [$gh, $berat]) {
            $gh->hasMany(\App\Models\Panen::class)->create(['tanggal' => now()->startOfMonth(), 'berat_kg' => $berat]);
        }

        \App\Models\MonitoringNutrisi::create(['rumah_tanam_id' => $gh1->id, 'ph' => 5.4, 'ppm' => 980, 'suhu' => 29, 'dicatat_at' => now()->subDay()->setTime(16, 0)]);
        Jadwal::create(['rumah_tanam_id' => $gh1->id, 'judul' => 'Cek nutrisi GH-01', 'tanggal' => today(), 'jam' => '08:30', 'petugas' => 'Lara']);
    }
}
