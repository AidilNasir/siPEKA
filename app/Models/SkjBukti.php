<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkjBukti extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nip',
        'standar_kompetensi',
        'file_bukti',
        'keterangan_pegawai',
        'status',
        'catatan_admin',
        'verifikator_id',
        'verified_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /**
     * Get the Pegawai who owns this SKJ proof.
     *
     * @return BelongsTo<Pegawai, $this>
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    /**
     * Get the Admin user who verified or rejected this proof.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}
