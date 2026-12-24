<?php

use App\Enums\JenisMutasiStok;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kartu_stok', function (Blueprint $table) {
            $table->id();
            $table->dateTime('waktu')->index();
            $table->foreignId('barang_id')->constrained('barangs')->restrictOnDelete();
            $table->string('jenis', 20)->default(JenisMutasiStok::Masuk->value)->index();
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('saldo_setelah');
            $table->string('referensi', 50)->index();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('barang_datang_id')->nullable()->constrained('barang_datang')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['barang_id', 'waktu']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kartu_stok');
    }
};
