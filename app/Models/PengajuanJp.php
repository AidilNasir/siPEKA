<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanJp extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'analisis_kesenjangan_id',
        'nama_pelatihan',
        'penyelenggara',
        'tanggal_pelatihan',
        'jumlah_jp',
        'file_sertifikat',
        'catatan_pegawai',
        'status',
        'catatan_verifikator',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'jumlah_jp' => 'integer',
        'tanggal_pelatihan' => 'date',
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi ke Pegawai berdasarkan NIP.
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    /**
     * Relasi ke Analisis Kesenjangan yang terhubung.
     */
    public function analisisKesenjangan(): BelongsTo
    {
        return $this->belongsTo(AnalisisKesenjangan::class, 'analisis_kesenjangan_id');
    }

    /**
     * Relasi ke User Administrator yang memverifikasi.
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
