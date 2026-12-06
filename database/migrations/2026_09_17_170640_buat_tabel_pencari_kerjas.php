<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencari_kerjas', function (Blueprint $table) {
            $table->id();$table->string('nama');
            $table->text('alamat');$table->string('no_kk', 50);
            $table->string('nik', 50)->unique();$table->string('no_hp_wa', 30);
            $table->string('email')->nullable();$table->string('ijazah_terakhir');
            $table->unsignedInteger('usia');$table->string('tempat_lahir');
            $table->date('tanggal_lahir');$table->string('pekerjaan_sebelumnya')->nullable();
            $table->string('lama_bekerja', 100)->nullable();$table->string('bidang_pelatihan');
            $table->string('foto')->nullable();$table->text('keterangan')->nullable();
            $table->date('tanggal_pengisian');$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencari_kerjas');
    }
};