<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostStatus;
use Illuminate\Http\Request;

// Status yang dipakai alur berita.
class PostStatusController extends Controller
{
    public function index()
    {
        $statuses = PostStatus::orderBy('id')->get();

        $counts = Post::selectRaw('status_id, count(*) as total')
            ->groupBy('status_id')
            ->pluck('total', 'status_id');

        return view('admin.post-status.index', compact('statuses', 'counts'));
    }

    public function create()
    {
        return view('admin.post-status.create');
    }

    public function store(Request $request)
    {
        PostStatus::create($this->validateRequest($request));

        return redirect()->route('admin.post-status.index')->with('success', 'Status berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $status = PostStatus::findOrFail($id);
        $beritas = Post::with('kategori:id,nama_kategori')
            ->select(['id', 'judul', 'kategori_id', 'status_id', 'tgl_tayang', 'created_at'])
            ->where('status_id', $id)
            ->orderByDesc('id')
            ->paginate(50);

        return view('admin.post-status.show', compact('status', 'beritas'));
    }

    public function edit(int $id)
    {
        $status = PostStatus::findOrFail($id);

        return view('admin.post-status.edit', compact('status'));
    }

    public function update(Request $request, int $id)
    {
        $status = PostStatus::findOrFail($id);
        $status->update($this->validateRequest($request));

        return redirect()->route('admin.post-status.index')->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $status = PostStatus::findOrFail($id);

        if (Post::where('status_id', $id)->exists()) {
            return back()->withErrors(['status' => 'Status masih dipakai oleh berita, tidak dapat dihapus.']);
        }

        $status->delete();

        return redirect()->route('admin.post-status.index')->with('success', 'Status berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'nama_status' => ['required', 'string', 'max:32'],
        ]);
    }
}
