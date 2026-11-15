<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->longText('konten')->nullable()->after('deskripsi');
        });

        DB::table('data_pimpinan')
            ->where('nama', 'Mohammad Ridwan')
            ->update([
                'konten' => '<p>Mohammad Ridwan, S.T., M.Eng., merupakan Sekretaris Utama Badan Pengawas Tenaga Nuklir (BAPETEN) yang dilantik pada 4 Agustus 2026. Ia menyelesaikan pendidikan Sarjana Teknik Nuklir di Universitas Gadjah Mada (UGM) pada 1998, kemudian melanjutkan pendidikan magister bidang Computer Science di Ritsumeikan University, Jepang, dan lulus pada 2008.</p>'
                    .'<p>Sebelum menjabat sebagai Sekretaris Utama BAPETEN, Mohammad Ridwan mengemban tugas sebagai Kepala Pusat Penilaian Kompetensi Aparatur Sipil Negara (ASN) di Badan Kepegawaian Negara (BKN). Sepanjang kariernya, ia pernah menduduki sejumlah jabatan di BAPETEN, antara lain Kepala Subdirektorat Inspeksi Instalasi Nuklir, Kepala Bagian Data dan Informasi, serta Kepala Subdirektorat Kesiapsiagaan Nuklir. Pengalaman tersebut mencakup bidang pengawasan ketenaganukliran, pengelolaan informasi, dan kesiapsiagaan nuklir, yang kemudian dilengkapi dengan pengalaman di bidang penilaian kompetensi dan manajemen talenta ASN.</p>'
                    .'<p>Sebagai Sekretaris Utama BAPETEN, Mohammad Ridwan berperan dalam mendukung penguatan tata kelola organisasi, peningkatan kualitas sumber daya manusia, transformasi birokrasi, serta akuntabilitas pengelolaan sumber daya kelembagaan. Peran tersebut menjadi bagian penting dalam menunjang pelaksanaan tugas dan fungsi BAPETEN sebagai lembaga yang mengawasi pemanfaatan tenaga nuklir di Indonesia.</p>',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->dropColumn('konten');
        });
    }
};

