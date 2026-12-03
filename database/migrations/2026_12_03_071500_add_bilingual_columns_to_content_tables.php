<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('post', function (Blueprint $table) {
            if (! Schema::hasColumn('post', 'judul_en')) {
                $table->string('judul_en', 255)->nullable()->after('judul');
            }
            if (! Schema::hasColumn('post', 'abstrak_en')) {
                $table->text('abstrak_en')->nullable()->after('abstrak');
            }
            if (! Schema::hasColumn('post', 'konten_en')) {
                $table->longText('konten_en')->nullable()->after('konten');
            }
        });

        Schema::table('slider', function (Blueprint $table) {
            if (! Schema::hasColumn('slider', 'title_en')) {
                $table->string('title_en', 255)->nullable()->after('title');
            }
            if (! Schema::hasColumn('slider', 'description_en')) {
                $table->text('description_en')->nullable()->after('description');
            }
        });

        Schema::table('menu', function (Blueprint $table) {
            if (! Schema::hasColumn('menu', 'content_en')) {
                $table->longText('content_en')->nullable()->after('content');
            }
        });

        Schema::table('post_kategori', function (Blueprint $table) {
            if (! Schema::hasColumn('post_kategori', 'nama_kategori_en')) {
                $table->string('nama_kategori_en', 255)->nullable()->after('nama_kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::table('post', function (Blueprint $table) {
            foreach (['judul_en', 'abstrak_en', 'konten_en'] as $col) {
                if (Schema::hasColumn('post', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('slider', function (Blueprint $table) {
            foreach (['title_en', 'description_en'] as $col) {
                if (Schema::hasColumn('slider', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('menu', function (Blueprint $table) {
            if (Schema::hasColumn('menu', 'content_en')) {
                $table->dropColumn('content_en');
            }
        });

        Schema::table('post_kategori', function (Blueprint $table) {
            if (Schema::hasColumn('post_kategori', 'nama_kategori_en')) {
                $table->dropColumn('nama_kategori_en');
            }
        });
    }
};
