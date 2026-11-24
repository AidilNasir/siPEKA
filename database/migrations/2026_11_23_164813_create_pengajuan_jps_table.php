<?php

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
        Schema::create('pengajuan_jps', function (Blueprint $table) {
            $table->id();
            $table->string('nip');
            $table->foreignId('analisis_kesenjangan_id')->nullable()->constrained('analisis_kesenjangans')->nullOnDelete();
            $table->string('nama_pelatihan');
            $table->string('penyelenggara')->nullable();
            $table->date('tanggal_pelatihan')->nullable();
            $table->integer('jumlah_jp');
            $table->string('file_sertifikat')->nullable();
            $table->text('catatan_pegawai')->nullable();
            $table->string('status')->default('Menunggu Verifikasi');
            $table->text('catatan_verifikator')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_jps');
    }
};
