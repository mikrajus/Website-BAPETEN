<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';

    protected $fillable = [
        'kode',
        'nama_id',
        'nama_en',
        'induk',
        'tugas',
        'urutan',
    ];

    public function pimpinan(): HasOne
    {
        return $this->hasOne(Pimpinan::class, 'id_unit_kerja')->orderBy('urutan')->orderBy('id');
    }

    /**
     * Resolve the active official for this unit, falling back to legacy text matches.
     */
    public function resolvePejabat(Collection $pimpinanList): ?Pimpinan
    {
        if ($this->pimpinan) {
            return $this->pimpinan;
        }

        $unitNameId = strtolower(trim((string) $this->nama_id));

        return $pimpinanList->first(
            fn (Pimpinan $p) => strtolower(trim((string) $p->unit_kerja_id)) === $unitNameId
        );
    }
}

