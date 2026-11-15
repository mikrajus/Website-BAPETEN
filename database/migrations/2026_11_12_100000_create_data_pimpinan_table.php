<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pimpinan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('unit_kerja_id');
            $table->string('unit_kerja_en')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        DB::table('data_pimpinan')->insert([
            [
                'nama' => 'Nama',
                'unit_kerja_id' => 'Kepala BAPETEN',
                'unit_kerja_en' => 'Chairman of BAPETEN',
                'deskripsi' => null,
                'foto' => null,
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Mohammad Ridwan',
                'unit_kerja_id' => 'Sekretaris Utama',
                'unit_kerja_en' => 'Executive Secretary',
                'deskripsi' => 'Mengoordinasikan perencanaan program kerja, anggaran, kepegawaian ASN, urusan hukum, kerja sama internasional & regional, serta Balai Diklat',
                'foto' => null,
                'urutan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Haendra Subekti',
                'unit_kerja_id' => 'Deputi Bidang Pengkajian Keselamatan Nuklir',
                'unit_kerja_en' => 'Deputy Chairman of Nuclear Safety Assessment',
                'deskripsi' => 'Memimpin perumusan peraturan perundang-undangan (Peraturan BAPETEN), pengkajian sistem keselamatan reaktor, teknologi nuklir, dan dosimetri.',
                'foto' => null,
                'urutan' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nama',
                'unit_kerja_id' => 'Deputi Bidang Perizinan dan Inspeksi',
                'unit_kerja_en' => 'Deputy Chairman of Licensing and Inspection',
                'deskripsi' => null,
                'foto' => null,
                'urutan' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pimpinan');
    }
};

