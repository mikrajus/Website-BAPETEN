<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('unit_kerja') || ! Schema::hasColumn('unit_kerja', 'nama_unit')) {
            return;
        }

        $unitPairs = [
            1 => [
                'urutan' => 1,
                1 => ['nama_unit' => 'Kepala BAPETEN', 'tugas' => 'Memimpin pelaksanaan tugas dan fungsi pengawasan tenaga nuklir nasional.'],
                2 => ['nama_unit' => 'Chairman of BAPETEN', 'tugas' => 'Leads the implementation of national nuclear regulatory duties and functions.'],
            ],
            2 => [
                'urutan' => 2,
                1 => ['nama_unit' => 'Sekretaris Utama', 'tugas' => 'Koordinasi perencanaan program kerja, anggaran, kepegawaian ASN, hukum, dan dukungan administrasi.'],
                2 => ['nama_unit' => 'Executive Secretary', 'tugas' => 'Coordinates work program planning, budgeting, civil servant human resources, legal affairs, and administrative support.'],
            ],
            3 => [
                'urutan' => 3,
                1 => ['nama_unit' => 'Deputi Bidang Perizinan dan Inspeksi', 'tugas' => 'Perumusan dan pelaksanaan kebijakan di bidang perizinan dan inspeksi.'],
                2 => ['nama_unit' => 'Deputy Chairman of Licensing and Inspection', 'tugas' => 'Formulates and implements policies in the field of nuclear and radiation licensing and inspection.'],
            ],
            4 => [
                'urutan' => 4,
                1 => ['nama_unit' => 'Deputi Bidang Pengkajian Keselamatan Nuklir', 'tugas' => 'Pengkajian keselamatan nuklir, penyusunan peraturan, dan kesiapsiagaan darurat.'],
                2 => ['nama_unit' => 'Deputy Chairman of Nuclear Safety Assessment', 'tugas' => 'Conducts nuclear safety assessments, regulatory drafting, and nuclear emergency preparedness.'],
            ],
            5 => [
                'urutan' => 5,
                1 => ['nama_unit' => 'Biro Perencanaan, Informasi, dan Keuangan', 'tugas' => 'Koordinasi perencanaan strategis, pengelolaan anggaran, dan sistem informasi.'],
                2 => ['nama_unit' => 'Bureau of Planning, Information, and Finance', 'tugas' => 'Coordinates strategic planning, budget management, and information systems.'],
            ],
            6 => [
                'urutan' => 6,
                1 => ['nama_unit' => 'Biro Hukum, Kerja Sama, dan Komunikasi Publik', 'tugas' => 'Penyusunan produk hukum, kerja sama internasional, layanan PPID, dan kehumasan.'],
                2 => ['nama_unit' => 'Bureau of Legal Affairs, Co-Operation, and Public Communication', 'tugas' => 'Drafts legal instruments, manages international cooperation, public information services (PPID), and public relations.'],
            ],
            7 => [
                'urutan' => 7,
                1 => ['nama_unit' => 'Biro Organisasi dan Umum', 'tugas' => 'Pengelolaan SDM aparatur, tata laksana organisasi, kearsipan, dan layanan umum.'],
                2 => ['nama_unit' => 'Bureau of Organization and General Services', 'tugas' => 'Manages human resources, organizational governance, archives, and general administration.'],
            ],
            8 => [
                'urutan' => 8,
                1 => ['nama_unit' => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif', 'tugas' => 'Evaluasi dan penerbitan izin fasilitas radiasi serta zat radioaktif.'],
                2 => ['nama_unit' => 'Directorate of Licensing of Radiation Facility and Radioactive Materials', 'tugas' => 'Evaluates and issues licenses for radiation facilities and radioactive materials.'],
            ],
            9 => [
                'urutan' => 9,
                1 => ['nama_unit' => 'Direktorat Perizinan Instalasi dan Bahan Nuklir', 'tugas' => 'Evaluasi dan perizinan instalasi serta bahan nuklir.'],
                2 => ['nama_unit' => 'Directorate of Licensing of Nuclear Installation and Materials', 'tugas' => 'Evaluates and issues licenses for nuclear installations and nuclear materials.'],
            ],
            10 => [
                'urutan' => 10,
                1 => ['nama_unit' => 'Direktorat Inspeksi Fasilitas Radiasi dan Zat Radioaktif', 'tugas' => 'Pelaksanaan inspeksi keselamatan radiasi fasilitas kesehatan dan industri.'],
                2 => ['nama_unit' => 'Directorate of Inspection of Radiation Facility and Radioactive Materials', 'tugas' => 'Conducts radiation safety inspections for medical and industrial facilities.'],
            ],
            11 => [
                'urutan' => 11,
                1 => ['nama_unit' => 'Direktorat Inspeksi Instalasi dan Bahan Nuklir', 'tugas' => 'Inspeksi instalasi nuklir dan verifikasi garda aman (safeguards).'],
                2 => ['nama_unit' => 'Directorate of Inspection of Nuclear Installation and Materials', 'tugas' => 'Conducts nuclear installation inspections and nuclear safeguards verification.'],
            ],
            12 => [
                'urutan' => 12,
                1 => ['nama_unit' => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir', 'tugas' => 'Pengelolaan NDSC dan jaringan deteksi radiasi RPM / I-CoNSEP.'],
                2 => ['nama_unit' => 'Directorate of Technical Support and Nuclear Emergency Preparedness', 'tugas' => 'Manages nuclear emergency preparedness (NDSC) and radiation detection networks (RPM / I-CoNSEP).'],
            ],
            13 => [
                'urutan' => 13,
                1 => ['nama_unit' => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan FRZR', 'tugas' => 'Pengkajian sistem dan teknologi pengawasan fasilitas radiasi dan zat radioaktif.'],
                2 => ['nama_unit' => 'Centre for Regulatory Assessment of RFRM', 'tugas' => 'Assesses regulatory systems and technologies for radiation facilities and radioactive materials.'],
            ],
            14 => [
                'urutan' => 14,
                1 => ['nama_unit' => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan IBN', 'tugas' => 'Pengkajian keselamatan reaktor, instalasi nuklir, dan limbah radioaktif.'],
                2 => ['nama_unit' => 'Centre for Regulatory Assessment of NIM', 'tugas' => 'Assesses safety of nuclear reactors, nuclear installations, and radioactive waste.'],
            ],
            15 => [
                'urutan' => 15,
                1 => ['nama_unit' => 'Direktorat Pengaturan Pengawasan FRZR', 'tugas' => 'Perumusan peraturan pengawasan fasilitas radiasi dan zat radioaktif.'],
                2 => ['nama_unit' => 'Directorate of Regulation of RFRM', 'tugas' => 'Formulates regulatory standards for radiation facilities and radioactive materials.'],
            ],
            16 => [
                'urutan' => 16,
                1 => ['nama_unit' => 'Direktorat Pengaturan Pengawasan IBN', 'tugas' => 'Perumusan peraturan pengawasan instalasi dan bahan nuklir.'],
                2 => ['nama_unit' => 'Directorate of Regulation of NIM', 'tugas' => 'Formulates regulatory standards for nuclear installations and nuclear materials.'],
            ],
            17 => [
                'urutan' => 17,
                1 => ['nama_unit' => 'Inspektorat', 'tugas' => 'Pengawasan intern akuntabilitas kinerja dan keuangan organisasi.'],
                2 => ['nama_unit' => 'Internal Auditors', 'tugas' => 'Conducts internal audits on organizational performance and financial accountability.'],
            ],
            18 => [
                'urutan' => 18,
                1 => ['nama_unit' => 'Balai Pendidikan dan Pelatihan', 'tugas' => 'Penyelenggaraan pendidikan dan pelatihan kompetensi SDM pengawasan nuklir.'],
                2 => ['nama_unit' => 'Education and Training Division', 'tugas' => 'Organizes education and training to develop nuclear regulatory human resource competencies.'],
            ],
        ];

        $now = now();
        foreach ($unitPairs as $kategoriId => $pair) {
            $urutan = (int) $pair['urutan'];

            foreach ([1, 2] as $bahasaId) {
                $item = $pair[$bahasaId];
                $exists = DB::table('unit_kerja')
                    ->where('kategori_id', $kategoriId)
                    ->where('bahasa_id', $bahasaId)
                    ->first();

                if ($exists) {
                    continue;
                }

                DB::table('unit_kerja')->insert([
                    'kategori_id' => $kategoriId,
                    'bahasa_id' => $bahasaId,
                    'nama_unit' => $item['nama_unit'],
                    'tugas' => $item['tugas'],
                    'urutan' => $urutan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
