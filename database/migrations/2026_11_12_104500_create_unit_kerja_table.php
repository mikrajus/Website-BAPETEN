<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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

        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->foreignId('id_unit_kerja')->nullable()->after('nama')
                ->constrained('unit_kerja')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_unit_kerja');
        });
        Schema::dropIfExists('unit_kerja');
    }
};
