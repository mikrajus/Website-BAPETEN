<?php

namespace App\Http\Controllers\Admin\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait UploadsMedia
{
    /**
     * Simpan file upload ke public/uploads/<subdir>.
     * Mengembalikan path relatif untuk disimpan ke database (contoh: thumb/xxx.jpg).
     */
    protected function storeMediaUpload(UploadedFile $file, string $subdir, string $prefix = ''): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'bin'));
        $name = $prefix.date('Y-m-d_His').'_'.Str::lower(Str::random(4)).'.'.$ext;
        $tujuan = public_path('uploads/'.$subdir);
        if (! is_dir($tujuan)) {
            @mkdir($tujuan, 0775, true);
        }
        $file->move($tujuan, $name);

        return $subdir.'/'.$name;
    }

    /**
     * Hapus file dari public/uploads/<path_relatif_dari_db>.
     */
    protected function deleteMedia($path): void
    {
        if (is_string($path) && $path !== '') {
            $full = public_path('uploads/'.$path);
            if (is_file($full)) {
                unlink($full);
            }
        }
    }
}
