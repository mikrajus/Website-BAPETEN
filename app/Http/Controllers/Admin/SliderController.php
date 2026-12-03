<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Banner slider di halaman depan, lengkap dengan sakelar aktif/nonaktif.
class SliderController extends Controller
{
    use UploadsMedia;

    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'aktif');
        if (! in_array($status, ['semua', 'aktif', 'nonaktif'], true)) {
            $status = 'aktif';
        }

        $sliders = Slider::query()
            ->when($status === 'aktif', fn ($q) => $q->where('is_active', '1'))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', '0'))
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        $counts = Slider::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN is_active = '1' THEN 1 ELSE 0 END) as aktif")
            ->first();
        $total = (int) ($counts->total ?? 0);
        $aktif = (int) ($counts->aktif ?? 0);

        return view('admin.sliders.index', [
            'sliders' => $sliders,
            'status' => $status,
            'statistik' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $total - $aktif,
            ],
        ]);
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        if ((string) $data['type'] === '1') {
            $data['video_url'] = $request->input('video_url');
            $data['file'] = null;
        } else {
            $data['file'] = $request->hasFile('file_gambar')
                ? $this->storeMediaUpload($request->file('file_gambar'), 'slider', 'slider_')
                : null;
            $data['video_url'] = null;
        }

        // "Urutan Tampil" tidak lagi ada di form, jadi urutan diisi otomatis
        // dengan angka berikutnya supaya slider baru tampil paling akhir.
        $data['order'] = ((int) Slider::max('order')) + 1;

        $data['is_active'] = ((string) $request->input('is_active') === '1') ? 1 : 0;
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        Slider::create($data);

        return redirect()
            ->route('admin.sliders.index', ['status' => $data['is_active'] === 1 ? 'aktif' : 'nonaktif'])
            ->with('success', 'Slider berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $slider = Slider::findOrFail($id);
        $userIds = array_values(array_filter([$slider->created_by, $slider->updated_by]));
        $usernames = ! empty($userIds)
            ? User::whereIn('id', $userIds)->pluck('username', 'id')
            : collect();

        $kait = [
            'createdBy' => $usernames[$slider->created_by] ?? ($slider->created_by ?: '-'),
            'updatedBy' => $usernames[$slider->updated_by] ?? ($slider->updated_by ?: '-'),
        ];

        return view('admin.sliders.show', compact('slider') + $kait);
    }

    public function edit(int $id)
    {
        $slider = Slider::findOrFail($id);

        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, int $id)
    {
        $slider = Slider::findOrFail($id);

        $data = $this->validateRequest($request);

        if ((string) $data['type'] === '1') {
            $data['video_url'] = $request->input('video_url');
            $this->deleteMedia($slider->file);
            $data['file'] = null;
        } else {
            $data['video_url'] = null;

            // File baru menggantikan file lama; file lama ikut dihapus dari storage.
            if ($request->hasFile('file_gambar')) {
                $this->deleteMedia($slider->file);
                $data['file'] = $this->storeMediaUpload($request->file('file_gambar'), 'slider', 'slider_');
            } else {
                $data['file'] = $slider->file;
            }
        }

        $data['is_active'] = ((string) $request->input('is_active') === '1') ? 1 : 0;
        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $slider->update($data);

        return redirect()
            ->route('admin.sliders.index', ['status' => $data['is_active'] === 1 ? 'aktif' : 'nonaktif'])
            ->with('success', 'Slider berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $slider = Slider::findOrFail($id);

        $this->deleteMedia($slider->file);
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider berhasil dihapus.');
    }

    public function toggle(int $id)
    {
        $slider = Slider::findOrFail($id);

        $slider->is_active = ((string) $slider->is_active === '1') ? 0 : 1;
        $slider->updated_at = now();
        $slider->updated_by = Auth::id();
        $slider->save();

        return back()->with('success', (string) $slider->is_active === '1'
            ? 'Slider diaktifkan.'
            : 'Slider dinonaktifkan.');
    }

    private function validateRequest(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'type' => ['required', 'in:0,1'],
            'video_url' => ['nullable', 'string', 'max:256'],
            'url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'integer'],
            'file_gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,svg', 'max:6144'],
            'tes' => ['nullable', 'integer'],
            'tes2' => ['nullable', 'integer'],
            'tes3' => ['nullable', 'integer'],
        ], [
            'title.required' => 'Judul slider wajib diisi.',
            'file_gambar.image' => 'File gambar slider harus berupa gambar yang valid.',
            'file_gambar.mimes' => 'Format gambar slider harus JPG, PNG, GIF, WEBP, BMP, atau SVG.',
            'file_gambar.max' => 'Ukuran gambar slider maksimal 6 MB.',
        ]);

        // Berkas upload tidak punya kolom di tabel, jadi jangan ikut tersimpan.
        unset($data['file_gambar']);

        return $data;
    }
}
