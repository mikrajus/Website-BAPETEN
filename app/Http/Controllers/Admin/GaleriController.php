<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\GaleriFile;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Galeri: album beserta berkas gambar di dalamnya.
class GaleriController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        $galeris = Galeri::withCount('files')->with('creator:id,username')->orderBy('id', 'desc')->paginate(10);

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        $posts = $this->beritaOptions();

        return view('admin.galeri.create', compact('posts'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAlbum($request);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Album galeri berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $galeri = Galeri::with('files')->findOrFail($id);
        $posts = $this->beritaOptions();

        return view('admin.galeri.edit', compact('galeri', 'posts'));
    }

    public function update(Request $request, int $id)
    {
        $galeri = Galeri::findOrFail($id);

        $data = $this->validateAlbum($request);
        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $galeri->update($data);

        return redirect()->route('admin.galeri.edit', $galeri->id)->with('success', 'Album galeri berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $galeri = Galeri::findOrFail($id);

        foreach ($galeri->files as $file) {
            if ((string) $file->tipe !== '2') {
                $this->deleteMedia($file->file);
            }
        }
        $galeri->files()->delete();
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Album galeri berhasil dihapus.');
    }

    public function storeFile(Request $request, int $id)
    {
        $galeri = Galeri::findOrFail($id);

        $data = $request->validate([
            'tipe' => ['required', 'in:1,2'],
            'order' => ['nullable', 'integer'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx'],
            'file_url' => ['nullable', 'string', 'max:255'],
        ]);

        if ((string) $data['tipe'] === '2') {
            $fileValue = trim((string) ($data['file_url'] ?? ''));
            if ($fileValue === '') {
                return back()->withErrors(['file_url' => 'URL video wajib diisi untuk tipe Video.']);
            }
        } else {
            if (! $request->hasFile('file')) {
                return back()->withErrors(['file' => 'File gambar wajib diunggah untuk tipe Gambar.']);
            }
            $fileValue = $this->storeMediaUpload($request->file('file'), 'galeri', 'img_');
        }

        GaleriFile::create([
            'galeri_id' => $galeri->id,
            'tipe' => $data['tipe'],
            'file' => $fileValue,
            'order' => $data['order'] ?? 0,
        ]);

        return back()->with('success', 'Media berhasil ditambahkan ke album.');
    }

    public function destroyFile(int $id)
    {
        $file = GaleriFile::findOrFail($id);

        if ((string) $file->tipe !== '2') {
            $this->deleteMedia($file->file);
        }
        $file->delete();

        return back()->with('success', 'Media berhasil dihapus dari album.');
    }

    private function validateAlbum(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'post_id' => ['nullable', 'exists:post,id'],
        ]);
    }

    /**
     * Daftar berita untuk dropdown "Terkait Berita".
     *
     * Hanya id + judul yang diambil (kolom `konten` berisi artikel penuh dan
     * tidak dipakai di sini), dan berita tanpa judul diturunkan ke bawah.
     * Kalau tidak, 147 baris kosong akan menduduki posisi teratas dan
     * dropdown tampak kosong saat dibuka.
     */
    private function beritaOptions()
    {
        return Post::query()
            ->select(['id', 'judul'])
            ->orderByRaw("case when judul is null or judul = '' then 1 else 0 end")
            ->orderBy('judul')
            ->get();
    }
}
