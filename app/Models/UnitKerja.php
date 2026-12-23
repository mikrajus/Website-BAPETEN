<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UnitKerja extends Model
{
    public const BAHASA_ID = 1;
    public const BAHASA_EN = 2;

    protected $table = 'unit_kerja';

    protected $fillable = [
        'kategori_id',
        'bahasa_id',
        'nama_unit',
        'tugas',
        'urutan',
    ];

    protected $casts = [
        'kategori_id' => 'integer',
        'bahasa_id' => 'integer',
        'urutan' => 'integer',
    ];

    public static function bahasaIdFromLocale(string $locale): int
    {
        return strtolower(trim($locale)) === 'en' ? self::BAHASA_EN : self::BAHASA_ID;
    }

    public function scopeForLocale(Builder $query, string $locale): Builder
    {
        return $query->where('bahasa_id', self::bahasaIdFromLocale($locale));
    }

    public function pimpinan(): HasOne
    {
        return $this->hasOne(Pimpinan::class, 'unit_kerja_id')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function siblings(): HasMany
    {
        return $this->hasMany(self::class, 'kategori_id', 'kategori_id');
    }

    public function getBahasaLabelAttribute(): string
    {
        return (int) $this->bahasa_id === self::BAHASA_EN ? 'Inggris' : 'Indonesia';
    }

    /**
     * Ambil pejabat aktif untuk baris unit kerja ini.
     */
    public function resolvePejabat(Collection $pimpinanList): ?Pimpinan
    {
        if ($this->relationLoaded('pimpinan') && $this->pimpinan) {
            return $this->pimpinan;
        }

        return $pimpinanList->first(
            fn (Pimpinan $p): bool => (int) $p->unit_kerja_id === (int) $this->id
        );
    }
}
