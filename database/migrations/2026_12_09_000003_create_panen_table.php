<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budidaya_id')->constrained('budidaya')->cascadeOnDelete();
            $table->date('tanggal_panen');
            $table->unsignedInteger('jumlah_buah');
            $table->decimal('berat_total_kg', 8, 2);
            $table->enum('grade', ['A', 'B', 'C']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panen');
    }
};
