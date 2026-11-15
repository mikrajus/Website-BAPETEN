<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 60)->nullable();
            $table->string('nama_id');
            $table->string('nama_en')->nullable();
            $table->string('induk')->nullable();
            $table->text('tugas')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        $units = [
            ['kode' => 'KEPALA', 'nama_id' => 'Kepala BAPETEN', 'nama_en' => 'Chairman of BAPETEN', 'induk' => 'Pimpinan Tertinggi', 'tugas' => 'Memimpin pelaksanaan tugas dan fungsi pengawasan tenaga nuklir nasional.', 'urutan' => 1],
            ['kode' => 'SETAMA', 'nama_id' => 'Sekretaris Utama', 'nama_en' => 'Executive Secretary', 'induk' => 'Kepala BAPETEN', 'tugas' => 'Koordinasi perencanaan program kerja, anggaran, kepegawaian ASN, hukum, dan dukungan administrasi.', 'urutan' => 2],
            ['kode' => 'DEPUTI PI', 'nama_id' => 'Deputi Bidang Perizinan dan Inspeksi', 'nama_en' => 'Deputy Chairman of Licensing and Inspection', 'induk' => 'Kepala BAPETEN', 'tugas' => 'Perumusan dan pelaksanaan kebijakan di bidang perizinan dan inspeksi.', 'urutan' => 3],
            ['kode' => 'DEPUTI PKN', 'nama_id' => 'Deputi Bidang Pengkajian Keselamatan Nuklir', 'nama_en' => 'Deputy Chairman of Nuclear Safety Assessment', 'induk' => 'Kepala BAPETEN', 'tugas' => 'Pengkajian keselamatan nuklir, penyusunan peraturan, dan kesiapsiagaan darurat.', 'urutan' => 4],
            ['kode' => 'BIRO PIK', 'nama_id' => 'Biro Perencanaan, Informasi, dan Keuangan', 'nama_en' => 'Bureau of Planning, Information, and Finance', 'induk' => 'Sekretariat Utama', 'tugas' => 'Koordinasi perencanaan strategis, pengelolaan anggaran, dan sistem informasi.', 'urutan' => 5],
            ['kode' => 'BIRO BHKK', 'nama_id' => 'Biro Hukum, Kerja Sama, dan Komunikasi Publik', 'nama_en' => 'Bureau of Legal Affairs, Co-Operation, and Public Communication', 'induk' => 'Sekretariat Utama', 'tugas' => 'Penyusunan produk hukum, kerja sama internasional, layanan PPID, dan kehumasan.', 'urutan' => 6],
            ['kode' => 'BIRO BOU', 'nama_id' => 'Biro Organisasi dan Umum', 'nama_en' => 'Bureau of Organization and General Services', 'induk' => 'Sekretariat Utama', 'tugas' => 'Pengelolaan SDM aparatur, tata laksana organisasi, kearsipan, dan layanan umum.', 'urutan' => 7],
            ['kode' => 'DPFRZR', 'nama_id' => 'Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif', 'nama_en' => 'Directorate of Licensing of Radiation Facility and Radioactive Materials', 'induk' => 'Deputi Perizinan & Inspeksi', 'tugas' => 'Evaluasi dan penerbitan izin fasilitas radiasi serta zat radioaktif.', 'urutan' => 8],
            ['kode' => 'DPIBN', 'nama_id' => 'Direktorat Perizinan Instalasi dan Bahan Nuklir', 'nama_en' => 'Directorate of Licensing of Nuclear Installation and Materials', 'induk' => 'Deputi Perizinan & Inspeksi', 'tugas' => 'Evaluasi dan perizinan instalasi serta bahan nuklir.', 'urutan' => 9],
            ['kode' => 'DIFRZR', 'nama_id' => 'Direktorat Inspeksi Fasilitas Radiasi dan Zat Radioaktif', 'nama_en' => 'Directorate of Inspection of Radiation Facility and Radioactive Materials', 'induk' => 'Deputi Perizinan & Inspeksi', 'tugas' => 'Pelaksanaan inspeksi keselamatan radiasi fasilitas kesehatan dan industri.', 'urutan' => 10],
            ['kode' => 'DIIBN', 'nama_id' => 'Direktorat Inspeksi Instalasi dan Bahan Nuklir', 'nama_en' => 'Directorate of Inspection of Nuclear Installation and Materials', 'induk' => 'Deputi Perizinan & Inspeksi', 'tugas' => 'Inspeksi instalasi nuklir dan verifikasi garda aman (safeguards).', 'urutan' => 11],
            ['kode' => 'DKKN', 'nama_id' => 'Direktorat Keteknikan dan Kesiapsiagaan Nuklir', 'nama_en' => 'Directorate of Technical Support and Nuclear Emergency Preparedness', 'induk' => 'Deputi Pengkajian Keselamatan Nuklir', 'tugas' => 'Pengelolaan NDSC dan jaringan deteksi radiasi RPM / I-CoNSEP.', 'urutan' => 12],
            ['kode' => 'P2STPFRZR', 'nama_id' => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan FRZR', 'nama_en' => 'Centre for Regulatory Assessment of RFRM', 'induk' => 'Deputi Pengkajian Keselamatan Nuklir', 'tugas' => 'Pengkajian sistem dan teknologi pengawasan fasilitas radiasi dan zat radioaktif.', 'urutan' => 13],
            ['kode' => 'P2STPIBN', 'nama_id' => 'Pusat Pengkajian Sistem dan Teknologi Pengawasan IBN', 'nama_en' => 'Centre for Regulatory Assessment of NIM', 'induk' => 'Deputi Pengkajian Keselamatan Nuklir', 'tugas' => 'Pengkajian keselamatan reaktor, instalasi nuklir, dan limbah radioaktif.', 'urutan' => 14],
            ['kode' => 'DP2FRZR', 'nama_id' => 'Direktorat Pengaturan Pengawasan FRZR', 'nama_en' => 'Directorate of Regulation of RFRM', 'induk' => 'Deputi Pengkajian Keselamatan Nuklir', 'tugas' => 'Perumusan peraturan pengawasan fasilitas radiasi dan zat radioaktif.', 'urutan' => 15],
            ['kode' => 'DP2IBN', 'nama_id' => 'Direktorat Pengaturan Pengawasan IBN', 'nama_en' => 'Directorate of Regulation of NIM', 'induk' => 'Deputi Pengkajian Keselamatan Nuklir', 'tugas' => 'Perumusan peraturan pengawasan instalasi dan bahan nuklir.', 'urutan' => 16],
            ['kode' => 'INSPEKTORAT', 'nama_id' => 'Inspektorat', 'nama_en' => 'Internal Auditors', 'induk' => 'Kepala BAPETEN', 'tugas' => 'Pengawasan intern akuntabilitas kinerja dan keuangan organisasi.', 'urutan' => 17],
            ['kode' => 'BDL', 'nama_id' => 'Balai Pendidikan dan Pelatihan', 'nama_en' => 'Education and Training Division', 'induk' => 'Sekretariat Utama', 'tugas' => 'Penyelenggaraan pendidikan dan pelatihan kompetensi SDM pengawasan nuklir.', 'urutan' => 18],
        ];

        $now = now();
        foreach ($units as &$unit) {
            $unit['created_at'] = $now;
            $unit['updated_at'] = $now;
        }
        DB::table('unit_kerja')->insert($units);

        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->foreignId('id_unit_kerja')->nullable()->after('nama')
                ->constrained('unit_kerja')->nullOnDelete();
        });

        $unitMap = DB::table('unit_kerja')->pluck('id', 'nama_id');
        foreach (DB::table('data_pimpinan')->get() as $row) {
            if ($row->unit_kerja_id && isset($unitMap[$row->unit_kerja_id])) {
                DB::table('data_pimpinan')
                    ->where('id', $row->id)
                    ->update(['id_unit_kerja' => $unitMap[$row->unit_kerja_id]]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_unit_kerja');
        });
        Schema::dropIfExists('unit_kerja');
    }
};

