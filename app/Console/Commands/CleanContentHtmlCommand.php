<?php

namespace App\Console\Commands;

use App\Support\Html;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanContentHtmlCommand extends Command
{
    protected $signature = 'content:clean-html
        {--apply : Simpan perubahan ke database (tanpa flag ini hanya simulasi)}
        {--backup : Buat tabel cadangan post_content_backup sebelum ditulis}
        {--chunk=500 : Jumlah baris per batch}';

    protected $description = 'Normalisasi HTML hasil impor pada konten berita/komentar agar tidak ada tag HTML liar yang tampil mentah.';

    /**
     * Kolom yang isinya dirapikan.
     *
     * Kolom "plain" diubah menjadi teks polos, kolom "html" disanitasi
     * menjadi HTML valid (mis. <li> yatim dibungkus <ul>).
     *
     * @var array<string, array<int, string>>
     */
    private const TARGETS = [
        'post' => [
            'judul' => 'plain',
            'abstrak' => 'plain',
            'konten' => 'html',
        ],
        'post_komentar' => [
            'konten' => 'plain',
        ],
        'menu' => [
            'content' => 'html',
        ],
    ];

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $chunk = max(1, (int) $this->option('chunk'));

        $this->components->info($apply
            ? 'Mode: SIMPAN ke database.'
            : 'Mode: simulasi (tidak ada data yang diubah). Jalankan dengan --apply untuk menyimpan.');

        $totalChanged = 0;

        foreach (self::TARGETS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                $this->components->warn("Tabel {$table} tidak ada, dilewati.");

                continue;
            }

            $changed = $this->cleanTable($table, $columns, $chunk, $apply);
            $totalChanged += $changed;

            $this->newLine();
        }

        $this->components->info($apply
            ? "Selesai. {$totalChanged} baris diperbarui."
            : "Selesai simulasi. {$totalChanged} baris akan diperbarui.");

        return self::SUCCESS;
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function cleanTable(string $table, array $columns, int $chunk, bool $apply): int
    {
        $available = array_keys(array_filter(
            $columns,
            fn (string $mode, string $column): bool => Schema::hasColumn($table, $column),
            ARRAY_FILTER_USE_BOTH,
        ));

        if ($available === []) {
            return 0;
        }

        if ($apply && $this->option('backup')) {
            $this->backup($table);
        }

        $changed = 0;
        $lastId = 0;

        do {
            $rows = DB::table($table)
                ->where('id', '>', $lastId)
                ->orderBy('id')
                ->limit($chunk)
                ->get();

            if ($rows->isEmpty()) {
                break;
            }

            foreach ($rows as $row) {
                $updates = [];

                foreach ($available as $column) {
                    $current = $row->{$column};

                    if (! is_string($current) || trim($current) === '') {
                        continue;
                    }

                    $cleaned = $columns[$column] === 'html'
                        ? Html::clean($current)
                        : Html::plain($current);

                    if ($cleaned !== $current) {
                        $updates[$column] = $cleaned;
                    }
                }

                if ($updates === []) {
                    continue;
                }

                $changed++;

                if ($apply) {
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }

            $lastId = $rows->last()->id;
            $this->components->twoColumnDetail($table, "sampai id {$lastId}");
        } while (count($rows) === $chunk);

        return $changed;
    }

    private function backup(string $table): void
    {
        $target = 'content_backup_'.$table;

        if (Schema::hasTable($target)) {
            $this->components->warn("Tabel cadangan {$target} sudah ada, tidak ditimpa.");

            return;
        }

        $columns = Schema::getColumnListing($table);
        $quoted = implode(', ', array_map(fn (string $c): string => "`{$c}`", $columns));

        DB::statement("CREATE TABLE `{$target}` AS SELECT {$quoted} FROM `{$table}`");

        $this->components->info("Cadangan dibuat: {$target}");
    }
}
