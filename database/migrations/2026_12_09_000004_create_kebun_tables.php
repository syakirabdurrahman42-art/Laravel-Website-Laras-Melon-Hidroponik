<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga')->default(0);
            $table->string('satuan', 20)->default('kg');
            $table->unsignedInteger('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('rumah_tanam', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->string('varietas', 100);
            $table->date('tanggal_tanam');
            $table->unsignedInteger('jumlah_tanaman')->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('panen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rumah_tanam_id')->constrained('rumah_tanam')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('berat_kg', 8, 2);
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('monitoring_nutrisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rumah_tanam_id')->constrained('rumah_tanam')->cascadeOnDelete();
            $table->decimal('ph', 3, 1);
            $table->unsignedInteger('ppm');
            $table->decimal('suhu', 4, 1);
            $table->dateTime('dicatat_at');
            $table->timestamps();
        });

        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rumah_tanam_id')->nullable()->constrained('rumah_tanam')->nullOnDelete();
            $table->string('judul', 150);
            $table->date('tanggal');
            $table->time('jam');
            $table->string('petugas', 100);
            $table->enum('status', ['terjadwal', 'selesai'])->default('terjadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['jadwal', 'monitoring_nutrisi', 'panen', 'rumah_tanam', 'produk'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
