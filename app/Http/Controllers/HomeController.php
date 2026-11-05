<?php

namespace App\Http\Controllers;

use App\Models\DafDocumentGroup;
use App\Models\Galeri;
use App\Models\Post;
use App\Models\PostKategori;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Data Slider Aktif
        $sliders = Slider::where('is_active', 1)->get();

        // 2. 6 Berita/Artikel Terbaru
        $beritaTerbaru = Post::with('kategori')->orderBy('id', 'desc')->take(6)->get();

        // 3. Daftar Kategori Berita
        $kategoriList = PostKategori::take(10)->get();

        // 4. 4 Galeri Terbaru
        $galeriList = Galeri::with('files')->orderBy('id', 'desc')->take(4)->get();

        // 5. Kelompok Dokumen
        $dokumenGroups = DafDocumentGroup::take(6)->get();

        // Kirim SEMUA data sekaligus ke view
        return view('home', compact(
            'sliders',
            'beritaTerbaru',
            'kategoriList',
            'galeriList',
            'dokumenGroups'
        ));
    }
}
