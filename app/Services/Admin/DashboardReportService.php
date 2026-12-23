<?php

namespace App\Services\Admin;

use App\Models\UnitKerja;
use Illuminate\Support\Facades\DB;

class DashboardReportService
{
    private const UNIT_NAME_MAP = [
        111000 => 'Direktorat Pengaturan Pengawasan FRZR',
        112000 => 'Direktorat Pengaturan Pengawasan IBN',
        113000 => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan FRZR',
        114000 => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan IBN',
        115000 => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir',
        121000 => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif',
        123000 => 'Direktorat Inspeksi Fasilitas Radiasi dan Zat Radioaktif',
        124000 => 'Direktorat Inspeksi Instalasi dan Bahan Nuklir',
        131000 => 'Biro Perencanaan, Informasi, dan Keuangan',
        131100 => 'Bagian Data dan Informasi',
        132000 => 'Biro Organisasi dan Umum',
        133000 => 'Biro Hukum, Kerjasama dan Komunikasi Publik',
        161100 => 'Inspektorat',
    ];

    /**
     * Return distinct publication years ordered newest-first.
     */
    public function getAvailableYears(): array
    {
        $years = DB::table('post')
            ->selectRaw('DISTINCT YEAR(COALESCE(tgl_tayang, created_at)) AS yr')
            ->whereRaw('COALESCE(tgl_tayang, created_at) IS NOT NULL')
            ->orderByDesc('yr')
            ->pluck('yr')
            ->filter()
            ->map(fn ($y) => (int) $y)
            ->values()
            ->all();

        return $years ?: [(int) date('Y')];
    }

    /**
     * Build monthly series for both category log report and unit report charts.
     */
    public function getDashboardCharts(int $year): array
    {
        $rows = DB::table('post')
            ->leftJoin('post_kategori', 'post.kategori_id', '=', 'post_kategori.id')
            ->selectRaw('MONTH(COALESCE(post.tgl_tayang, post.created_at)) AS bulan, post.unit_id, COALESCE(post_kategori.nama_kategori, "Tanpa Kategori") AS kategori_nama, COUNT(*) AS total')
            ->whereRaw('YEAR(COALESCE(post.tgl_tayang, post.created_at)) = ?', [$year])
            ->groupBy('bulan', 'post.unit_id', 'kategori_nama')
            ->get();

        $dbUnits = UnitKerja::pluck('nama_unit', 'id')->all();

        return [
            'categories' => $this->buildMonthlySeries($rows, fn (object $row): string => (string) $row->kategori_nama),
            'units' => $this->buildMonthlySeries($rows, fn (object $row): string => $this->resolveUnitName($row->unit_id, $dbUnits)),
        ];
    }

    private function buildMonthlySeries(iterable $rows, callable $labelResolver): array
    {
        $grouped = [];

        foreach ($rows as $row) {
            $monthIndex = ((int) $row->bulan) - 1;
            if ($monthIndex < 0 || $monthIndex > 11) {
                continue;
            }

            $label = $labelResolver($row);
            if (! isset($grouped[$label])) {
                $grouped[$label] = array_fill(0, 12, 0);
            }

            $grouped[$label][$monthIndex] += (int) $row->total;
        }

        $series = [];
        foreach ($grouped as $name => $data) {
            $series[] = [
                'name' => $name,
                'data' => $data,
            ];
        }

        return $series;
    }

    private function resolveUnitName(mixed $unitId, array $dbUnits): string
    {
        if ($unitId === null || $unitId === '') {
            return 'Other';
        }

        $id = (int) $unitId;

        return $dbUnits[$id] ?? self::UNIT_NAME_MAP[$id] ?? 'Other';
    }
}

