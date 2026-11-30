<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Pengawasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Data pengawasan: teks biasa, unggahan, video, atau tautan.
class PengawasanController extends Controller
{
    use UploadsMedia;

    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'aktif');
        if (! in_array($status, ['semua', 'aktif', 'nonaktif'], true)) {
            $status = 'aktif';
        }

        $pengawasans = Pengawasan::query()
            ->when($status === 'aktif', fn ($q) => $q->where('is_active', '1'))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', '0'))
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $counts = Pengawasan::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN is_active = '1' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN is_active = '0' THEN 1 ELSE 0 END) as nonaktif")
            ->first();

        $statistik = [
            'aktif' => (int) ($counts->aktif ?? 0),
            'nonaktif' => (int) ($counts->nonaktif ?? 0),
            'total' => (int) ($counts->total ?? 0),
        ];

        return view('admin.pengawasan.index', compact('pengawasans', 'status', 'statistik'));
    }

    public function create()
    {
        return view('admin.pengawasan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        $data['file'] = $request->input('file');
        $data['is_upload'] = $request->boolean('is_upload') ? 1 : 0;
        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        Pengawasan::create($data);

        return redirect()->route('admin.pengawasan.index')->with('success', 'Data pengawasan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pengawasan = Pengawasan::findOrFail($id);

        return view('admin.pengawasan.edit', compact('pengawasan'));
    }

    public function update(Request $request, int $id)
    {
        $pengawasan = Pengawasan::findOrFail($id);

        $data = $this->validateRequest($request);

        if ($request->has('file') && $request->input('file') !== '') {
            $data['file'] = $request->input('file');
        } else {
            $data['file'] = $pengawasan->file;
        }

        $data['is_upload'] = $request->boolean('is_upload') ? 1 : 0;
        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $pengawasan->update($data);

        return redirect()->route('admin.pengawasan.index')->with('success', 'Data pengawasan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $pengawasan = Pengawasan::findOrFail($id);

        $this->deleteMedia($pengawasan->file);
        $pengawasan->delete();

        return redirect()->route('admin.pengawasan.index')->with('success', 'Data pengawasan berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'integer'],
            'is_upload' => ['nullable', 'integer'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'integer'],
            'order' => ['nullable', 'integer'],
            'file' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
