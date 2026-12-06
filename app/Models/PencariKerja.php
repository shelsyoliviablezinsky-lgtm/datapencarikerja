<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PencariKerja extends Model
{
    protected $table = 'pencari_kerjas';

    protected $fillable = [
        'user_id', 'nama', 'alamat', 'no_kk', 'nik', 'no_hp_wa', 'email',
        'ijazah_terakhir', 'usia', 'tempat_lahir', 'tanggal_lahir',
        'pekerjaan_sebelumnya', 'lama_bekerja', 'bidang_pelatihan',
        'foto', 'keterangan', 'tanggal_pengisian',
        'status_kepala_dusun', 'nama_kepala_dusun', 'catatan_petugas',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_pengisian' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
