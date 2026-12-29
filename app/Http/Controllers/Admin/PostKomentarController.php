<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostKomentar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Komentar berita: daftar, tampil per berita, edit, balas, hapus.
class PostKomentarController extends Controller
{
    /**
     * Jumlah komentar yang ditampilkan per berita pada halaman ringkasan.
     * Satu berita bisa punya ratusan komentar, jadi sisanya dibiarkan
     * di halaman per berita (lihat PostKomentarController::berita).
     */
    private const PER_GRUP = 10;

    /** Jumlah komentar per halaman pada halaman per berita. */
    private const PER_HALAMAN = 50;

    /**
     * Daftar komentar dikelompokkan per berita: satu grup = satu berita.
     * Paginasi dan batas "PER_GRUP" dihitung per berita, bukan per komentar.
     */
    public function index(Request $request)
    {
        // post_id dipaksa jadi integer; kalau dikirim sebagai array, diabaikan (bukan jadi 1).
        $postId = $request->query('post_id');
        $postId = is_scalar($postId) ? (int) $postId : 0;
        $q = trim((string) $request->query('q', ''));

        $cocok = $this->query($q, $postId);

        $beritas = $cocok
            ->select('post_id')
            ->selectRaw('count(*) as jml_komentar')
            ->selectRaw('max(id) as id_terakhir')
            ->groupBy('post_id')
            ->orderByDesc('id_terakhir')
            ->paginate(10)
            ->appends($this->queryString($request, $q, $postId));

        $ids = $beritas->pluck('post_id');

        // Hanya ambil maksimal PER_GRUP komentar terbaru per berita, memakai row_number()
        // supaya tetap satu query dan tidak memuat ratusan baris per berita.
        // Subquery memakai query() yang sama, jadi pencarian tidak berbeda.
        // post dan kategori dimuat sekaligus supaya tidak terjadi N+1 query.
        $komentars = PostKomentar::with('post.kategori')
            ->whereIn('id', function ($b) use ($ids, $q) {
                $b->fromSub(
                    $this->query($q)
                        ->whereIn('post_id', $ids)
                        ->reorder()
                        ->toBase()
                        ->select('id', 'post_id')
                        ->selectRaw('row_number() over (partition by post_id order by id desc) as rn'),
                    'batas'
                )
                    ->where('batas.rn', '<=', self::PER_GRUP)
                    ->select('batas.id');
            })
            ->orderBy('post_id')
            ->orderBy('id')
            ->get()
            ->groupBy('post_id');

        $jumlah = $ids->isEmpty() ? null : DB::table('post_komentar')
            ->select('post_id')
            ->selectRaw('count(*) as total')
            ->selectRaw("sum(approved = '0') as pending")
            ->selectRaw("sum(approved = '1') as disetujui")
            ->selectRaw("sum(konten is null or konten = '') as kosong")
            ->whereIn('post_id', $ids)
            ->groupBy('post_id')
            ->get()
            ->keyBy('post_id');

        // Jumlah balasan untuk tiap komentar yang tampil, supaya kolom
        // "Total Balasan" tidak perlu query per komentar.
        $idKomentar = $komentars->flatten()->pluck('id');

        $balasan = $idKomentar->isEmpty() ? collect() : DB::table('post_komentar')
            ->select('parent')
            ->selectRaw('count(*) as n')
            ->whereIn('parent', $idKomentar)
            ->groupBy('parent')
            ->pluck('n', 'parent');

        // Daftar id berita pada halaman ini; grup tanpa komentar yang cocok dibuang
        // supaya tabel tidak pernah punya baris kosong.
        $daftarPost = $beritas->getCollection()->map(fn ($baris) => (int) $baris->post_id);

        return view('admin.post-komentar.index', [
            'beritas' => $beritas,
            'grup' => $daftarPost->filter(fn ($id) => $komentars->has($id))->values(),
            'komentars' => $komentars,
            'jumlah' => $jumlah,
            'balasan' => $balasan,
            'perGrup' => self::PER_GRUP,
            'postId' => $postId,
            'postKomentar' => $postId > 0 ? Post::find($postId) : null,
            'q' => $q,
            'statistik' => $this->statistik(),
        ]);
    }

    /**
     * Semua komentar milik satu berita, dipaginasi per komentar.
     * Halaman ini yang dipakai tombol "Kelola N komentar lainnya" pada tiap grup.
     */
    public function berita(Request $request, int $post)
    {
        $postModel = Post::with('kategori')->findOrFail($post);
        $q = trim((string) $request->query('q', ''));

        $komentars = $this->query($q, $post)
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(self::PER_HALAMAN)
            ->appends(array_filter([
                'q' => $q,
            ], fn ($v) => $v !== ''));

        $semua = PostKomentar::where('post_id', $post);

        return view('admin.post-komentar.berita', [
            'post' => $postModel,
            'komentars' => $komentars,
            'q' => $q,
            'statistik' => [
                'total' => (clone $semua)->count(),
                'pending' => (clone $semua)->where('approved', '0')->count(),
                'disetujui' => (clone $semua)->where('approved', '1')->count(),
                'kosong' => (clone $semua)->where(fn ($w) => $w->whereNull('konten')->orWhere('konten', ''))->count(),
            ],
        ]);
    }

    public function show(int $id)
    {
        $komentar = PostKomentar::with('post')->findOrFail($id);

        return view('admin.post-komentar.show', compact('komentar'));
    }

    public function edit(int $id)
    {
        $komentar = PostKomentar::with('post')->findOrFail($id);

        return view('admin.post-komentar.edit', compact('komentar'));
    }

    public function update(Request $request, int $id)
    {
        $komentar = PostKomentar::findOrFail($id);

        $data = $request->validate([
            'author' => ['required', 'string', 'max:64'],
            'author_email' => ['nullable', 'email', 'max:64'],
            'konten' => ['required', 'string'],
        ]);

        $komentar->update([
            'author' => trim($data['author']),
            'author_email' => trim($data['author_email'] ?? ''),
            'konten' => $data['konten'],
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * GET = form balasan; POST = simpan balasan.
     * Balasan disimpan mengikuti pola database sebelumnya: baris baru di
     * post_komentar dengan parent = id komentar yang dibalas, penulis memakai
     * akun admin yang sedang masuk, dan langsung berstatus disetujui.
     */
    public function balas(Request $request, int $id)
    {
        $induk = PostKomentar::with('post')->findOrFail($id);

        if ($request->isMethod('POST')) {
            $data = $request->validate([
                'konten' => ['required', 'string'],
            ]);

            $user = $request->user();
            PostKomentar::create([
                'post_id' => $induk->post_id,
                'parent' => $induk->id,
                'approved' => '1',
                'author' => $user?->username ?? 'helpdesk',
                'author_email' => $user?->email ?? (string) config('portal.contact.helpdesk_email', 'helpdesk@bapeten.go.id'),
                'user_id' => $user?->id,
                'konten' => $data['konten'],
                'author_ip' => $request->ip(),
                'browser' => mb_substr((string) $request->userAgent(), 0, 128),
                'created_at' => now(),
            ]);

            return redirect()
                ->route('admin.post-komentar.berita', $induk->post_id)
                ->with('success', 'Balasan berhasil dikirim.');
        }

        return view('admin.post-komentar.balas', compact('induk'));
    }

    public function destroy(int $id)
    {
        PostKomentar::findOrFail($id)->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    /**
     * Query dasar komentar dengan pencarian.
     * Pencarian juga menyentuh judul berita, supaya moderator bisa mencari
     * lewat judul walaupun tidak ingat nama pengirimnya.
     */
    private function query(string $q, int $postId = 0): Builder
    {
        return PostKomentar::query()
            ->when($postId > 0, fn ($query) => $query->where('post_id', $postId))
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.$q.'%';
                $query->where(function (Builder $dalam) use ($like, $q) {
                    $dalam->where('konten', 'like', $like)
                        ->orWhere('author', 'like', $like)
                        ->orWhere('author_email', 'like', $like)
                        ->orWhereHas('post', fn ($p) => $p->where('judul', 'like', $like));

                    // pencarian angka juga dicoba sebagai nomor komentar
                    if (ctype_digit($q)) {
                        $dalam->orWhere('id', (int) $q);
                    }
                });
            });
    }

    /** @return array<string, string> */
    private function queryString(Request $request, string $q, int $postId): array
    {
        return array_filter([
            'q' => $q,
            'post_id' => $postId > 0 ? $postId : '',
        ], fn ($v) => $v !== '' && $v !== null);
    }

    /** Seluruh angka statistik diambil dalam satu query agar halaman tidak berat. */
    private function statistik(): array
    {
        $row = PostKomentar::selectRaw(<<<'SQL'
            count(*) as total,
            count(distinct post_id) as berita,
            sum(approved = '0') as pending,
            sum(approved = '1') as disetujui,
            sum(konten is null or konten = '') as kosong
            SQL)->first();

        return [
            'total' => (int) $row->total,
            'berita' => (int) $row->berita,
            'pending' => (int) $row->pending,
            'disetujui' => (int) $row->disetujui,
            'kosong' => (int) $row->kosong,
        ];
    }
}
