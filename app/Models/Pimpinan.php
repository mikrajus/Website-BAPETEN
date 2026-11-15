<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pimpinan extends Model
{
    protected $table = 'data_pimpinan';

    protected $fillable = [
        'nama',
        'id_unit_kerja',
        'unit_kerja_id',
        'unit_kerja_en',
        'deskripsi',
        'konten',
        'foto',
        'urutan',
    ];

    public function unitKerjaRel(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja');
    }

    public function getFotoUrlAttribute(): string
    {
        if (is_string($this->foto) && $this->foto !== '') {
            $relative = 'uploads/'.ltrim($this->foto, '/');
            if (is_file(public_path($relative))) {
                return asset($relative);
            }
        }

        return asset('assets/img/default-pimpinan.svg');
    }

    public function unitKerja(bool $isEn = false): string
    {
        if ($this->unitKerjaRel) {
            if ($isEn && is_string($this->unitKerjaRel->nama_en) && trim($this->unitKerjaRel->nama_en) !== '') {
                return $this->unitKerjaRel->nama_en;
            }

            return (string) $this->unitKerjaRel->nama_id;
        }

        if ($isEn && is_string($this->unit_kerja_en) && trim($this->unit_kerja_en) !== '') {
            return $this->unit_kerja_en;
        }

        return (string) $this->unit_kerja_id;
    }

    public function isKepalaBapeten(): bool
    {
        if ($this->unitKerjaRel && strtoupper((string) $this->unitKerjaRel->kode) === 'KEPALA') {
            return true;
        }

        return strtolower(trim($this->unitKerja(false))) === 'kepala bapeten';
    }
}
