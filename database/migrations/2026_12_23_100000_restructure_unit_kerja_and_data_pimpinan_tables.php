<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Terjemahan resmi tugas unit kerja BAPETEN untuk baris Bahasa Inggris (bahasa_id = 2)
     * saat memigrasikan data unit kerja bawaan.
     *
     * @var array<string, string>
     */
    private const DEFAULT_TUGAS_EN_BY_NAMA_EN = [
        'Chairman of BAPETEN' => 'Leads the implementation of national nuclear regulatory duties and functions.',
        'Executive Secretary' => 'Coordinates work program planning, budgeting, civil servant human resources, legal affairs, and administrative support.',
        'Deputy Chairman of Licensing and Inspection' => 'Formulates and implements policies in the field of nuclear and radiation licensing and inspection.',
        'Deputy Chairman of Nuclear Safety Assessment' => 'Conducts nuclear safety assessments, regulatory drafting, and nuclear emergency preparedness.',
        'Bureau of Planning, Information, and Finance' => 'Coordinates strategic planning, budget management, and information systems.',
        'Bureau of Legal Affairs, Co-Operation, and Public Communication' => 'Drafts legal instruments, manages international cooperation, public information services (PPID), and public relations.',
        'Bureau of Organization and General Services' => 'Manages human resources, organizational governance, archives, and general administration.',
        'Directorate of Licensing of Radiation Facility and Radioactive Materials' => 'Evaluates and issues licenses for radiation facilities and radioactive materials.',
        'Directorate of Licensing of Nuclear Installation and Materials' => 'Evaluates and issues licenses for nuclear installations and nuclear materials.',
        'Directorate of Inspection of Radiation Facility and Radioactive Materials' => 'Conducts radiation safety inspections for medical and industrial facilities.',
        'Directorate of Inspection of Nuclear Installation and Materials' => 'Conducts nuclear installation inspections and nuclear safeguards verification.',
        'Directorate of Technical Support and Nuclear Emergency Preparedness' => 'Manages nuclear emergency preparedness (NDSC) and radiation detection networks (RPM / I-CoNSEP).',
        'Centre for Regulatory Assessment of RFRM' => 'Assesses regulatory systems and technologies for radiation facilities and radioactive materials.',
        'Centre for Regulatory Assessment of NIM' => 'Assesses safety of nuclear reactors, nuclear installations, and radioactive waste.',
        'Directorate of Regulation of RFRM' => 'Formulates regulatory standards for radiation facilities and radioactive materials.',
        'Directorate of Regulation of NIM' => 'Formulates regulatory standards for nuclear installations and nuclear materials.',
        'Internal Auditors' => 'Conducts internal audits on organizational performance and financial accountability.',
        'Education and Training Division' => 'Organizes education and training to develop nuclear regulatory human resource competencies.',
    ];

    public function up(): void
    {
        $this->restructureUnitKerja();
        $this->restructureDataPimpinan();
    }

    public function down(): void
    {
        $this->revertDataPimpinan();
        $this->revertUnitKerja();
    }

    private function restructureUnitKerja(): void
    {
        if (! Schema::hasTable('unit_kerja')) {
            return;
        }

        // 1. Tambahkan kolom baru bila belum ada
        Schema::table('unit_kerja', function (Blueprint $table) {
            if (! Schema::hasColumn('unit_kerja', 'kategori_id')) {
                $table->unsignedInteger('kategori_id')->default(0)->after('id');
            }
            if (! Schema::hasColumn('unit_kerja', 'bahasa_id')) {
                $table->unsignedTinyInteger('bahasa_id')->default(1)->after('kategori_id');
            }
            if (! Schema::hasColumn('unit_kerja', 'nama_unit')) {
                $table->string('nama_unit', 255)->default('')->after('bahasa_id');
            }
        });

        // 2. Migrasikan baris lama (1 baris dual-kolom -> 2 baris berbeda ID dengan kategori_id yang sama)
        if (Schema::hasColumn('unit_kerja', 'nama_id')) {
            $existingUnits = DB::table('unit_kerja')
                ->where('bahasa_id', '!=', 2)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();

            $nextKategori = 1;
            foreach ($existingUnits as $row) {
                $katId = (int) ($row->kategori_id ?: $nextKategori++);
                if ($katId >= $nextKategori) {
                    $nextKategori = $katId + 1;
                }

                $namaId = trim((string) ($row->nama_id ?? ''));
                $namaEn = trim((string) ($row->nama_en ?? ''));

                DB::table('unit_kerja')
                    ->where('id', $row->id)
                    ->update([
                        'kategori_id' => $katId,
                        'bahasa_id' => 1,
                        'nama_unit' => $namaId !== '' ? $namaId : ($namaEn !== '' ? $namaEn : 'Unit Kerja #' . $row->id),
                    ]);

                if ($namaEn !== '') {
                    $alreadyPaired = DB::table('unit_kerja')
                        ->where('kategori_id', $katId)
                        ->where('bahasa_id', 2)
                        ->exists();

                    if (! $alreadyPaired) {
                        DB::table('unit_kerja')->insert([
                            'kategori_id' => $katId,
                            'bahasa_id' => 2,
                            'nama_unit' => $namaEn,
                            'nama_id' => $namaEn,
                            'tugas' => self::DEFAULT_TUGAS_EN_BY_NAMA_EN[$namaEn] ?? null,
                            'urutan' => (int) ($row->urutan ?? 0),
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                }
            }
        }

        // 3. Hapus kolom warisan yang tidak lagi digunakan
        $columnsToDrop = array_values(array_filter(
            ['kode', 'nama_id', 'nama_en', 'induk'],
            fn (string $col): bool => Schema::hasColumn('unit_kerja', $col)
        ));

        if (! empty($columnsToDrop)) {
            Schema::table('unit_kerja', function (Blueprint $table) use ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            });
        }

        // 4. Tambahkan indeks pencarian & pengurutan
        Schema::table('unit_kerja', function (Blueprint $table) {
            if (! $this->hasIndex('unit_kerja', 'idx_unit_kerja_kategori_bahasa')) {
                $table->index(['kategori_id', 'bahasa_id'], 'idx_unit_kerja_kategori_bahasa');
            }
            if (! $this->hasIndex('unit_kerja', 'idx_unit_kerja_bahasa_urutan')) {
                $table->index(['bahasa_id', 'urutan'], 'idx_unit_kerja_bahasa_urutan');
            }
        });
    }

    private function restructureDataPimpinan(): void
    {
        if (! Schema::hasTable('data_pimpinan')) {
            return;
        }

        // 1. Tambahkan kolom kategori_id dan nama_pimpinan bila belum ada
        Schema::table('data_pimpinan', function (Blueprint $table) {
            if (! Schema::hasColumn('data_pimpinan', 'kategori_id')) {
                $table->unsignedInteger('kategori_id')->default(0)->after('id');
            }
            if (! Schema::hasColumn('data_pimpinan', 'nama_pimpinan')) {
                $table->string('nama_pimpinan', 255)->default('')->after('kategori_id');
            }
        });

        // 2. Selaraskan data dari kolom lama sebelum kolom lama dihapus
        $hasOldNama = Schema::hasColumn('data_pimpinan', 'nama');
        $hasOldIdUnitKerja = Schema::hasColumn('data_pimpinan', 'id_unit_kerja');
        $hasOldUnitText = Schema::hasColumn('data_pimpinan', 'unit_kerja_id');

        if ($hasOldNama || $hasOldIdUnitKerja) {
            $unitById = DB::table('unit_kerja')->get()->keyBy('id');
            $unitByNameId = DB::table('unit_kerja')
                ->where('bahasa_id', 1)
                ->pluck('id', 'nama_unit');

            foreach (DB::table('data_pimpinan')->orderBy('id')->get() as $row) {
                $fkUnitId = $hasOldIdUnitKerja ? ($row->id_unit_kerja ?? null) : null;

                if ($fkUnitId === null && $hasOldUnitText && is_string($row->unit_kerja_id) && ! is_numeric($row->unit_kerja_id)) {
                    $fkUnitId = $unitByNameId[$row->unit_kerja_id] ?? null;
                }

                $unitRow = $fkUnitId !== null ? ($unitById->get($fkUnitId) ?? null) : null;
                $katId = (int) ($unitRow->kategori_id ?? ($row->kategori_id ?: $row->id));
                $namaPimpinan = $hasOldNama
                    ? trim((string) ($row->nama ?? ''))
                    : trim((string) ($row->nama_pimpinan ?? ''));

                $updates = [
                    'kategori_id' => $katId,
                    'nama_pimpinan' => $namaPimpinan,
                ];
                if ($hasOldIdUnitKerja && $fkUnitId !== null) {
                    $updates['id_unit_kerja'] = (int) $fkUnitId;
                }

                DB::table('data_pimpinan')->where('id', $row->id)->update($updates);
            }
        }

        // 3. Jika masih ada kolom varchar `unit_kerja_id` lama & kolom FK `id_unit_kerja`, rapikan menjadi FK `unit_kerja_id`
        if ($hasOldIdUnitKerja) {
            if ($this->hasForeignKey('data_pimpinan', 'data_pimpinan_id_unit_kerja_foreign')) {
                Schema::table('data_pimpinan', function (Blueprint $table) {
                    $table->dropForeign('data_pimpinan_id_unit_kerja_foreign');
                });
            }

            $legacyCols = array_values(array_filter(
                ['nama', 'unit_kerja_id', 'unit_kerja_en', 'deskripsi'],
                fn (string $col): bool => Schema::hasColumn('data_pimpinan', $col)
            ));

            if (! empty($legacyCols)) {
                Schema::table('data_pimpinan', function (Blueprint $table) use ($legacyCols) {
                    $table->dropColumn($legacyCols);
                });
            }

            DB::statement('ALTER TABLE `data_pimpinan` CHANGE `id_unit_kerja` `unit_kerja_id` BIGINT UNSIGNED NULL AFTER `nama_pimpinan`');

            Schema::table('data_pimpinan', function (Blueprint $table) {
                $table->foreign('unit_kerja_id', 'data_pimpinan_unit_kerja_id_foreign')
                    ->references('id')
                    ->on('unit_kerja')
                    ->nullOnDelete();
            });
        }

        Schema::table('data_pimpinan', function (Blueprint $table) {
            if (! $this->hasIndex('data_pimpinan', 'idx_data_pimpinan_kategori_urutan')) {
                $table->index(['kategori_id', 'urutan'], 'idx_data_pimpinan_kategori_urutan');
            }
        });
    }

    private function revertDataPimpinan(): void
    {
        if (! Schema::hasTable('data_pimpinan')) {
            return;
        }

        if ($this->hasIndex('data_pimpinan', 'idx_data_pimpinan_kategori_urutan')) {
            Schema::table('data_pimpinan', function (Blueprint $table) {
                $table->dropIndex('idx_data_pimpinan_kategori_urutan');
            });
        }

        if ($this->hasForeignKey('data_pimpinan', 'data_pimpinan_unit_kerja_id_foreign')) {
            Schema::table('data_pimpinan', function (Blueprint $table) {
                $table->dropForeign('data_pimpinan_unit_kerja_id_foreign');
            });
        }

        if (Schema::hasColumn('data_pimpinan', 'unit_kerja_id') && ! Schema::hasColumn('data_pimpinan', 'id_unit_kerja')) {
            DB::statement('ALTER TABLE `data_pimpinan` CHANGE `unit_kerja_id` `id_unit_kerja` BIGINT UNSIGNED NULL');
        }

        Schema::table('data_pimpinan', function (Blueprint $table) {
            if (! Schema::hasColumn('data_pimpinan', 'nama')) {
                $table->string('nama')->default('')->after('id');
            }
            if (! Schema::hasColumn('data_pimpinan', 'unit_kerja_id')) {
                $table->string('unit_kerja_id')->default('')->after('id_unit_kerja');
            }
            if (! Schema::hasColumn('data_pimpinan', 'unit_kerja_en')) {
                $table->string('unit_kerja_en')->nullable()->after('unit_kerja_id');
            }
            if (! Schema::hasColumn('data_pimpinan', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('unit_kerja_en');
            }
        });

        DB::table('data_pimpinan')->update([
            'nama' => DB::raw('`nama_pimpinan`'),
        ]);

        // Hapus baris pimpinan yang menunjuk ke unit bahasa Inggris sebelum baris unit bahasa Inggris digabung kembali
        $enUnitIds = DB::table('unit_kerja')->where('bahasa_id', 2)->pluck('id')->all();
        if (! empty($enUnitIds)) {
            DB::table('data_pimpinan')->whereIn('id_unit_kerja', $enUnitIds)->delete();
        }

        Schema::table('data_pimpinan', function (Blueprint $table) {
            $table->dropColumn(['kategori_id', 'nama_pimpinan']);
            $table->foreign('id_unit_kerja', 'data_pimpinan_id_unit_kerja_foreign')
                ->references('id')
                ->on('unit_kerja')
                ->nullOnDelete();
        });
    }

    private function revertUnitKerja(): void
    {
        if (! Schema::hasTable('unit_kerja')) {
            return;
        }

        Schema::table('unit_kerja', function (Blueprint $table) {
            if ($this->hasIndex('unit_kerja', 'idx_unit_kerja_kategori_bahasa')) {
                $table->dropIndex('idx_unit_kerja_kategori_bahasa');
            }
            if ($this->hasIndex('unit_kerja', 'idx_unit_kerja_bahasa_urutan')) {
                $table->dropIndex('idx_unit_kerja_bahasa_urutan');
            }
            if (! Schema::hasColumn('unit_kerja', 'kode')) {
                $table->string('kode', 60)->nullable()->after('id');
            }
            if (! Schema::hasColumn('unit_kerja', 'nama_id')) {
                $table->string('nama_id')->default('')->after('kode');
            }
            if (! Schema::hasColumn('unit_kerja', 'nama_en')) {
                $table->string('nama_en')->nullable()->after('nama_id');
            }
            if (! Schema::hasColumn('unit_kerja', 'induk')) {
                $table->string('induk')->nullable()->after('nama_en');
            }
        });

        $enByKat = DB::table('unit_kerja')
            ->where('bahasa_id', 2)
            ->pluck('nama_unit', 'kategori_id');

        foreach (DB::table('unit_kerja')->where('bahasa_id', 1)->get() as $idRow) {
            DB::table('unit_kerja')->where('id', $idRow->id)->update([
                'nama_id' => $idRow->nama_unit,
                'nama_en' => $enByKat[$idRow->kategori_id] ?? null,
            ]);
        }

        DB::table('unit_kerja')->where('bahasa_id', 2)->delete();

        Schema::table('unit_kerja', function (Blueprint $table) {
            $table->dropColumn(['kategori_id', 'bahasa_id', 'nama_unit']);
        });
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        return ! empty(DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]));
    }

    private function hasForeignKey(string $table, string $constraintName): bool
    {
        $dbName = DB::getDatabaseName();
        $rows = DB::select(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = "FOREIGN KEY"',
            [$dbName, $table, $constraintName]
        );

        return ! empty($rows);
    }
};
