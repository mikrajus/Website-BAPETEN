<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Kategori berita, termasuk kategori penampung buat berita tanpa kategori.
class PostKategoriController extends Controller
{
    private const DAFTAR_PER_PAGE = [10, 25, 50, 100];

    /** Urutan berita di halaman detail kategori. */
    private const BERITA_SORT = [
        'terbaru' => 'Terbaru',
        'tayang' => 'Tanggal tayang',
        'judul' => 'Judul (A-Z)',
        'dilihat' => 'Paling banyak dibaca',
    ];

    public function index(Request $request)
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => (string) $request->query('status', 'semua'),
        ];
        $perPage = in_array((int) $request->query('per_page'), self::DAFTAR_PER_PAGE, true)
            ? (int) $request->query('per_page')
            : 25;

        $kategoris = $this->daftarKategori($filters['q'], $filters['status'])
            ->paginate($perPage)
            ->appends(array_filter([
                'q' => $filters['q'],
                'status' => $filters['status'] !== 'semua' ? $filters['status'] : '',
                'per_page' => $perPage !== 25 ? $perPage : '',
            ]));

        $totalAktif = PostKategori::where('is_active', '1')->count();
        $totalKategori = PostKategori::count();

        return view('admin.post-kategori.index', [
            'kategoris' => $kategoris,
            'filters' => $filters,
            'perPage' => $perPage,
            'perPages' => self::DAFTAR_PER_PAGE,
            'statistik' => [
                'total' => $totalKategori,
                'aktif' => $totalAktif,
                'nonaktif' => $totalKategori - $totalAktif,
                'kosong' => PostKategori::whereNotIn('id', Post::query()->select('kategori_id')->distinct())->count(),
                'totalBerita' => Post::count(),
            ],
            'adaFilter' => $filters['q'] !== '' || $filters['status'] !== 'semua',
        ]);
    }

    public function create()
    {
        return view('admin.post-kategori.create');
    }

    public function store(Request $request)
    {
        PostKategori::create($this->validateRequest($request));
        \App\Services\Portal\HeaderNavigationService::clearCache();

        return redirect()->route('admin.post-kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Request $request, int $id)
    {
        $kategori = PostKategori::findOrFail($id);

        $status = (string) $request->query('status', 'semua');
        $sort = array_key_exists($request->query('sort'), self::BERITA_SORT) ? (string) $request->query('sort') : 'terbaru';

        // Nilai sesuai isi tabel post_status: 1 publish, 2 draft, 3 close, 4 deleted.
        $beritas = Post::with(['status'])
            ->where('kategori_id', $id)
            ->when($status === 'publish', fn ($query) => $query->where('status_id', 1))
            ->when($status === 'draft', fn ($query) => $query->where('status_id', 2))
            ->when($status === 'close', fn ($query) => $query->where('status_id', 3))
            ->when($status === 'deleted', fn ($query) => $query->where('status_id', 4))
            ->when($sort === 'tayang', fn ($query) => $query->orderByDesc('tgl_tayang')->orderByDesc('id'))
            ->when($sort === 'judul', fn ($query) => $query->orderBy('judul')->orderByDesc('id'))
            ->when($sort === 'dilihat', fn ($query) => $query->orderByDesc('lihat')->orderByDesc('id'))
            ->when($sort === 'terbaru', fn ($query) => $query->orderByDesc('id'))
            ->paginate(20)
            ->appends(array_filter(['status' => $status !== 'semua' ? $status : '', 'sort' => $sort !== 'terbaru' ? $sort : '']));

        return view('admin.post-kategori.show', [
            'kategori' => $kategori,
            'beritas' => $beritas,
            'status' => $status,
            'sort' => $sort,
            'sorts' => self::BERITA_SORT,
            'total' => Post::where('kategori_id', $id)->count(),
            'jumlahAktif' => Post::where('kategori_id', $id)->where('status_id', 1)->count(),
        ]);
    }

    public function edit(int $id)
    {
        $kategori = PostKategori::findOrFail($id);
        $kategori->setAttribute('jumlah_berita', Post::where('kategori_id', $id)->count());

        return view('admin.post-kategori.edit', compact('kategori'));
    }

    public function update(Request $request, int $id)
    {
        $kategori = PostKategori::findOrFail($id);
        $kategori->update($this->validateRequest($request, $id));
        \App\Services\Portal\HeaderNavigationService::clearCache();

        return redirect()->route('admin.post-kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /** Aktif/nonaktif kategori tanpa harus membuka form edit. */
    public function toggle(int $id)
    {
        $kategori = PostKategori::findOrFail($id);
        $newState = (string) $kategori->is_active === '1' ? '0' : '1';
        $kategori->update(['is_active' => $newState]);
        \App\Services\Portal\HeaderNavigationService::clearCache();

        $statusLabel = $newState === '1' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', 'Kategori "'.$kategori->nama_kategori.'" berhasil '.$statusLabel.'.');
    }

    public function destroy(int $id)
    {
        $kategori = PostKategori::findOrFail($id);

        // Kategori penampung tidak boleh dihapus: ia menjadi tujuan pemindahan
        // berita dari kategori lain yang dihapus.
        $penampung = PostKategori::penampung();

        if ((int) $kategori->id === (int) $penampung->id) {
            return back()->with('error', 'Kategori "'.PostKategori::PENAMPUNG.'" adalah penampung default, '
                .'jadi tidak dapat dihapus.');
        }

        // Pindahkan seluruh berita ke kategori penampung sebelum menghapus.
        // Query builder dipakai agar `updated_at` berita tidak ikut berubah.
        $jumlahBerita = DB::table('post')->where('kategori_id', $id)->update(['kategori_id' => $penampung->id]);
        $nama = $kategori->nama_kategori;

        $kategori->delete();

        $pesan = 'Kategori "'.$nama.'" berhasil dihapus.';
        if ($jumlahBerita > 0) {
            $pesan .= ' '.number_format($jumlahBerita).' berita dipindahkan ke "'.PostKategori::PENAMPUNG.'".';
        }

        return redirect()->route('admin.post-kategori.index')->with('success', $pesan);
    }

    /**
     * Daftar kategori lengkap dengan jumlah berita, plus pencarian/filter.
     * Selalu diurutkan berdasarkan id (ascending).
     */
    private function daftarKategori(string $q, string $status)
    {
        $query = PostKategori::query()
            ->leftJoin('post', 'post.kategori_id', '=', 'post_kategori.id')
            ->select('post_kategori.*')
            ->selectRaw('COUNT(post.id) as total_berita')
            ->groupBy('post_kategori.id', 'post_kategori.nama_kategori', 'post_kategori.nama_kategori_en', 'post_kategori.is_active')
            ->orderBy('post_kategori.id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('post_kategori.nama_kategori', 'like', '%'.$q.'%')
                    ->orWhere('post_kategori.nama_kategori_en', 'like', '%'.$q.'%');
            });
        }

        match ($status) {
            'aktif' => $query->where('post_kategori.is_active', '1'),
            'nonaktif' => $query->where('post_kategori.is_active', '0'),
            'kosong' => $query->havingRaw('COUNT(post.id) = 0'),
            'terpakai' => $query->havingRaw('COUNT(post.id) > 0'),
            default => null,
        };

        return $query;
    }

    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama_kategori' => [
                'required', 'string', 'max:32',
                Rule::unique('post_kategori', 'nama_kategori')->ignore($ignoreId),
            ],
            'nama_kategori_en' => ['nullable', 'string', 'max:128'],
            'is_active' => ['nullable', 'in:0,1'],
        ]);
    }
}
