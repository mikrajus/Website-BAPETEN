<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PimpinanSeeder extends Seeder
{
    public function run(): void
    {
        if (
            ! Schema::hasTable('data_pimpinan')
            || ! Schema::hasColumn('data_pimpinan', 'nama_pimpinan')
            || DB::table('data_pimpinan')->exists()
        ) {
            return;
        }

        $units = DB::table('unit_kerja')
            ->get()
            ->keyBy(fn ($u) => $u->kategori_id . '_' . $u->bahasa_id);

        $seedLeaders = [
            [
                'kategori_id' => 1,
                'urutan' => 1,
                'id_name' => 'Kepala BAPETEN',
                'en_name' => 'Chairman of BAPETEN',
                'konten_id' => null,
                'konten_en' => null,
            ],
            [
                'kategori_id' => 2,
                'urutan' => 2,
                'id_name' => 'Mohammad Ridwan',
                'en_name' => 'Mohammad Ridwan',
                'konten_id' => '<p>Mohammad Ridwan, S.T., M.Eng., merupakan Sekretaris Utama Badan Pengawas Tenaga Nuklir (BAPETEN) yang dilantik pada 4 Agustus 2026. Ia menyelesaikan pendidikan Sarjana Teknik Nuklir di Universitas Gadjah Mada (UGM) pada 1998, kemudian melanjutkan pendidikan magister bidang Computer Science di Ritsumeikan University, Jepang, dan lulus pada 2008.</p>'
                    . '<p>Sebelum menjabat sebagai Sekretaris Utama BAPETEN, Mohammad Ridwan mengemban tugas sebagai Kepala Pusat Penilaian Kompetensi Aparatur Sipil Negara (ASN) di Badan Kepegawaian Negara (BKN). Sepanjang kariernya, ia pernah menduduki sejumlah jabatan di BAPETEN, antara lain Kepala Subdirektorat Inspeksi Instalasi Nuklir, Kepala Bagian Data dan Informasi, serta Kepala Subdirektorat Kesiapsiagaan Nuklir.</p>'
                    . '<p>Sebagai Sekretaris Utama BAPETEN, Mohammad Ridwan berperan dalam mendukung penguatan tata kelola organisasi, peningkatan kualitas sumber daya manusia, transformasi birokrasi, serta akuntabilitas pengelolaan sumber daya kelembagaan.</p>',
                'konten_en' => '<p>Mohammad Ridwan, S.T., M.Eng., serves as the Executive Secretary of the Nuclear Energy Regulatory Agency (BAPETEN). He earned his Bachelor of Nuclear Engineering degree from Universitas Gadjah Mada (UGM) in 1998 and completed his Master of Computer Science degree at Ritsumeikan University, Japan, in 2008.</p>',
            ],
            [
                'kategori_id' => 3,
                'urutan' => 3,
                'id_name' => 'Deputi Bidang Perizinan dan Inspeksi',
                'en_name' => 'Deputy Chairman of Licensing and Inspection',
                'konten_id' => null,
                'konten_en' => null,
            ],
            [
                'kategori_id' => 4,
                'urutan' => 4,
                'id_name' => 'Haendra Subekti',
                'en_name' => 'Haendra Subekti',
                'konten_id' => null,
                'konten_en' => null,
            ],
        ];

        $now = now();
        $rows = [];
        foreach ($seedLeaders as $leader) {
            $katId = (int) $leader['kategori_id'];
            $unitIdRow = $units->get($katId . '_1');
            $unitEnRow = $units->get($katId . '_2');

            if ($unitIdRow) {
                $rows[] = [
                    'kategori_id' => $katId,
                    'nama_pimpinan' => $leader['id_name'],
                    'unit_kerja_id' => (int) $unitIdRow->id,
                    'konten' => $leader['konten_id'],
                    'foto' => null,
                    'urutan' => (int) $leader['urutan'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($unitEnRow) {
                $rows[] = [
                    'kategori_id' => $katId,
                    'nama_pimpinan' => $leader['en_name'],
                    'unit_kerja_id' => (int) $unitEnRow->id,
                    'konten' => $leader['konten_en'],
                    'foto' => null,
                    'urutan' => (int) $leader['urutan'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (! empty($rows)) {
            DB::table('data_pimpinan')->insert($rows);
        }
    }
}
