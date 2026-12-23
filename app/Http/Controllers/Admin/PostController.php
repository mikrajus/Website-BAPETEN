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
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
                        ->orWhere('judul_en', 'like', $like)
                        ->orWhere('abstrak', 'like', $like)
                        ->orWhere('abstrak_en', 'like', $like)
                        ->orWhere('konten', 'like', $like)
                        ->orWhere('konten_en', 'like', $like)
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
        $data = $this->normalizeBilingualPayload($data);

        unset($data['remove_thumbnail']);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->storeMediaUpload($request->file('thumbnail'), 'thumb', 'small_thumb_');
        }

        unset($data['image_news'], $data['keep_image_news'], $data['image_news_managed']);
        $uploadedImages = $this->extractUploadedNewsImages($request);
        if ($uploadedImages !== []) {
            $storedPaths = [];
            foreach ($uploadedImages as $file) {
                $storedPaths[] = $this->storeMediaUpload($file, 'image-news', 'news_');
            }
            $data['image_news'] = Post::encodeImageNews($storedPaths);
        }

        $data['url'] = $this->makeSlug($data['url'] ?? null, $data['judul']);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();
        $data['lihat'] = 0;

        Post::create($data);
        \App\Services\Portal\HeaderNavigationService::clearCache();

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
        $data = $this->normalizeBilingualPayload($data);

        $removeThumbnail = $request->boolean('remove_thumbnail');
        unset($data['remove_thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $this->deleteMedia($post->thumbnail);
            $data['thumbnail'] = $this->storeMediaUpload($request->file('thumbnail'), 'thumb', 'small_thumb_');
        } elseif ($removeThumbnail) {
            $this->deleteMedia($post->thumbnail);
            $data['thumbnail'] = null;
        }

        unset($data['image_news'], $data['keep_image_news'], $data['image_news_managed']);

        $existingImages = $post->image_news_list;
        $uploadedImages = $this->extractUploadedNewsImages($request);
        $isManaged = $request->boolean('image_news_managed');

        if ($isManaged || $uploadedImages !== []) {
            $keptImages = $isManaged
                ? array_values(array_intersect(
                    $existingImages,
                    array_map('strval', (array) $request->input('keep_image_news', []))
                ))
                : $existingImages;

            if (count($keptImages) + count($uploadedImages) > Post::MAX_IMAGE_NEWS) {
                throw ValidationException::withMessages([
                    'image_news' => 'Maksimal '.Post::MAX_IMAGE_NEWS.' gambar berita.',
                ]);
            }

            foreach (array_diff($existingImages, $keptImages) as $removedPath) {
                $this->deleteMedia($removedPath);
            }

            $newPaths = [];
            foreach ($uploadedImages as $file) {
                $newPaths[] = $this->storeMediaUpload($file, 'image-news', 'news_');
            }

            $data['image_news'] = Post::encodeImageNews(array_merge($keptImages, $newPaths));
        }

        if (array_key_exists('url', $data)) {
            $data['url'] = $this->makeSlug($data['url'], $post->judul, $post->id);
        }

        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $post->update($data);
        \App\Services\Portal\HeaderNavigationService::clearCache();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);

        $this->deleteMedia($post->thumbnail);
        foreach ($post->image_news_list as $imagePath) {
            $this->deleteMedia($imagePath);
        }
        $post->delete();
        \App\Services\Portal\HeaderNavigationService::clearCache();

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
     * Daftar menu Frontend siap pakai untuk dropdown Menu Terkait,
     * diurutkan secara hierarkis (induk diikuti sub-menunya) dan dibersihkan dari tag HTML.
     */
    private function menuOptions(): array
    {
        $menus = Menu::query()
            ->where('type', '2')
            ->orderBy('order')
            ->orderBy('id')
            ->get(['id', 'name', 'parent']);

        $byParent = [];
        $allIds = [];
        foreach ($menus as $menu) {
            $allIds[$menu->id] = true;
        }
        foreach ($menus as $menu) {
            $pid = ($menu->parent && isset($allIds[$menu->parent])) ? (int) $menu->parent : 0;
            $byParent[$pid][] = $menu;
        }

        $options = [];
        $walk = function (int $parentId, int $depth) use (&$walk, &$byParent, &$options): void {
            foreach ($byParent[$parentId] ?? [] as $item) {
                $name = trim(strip_tags((string) $item->name));
                $options[] = [
                    'id' => $item->id,
                    'label' => str_repeat('— ', min($depth, 3)) . ($name !== '' ? $name : 'Menu #' . $item->id) . ' (#' . $item->id . ')',
                ];
                if ($depth < 4 && isset($byParent[$item->id])) {
                    $walk((int) $item->id, $depth + 1);
                }
            }
        };

        $walk(0, 0);

        return $options;
    }

    private function validateRequest(Request $request): array
    {
        $rules = [
            'judul' => ['nullable', 'required_without:judul_en', 'string', 'max:255'],
            'judul_en' => ['nullable', 'required_without:judul', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'keep_image_news' => ['nullable', 'array', 'max:'.Post::MAX_IMAGE_NEWS],
            'keep_image_news.*' => ['string', 'max:255'],
            'image_news_managed' => ['nullable', 'boolean'],
            'abstrak' => ['nullable', 'string'],
            'abstrak_en' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'konten_en' => ['nullable', 'string'],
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
        ];

        // Dukung unggah multi-file (image_news[]) sekaligus unggah tunggal (kompatibilitas lama)
        if (is_array($request->file('image_news'))) {
            $rules['image_news'] = ['nullable', 'array', 'max:'.Post::MAX_IMAGE_NEWS];
            $rules['image_news.*'] = ['image', 'mimes:jpg,jpeg,png,gif,webp', 'max:6144'];
        } else {
            $rules['image_news'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:6144'];
        }

        $data = $request->validate($rules, [
            'judul.required_without' => 'Judul berita (Indonesia atau Inggris) wajib diisi minimal salah satu.',
            'judul_en.required_without' => 'Judul berita (Indonesia atau Inggris) wajib diisi minimal salah satu.',
            'image_news.max' => 'Maksimal '.Post::MAX_IMAGE_NEWS.' gambar berita yang dapat diunggah.',
            'image_news.*.image' => 'Setiap gambar berita harus berupa file gambar yang valid.',
            'image_news.*.mimes' => 'Format gambar berita harus jpg, jpeg, png, gif, atau webp.',
            'image_news.*.max' => 'Ukuran setiap gambar berita maksimal 6MB.',
        ]);

        // Alias: form "edit" lama mengirim kolom `isi`, disimpan ke kolom `konten`
        if (array_key_exists('isi', $data)) {
            $data['konten'] = $data['isi'];
            unset($data['isi']);
        }

        return $data;
    }

    /**
     * Menyelaraskan kolom bahasa (`bahasa`, `judul`, `judul_en`) untuk 3 skenario pengisian:
     * 1. Hanya Bahasa Indonesia -> bahasa = '1'
     * 2. Hanya Bahasa Inggris   -> bahasa = '2', judul diisi judul_en (karena kolom judul NOT NULL)
     * 3. Dual Bahasa (ID + EN)  -> bahasa = '1' (tampil di portal ID dengan kolom ID, dan di portal EN dengan kolom *_en)
     */
    private function normalizeBilingualPayload(array $data): array
    {
        $hasId = trim((string) ($data['judul'] ?? '')) !== '';
        $hasEn = trim((string) ($data['judul_en'] ?? '')) !== '';

        if ($hasId && $hasEn) {
            $data['bahasa'] = '1';
        } elseif (! $hasId && $hasEn) {
            $data['bahasa'] = '2';
            $data['judul'] = trim((string) $data['judul_en']);
            if (trim((string) ($data['abstrak'] ?? '')) === '' && trim((string) ($data['abstrak_en'] ?? '')) !== '') {
                $data['abstrak'] = $data['abstrak_en'];
            }
            if (trim((string) ($data['konten'] ?? '')) === '' && trim((string) ($data['konten_en'] ?? '')) !== '') {
                $data['konten'] = $data['konten_en'];
            }
        } else {
            $data['bahasa'] = '1';
        }

        return $data;
    }

    /**
     * @return list<\Illuminate\Http\UploadedFile>
     */
    private function extractUploadedNewsImages(Request $request): array
    {
        $files = Arr::wrap($request->file('image_news'));

        return array_values(array_filter(
            $files,
            static fn ($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid()
        ));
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
