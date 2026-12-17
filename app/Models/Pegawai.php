<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'unit_kerja',
        'standar_kompetensi_jabatan',
        'skj_verifikasi',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'skj_verifikasi' => 'array',
    ];

    /**
     * Get the gap analyses for this ASN.
     *
     * @return HasMany<AnalisisKesenjangan, $this>
     */
    public function analisisKesenjangan(): HasMany
    {
        return $this->hasMany(AnalisisKesenjangan::class, 'nip', 'nip');
    }

    /**
     * Get all JP submissions for this ASN.
     *
     * @return HasMany<PengajuanJp, $this>
     */
    public function pengajuanJp(): HasMany
    {
        return $this->hasMany(PengajuanJp::class, 'nip', 'nip');
    }

    /**
     * Get all SKJ proof uploads for this ASN.
     *
     * @return HasMany<SkjBukti, $this>
     */
    public function skjBuktis(): HasMany
    {
        return $this->hasMany(SkjBukti::class, 'nip', 'nip');
    }

    /**
     * Get the latest gap analysis record.
     */
    public function latestAnalisis(): ?AnalisisKesenjangan
    {
        return $this->analisisKesenjangan()->latest()->first();
    }

    /**
     * Get the list of required SKJ competency items for this ASN.
     *
     * @return list<string>
     */
    public function skjList(): array
    {
        if (empty($this->standar_kompetensi_jabatan)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->standar_kompetensi_jabatan))));
    }

    /**
     * Count how many required SKJ standards have been verified by Admin.
     */
    public function verifiedSkjCount(): int
    {
        $verified = is_array($this->skj_verifikasi) ? $this->skj_verifikasi : [];

        return count(array_intersect($this->skjList(), $verified));
    }

    /**
     * Check whether Tahap 1 (all required SKJ standards determined by Admin verified) is completed.
     */
    public function hasCompletedTahapSatu(): bool
    {
        $totalRequired = count($this->skjList());

        return $totalRequired > 0 && $this->verifiedSkjCount() >= $totalRequired;
    }
}
