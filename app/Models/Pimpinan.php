<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pimpinan extends Model
{
    protected $table = 'data_pimpinan';

    protected $fillable = [
        'kategori_id',
        'nama_pimpinan',
        'unit_kerja_id',
        'konten',
        'foto',
        'urutan',
    ];

    protected $casts = [
        'kategori_id' => 'integer',
        'unit_kerja_id' => 'integer',
        'urutan' => 'integer',
    ];

    public function unitKerjaRel(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function getNamaAttribute(): string
    {
        return (string) ($this->attributes['nama_pimpinan'] ?? '');
    }

    public function getNamaUnitAttribute(): string
    {
        return (string) ($this->unitKerjaRel?->nama_unit ?? '');
    }

    public function getTugasAttribute(): ?string
    {
        $tugas = trim((string) ($this->unitKerjaRel?->tugas ?? ''));

        return $tugas !== '' ? $tugas : null;
    }

    public function getBahasaIdAttribute(): int
    {
        return (int) ($this->unitKerjaRel?->bahasa_id ?? UnitKerja::BAHASA_ID);
    }

    public function getBahasaLabelAttribute(): string
    {
        return $this->bahasa_id === UnitKerja::BAHASA_EN ? 'Inggris' : 'Indonesia';
    }

    public function getFotoUrlAttribute(): string
    {
        if (is_string($this->foto) && $this->foto !== '') {
            $relative = 'uploads/' . ltrim($this->foto, '/');
            if (is_file(public_path($relative))) {
                return asset($relative);
            }
        }

        return asset('assets/img/default-pimpinan.svg');
    }

    public function unitKerja(): string
    {
        return $this->nama_unit;
    }

    public function isKepalaBapeten(): bool
    {
        $katId = (int) ($this->kategori_id ?: ($this->unitKerjaRel?->kategori_id ?? 0));
        if ($katId === 1) {
            return true;
        }

        return in_array(
            strtolower(trim($this->nama_unit)),
            ['kepala bapeten', 'chairman of bapeten'],
            true
        );
    }
}
