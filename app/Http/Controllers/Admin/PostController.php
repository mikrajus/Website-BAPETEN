<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Menu;
use App\Models\Post;
use App\Models\PostKategori;
use App\Models\PostStatus;
use App\Models\PostTipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// CRUD berita beserta unggahan gambar untuk isi artikelnya.
class PostController extends Controller
{
    use UploadsMedia;

    /** Urutan yang tersedia pada daftar berita */
    private const DAFTAR_SORT = [
        'terbaru' => 'Terbaru dibuat',
        'tayang' => 'Tanggal tayang',
        'judul' => 'Judul (A-Z)',
        'dilihat' => 'Paling banyak dibaca',
    ];

    /** Jumlah data per halaman yang dapat dipilih */
    private const DAFTAR_PER_PAGE = [15, 30, 50, 100];

    public function index(Request $request)
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'kategori_id' => (string) $request->query('kategori_id', ''),
            'status_id' => (string) $request->query('status_id', ''),
        ];

        $sort = (string) $request->query('sort', 'terbaru');
        if (! array_key_exists($sort, self::DAFTAR_SORT)) {
            $sort = 'terbaru';
        }

        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, self::DAFTAR_PER_PAGE, true)) {
            $perPage = 15;
        }

        $posts = Post::with(['kategori', 'status', 'tipe'])
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $like = '%'.$filters['q'].'%';

                $query->where(function ($query) use ($like) {
                    $query->where('judul', 'like', $like)
                        ->orWhere('abstrak', 'like', $like)
                        ->orWhere('konten', 'like', $like)
                        ->orWhere('sumber', 'like', $like)
                        ->orWhere('url', 'like', $like);
                });
            })
            ->when($filters['kategori_id'] !== '', fn ($query) => $query->where('kategori_id', $filters['kategori_id']))
            ->when($filters['status_id'] !== '', fn ($query) => $query->where('status_id', $filters['status_id']))
            ->when($sort === 'tayang', fn ($query) => $query->orderByDesc('tgl_tayang'))
            ->when($sort === 'judul', fn ($query) => $query->orderBy('judul'))
            ->when($sort === 'dilihat', fn ($query) => $query->orderByDesc('lihat'))
            ->orderByDesc('id')
            ->paginate($perPage);

        // Pertahankan filter & pilihan lain di setiap link paginasi.
        $posts->appends(array_filter([
            'q' => $filters['q'],
            'kategori_id' => $filters['kategori_id'],
            'status_id' => $filters['status_id'],
            'sort' => $sort === 'terbaru' ? '' : $sort,
            'per_page' => $perPage === 15 ? '' : (string) $perPage,
        ], fn ($value) => $value !== ''));

        return view('admin.posts.index', [
            'posts' => $posts,
            'filters' => $filters,
            'sort' => $sort,
            'perPage' => $perPage,
            'sorts' => self::DAFTAR_SORT,
            'perPages' => self::DAFTAR_PER_PAGE,
            'kategoris' => PostKategori::orderBy('nama_kategori')->get(['id', 'nama_kategori']),
            'statuses' => PostStatus::orderBy('id')->get(['id', 'nama_status']),
            'adaFilter' => $filters['q'] !== '' || $filters['kategori_id'] !== '' || $filters['status_id'] !== '',
        ]);
    }

    public function create()
    {
        return view('admin.posts.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->storeMediaUpload($request->file('thumbnail'), 'thumb', 'small_thumb_');
        }

        if ($request->hasFile('image_news')) {
            $data['image_news'] = $this->storeMediaUpload($request->file('image_news'), 'image-news', 'news_');
        }

        $data['url'] = $this->makeSlug($data['url'] ?? null, $data['judul']);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();
        $data['lihat'] = 0;

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $post = Post::with(['kategori', 'status', 'tipe', 'galeri', 'menu', 'penulis', 'editor'])
            ->withCount('komentars')
            ->findOrFail($id);

        return view('admin.posts.show', compact('post'));
    }

    /**
     * Unggah media dari editor (gambar / berkas) via AJAX.
     * Mengembalikan JSON {url, path, nama}.
     */
    public function uploadMedia(Request $request)
    {
        $jenis = (string) $request->input('jenis', 'gambar');

        if ($jenis === 'berkas') {
            $request->validate([
                'file' => ['required', 'file', 'max:20480',
                    'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,rar,7z,odt,ods,odp'],
            ]);
        } else {
            $request->validate([
                'file' => ['required', 'file', 'max:10240',
                    'mimes:jpg,jpeg,png,gif,webp,bmp'],
            ]);
        }

        $file = $request->file('file');
        $path = $this->storeMediaUpload($file, 'konten', 'ed_');

        return response()->json([
            'url' => url('uploads/'.$path),
            'path' => $path,
            'nama' => $file->getClientOriginalName(),
        ]);
    }

    public function edit(int $id)
    {
        $post = Post::findOrFail($id);

        return view('admin.posts.edit', array_merge($this->formOptions(), compact('post')));
    }

    public function update(Request $request, int $id)
    {
        $post = Post::findOrFail($id);

        $data = $this->validateRequest($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteMedia($post->thumbnail);
            $data['thumbnail'] = $this->storeMediaUpload($request->file('thumbnail'), 'thumb', 'small_thumb_');
        }

        if ($request->hasFile('image_news')) {
            $this->deleteMedia($post->image_news);
            $data['image_news'] = $this->storeMediaUpload($request->file('image_news'), 'image-news', 'news_');
        }

        if (array_key_exists('url', $data)) {
            $data['url'] = $this->makeSlug($data['url'], $post->judul, $post->id);
        }

        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);

        $this->deleteMedia($post->thumbnail);
        $this->deleteMedia($post->image_news);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Opsi dropdown untuk form berita (kategori, status, tipe, galeri, dan menu).
     */
    private function formOptions(): array
    {
        return [
            'kategoris' => PostKategori::orderBy('nama_kategori')->get(['id', 'nama_kategori']),
            'statuses' => PostStatus::orderBy('id')->get(['id', 'nama_status']),
            'tipes' => PostTipe::orderBy('id')->get(['id', 'nama_tipe']),
            'galeris' => Galeri::orderBy('name')->get(['id', 'name']),
            'menus' => $this->menuOptions(),
            'bahasaOptions' => Post::BAHASA,
            'jenisServerOptions' => Post::JENIS_SERVER,
            'statusKomentarOptions' => Post::STATUS_KOMENTAR,
        ];
    }

    /**
     * Daftar menu siap pakai untuk dropdown, sudah dibersihkan dari tag HTML
     * dan diberi indentasi sesuai tingkatannya.
     */
    private function menuOptions(): array
    {
        $menus = Menu::orderBy('id')->get(['id', 'name', 'parent']);

        $level = [];
        foreach ($menus as $menu) {
            $level[$menu->id] = $menu->parent === null ? 1 : min(($level[$menu->parent] ?? 1) + 1, 3);
        }

        return $menus->map(function ($menu) use ($level) {
            $name = trim(strip_tags((string) $menu->name));

            return [
                'id' => $menu->id,
                'label' => str_repeat('— ', max($level[$menu->id] - 1, 0)).($name !== '' ? $name : 'Menu #'.$menu->id),
            ];
        })->values()->all();
    }

    private function validateRequest(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'image_news' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'abstrak' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'isi' => ['nullable', 'string'],
            'sumber' => ['nullable', 'string', 'max:128'],
            'bahasa' => ['required', 'in:1,2'],
            'jenis_server' => ['required', 'in:1,2,3'],
            'status_id' => ['required', 'exists:post_status,id'],
            'tipe_id' => ['nullable', 'exists:post_tipe,id'],
            'kategori_id' => ['required', 'exists:post_kategori,id'],
            'status_komentar' => ['required', 'in:0,1'],
            'galeri_id' => ['nullable', 'exists:galeri,id'],
            'menu_id' => ['nullable', 'exists:menu,id'],
            'tgl_tayang' => ['nullable', 'date'],
            'duration' => ['nullable', 'date'],
        ]);

        // Alias: form "edit" lama mengirim kolom `isi`, disimpan ke kolom `konten`
        if (array_key_exists('isi', $data)) {
            $data['konten'] = $data['isi'];
            unset($data['isi']);
        }

        return $data;
    }

    /**
     * Susun slug unik untuk kolom `post.url` (pola lama: <slug>-<HHMMSS>).
     */
    private function makeSlug(?string $url, string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim((string) $url) !== '' ? $url : $judul);
        if ($base === '') {
            $base = 'berita';
        }

        $slug = $base.'-'.date('His');
        $suffix = 1;

        while (Post::where('url', $slug)->where('id', '!=', $ignoreId ?? 0)->exists()) {
            $slug = $base.'-'.date('His').'-'.$suffix++;
        }

        return $slug;
    }
}
