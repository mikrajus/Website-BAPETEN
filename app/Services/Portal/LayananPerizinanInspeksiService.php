<?php

namespace App\Services\Portal;

/**
 * Menyediakan data konten terstruktur untuk menu Perizinan (FRZR & IBN)
 * dan menu Inspeksi (FRZR & IBN) pada halaman Layanan Publik (/layanan-publik).
 */
class LayananPerizinanInspeksiService
{
    /**
     * Konten sub-tab Perizinan Fasilitas Radiasi dan Zat Radioaktif (FRZR).
     */
    public function perizinanFrzr(): array
    {
        return (array) __('portal.layanan.frzr');
    }

    /**
     * Konten sub-tab Perizinan Instalasi dan Bahan Nuklir (IBN).
     */
    public function perizinanIbn(): array
    {
        return (array) __('portal.layanan.ibn');
    }

    /**
     * Daftar 5 tahapan proses perizinan daring BALIS 2.5.
     */
    public function tahapanBalis(): array
    {
        return (array) __('portal.layanan.tahapan_balis');
    }

    /**
     * Daftar regulasi dasar hukum perizinan ketenaganukliran.
     */
    public function dasarHukum(): array
    {
        return (array) __('portal.layanan.dasar_hukum');
    }

    /**
     * Konten menu Inspeksi (sub-tab FRZR, sub-tab IBN, dan kartu Transparansi).
     */
    public function inspeksi(): array
    {
        return (array) __('portal.layanan.inspeksi');
    }
}

