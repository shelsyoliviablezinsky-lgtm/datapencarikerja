<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pencari_kerjas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('status_kepala_dusun')->default('Menunggu')->after('tanggal_pengisian');
            $table->string('nama_kepala_dusun')->nullable()->after('status_kepala_dusun');
            $table->text('catatan_petugas')->nullable()->after('nama_kepala_dusun');
        });
    }

    public function down(): void
    {
        Schema::table('pencari_kerjas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['status_kepala_dusun', 'nama_kepala_dusun', 'catatan_petugas']);
        });
    }
};
