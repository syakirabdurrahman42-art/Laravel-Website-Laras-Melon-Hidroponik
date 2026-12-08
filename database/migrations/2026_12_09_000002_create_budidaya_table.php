<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budidaya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_batch')->unique();
            $table->string('varietas');
            $table->date('tanggal_tanam');
            $table->unsignedInteger('jumlah_tanaman');
            $table->enum('status', ['semai', 'vegetatif', 'generatif', 'panen', 'selesai'])->default('semai');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budidaya');
    }
};
