<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Pimpinan;
use App\Models\UnitKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Daftar pimpinan BAPETEN (2 baris berbeda ID untuk pasangan bahasa Indonesia & Inggris melalui unit_kerja & kategori_id).
class PimpinanController extends Controller
{
    use UploadsMedia;

    public function index(Request $request): View
    {
        $bahasaFilter = trim((string) $request->query('bahasa_id', ''));

        $query = Pimpinan::with('unitKerjaRel')
            ->orderBy('urutan')
            ->orderBy('kategori_id')
            ->orderBy('id');

        if (in_array($bahasaFilter, ['1', '2'], true)) {
            $query->whereHas('unitKerjaRel', fn ($q) => $q->where('bahasa_id', (int) $bahasaFilter));
        }

        $pimpinanList = $query->get();

        // Peta pasangan unit_kerja dan pimpinan per kategori_id untuk pintasan "+ EN / + ID"
        $unitsByKatAndLang = UnitKerja::query()
            ->select(['id', 'kategori_id', 'bahasa_id', 'nama_unit', 'urutan'])
            ->get()
            ->keyBy(fn (UnitKerja $u) => $u->kategori_id . '_' . $u->bahasa_id);

        $pimpinanUnitIds = Pimpinan::query()
            ->whereNotNull('unit_kerja_id')
            ->pluck('id', 'unit_kerja_id')
            ->all();

        return view('admin.pimpinan.index', compact(
            'pimpinanList',
            'bahasaFilter',
            'unitsByKatAndLang',
            'pimpinanUnitIds'
        ));
    }

    public function create(Request $request): View
    {
        $unitKerjaList = UnitKerja::orderBy('urutan')
            ->orderBy('kategori_id')
            ->orderBy('bahasa_id')
            ->orderBy('id')
            ->get();

        $prefillUnitId = $request->filled('unit_kerja_id') ? (int) $request->query('unit_kerja_id') : null;
        $prefillUnit = $prefillUnitId ? $unitKerjaList->firstWhere('id', $prefillUnitId) : null;

        $prefill = [
            'unit_kerja_id' => $prefillUnit?->id,
            'bahasa_id' => (int) ($prefillUnit?->bahasa_id ?? $request->query('bahasa_id', UnitKerja::BAHASA_ID)),
            'kategori_id' => (int) ($prefillUnit?->kategori_id ?? $request->query('kategori_id', ((int) Pimpinan::max('kategori_id')) + 1)),
            'nama_pimpinan' => trim((string) $request->query('nama_pimpinan', '')),
            'urutan' => $request->filled('urutan')
                ? (int) $request->query('urutan')
                : ($prefillUnit ? (int) $prefillUnit->urutan : (((int) Pimpinan::max('urutan')) + 1)),
        ];

        return view('admin.pimpinan.create', compact('unitKerjaList', 'prefill'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRequest($request);

        if ($request->hasFile('foto_file')) {
            $data['foto'] = $this->storeMediaUpload($request->file('foto_file'), 'pimpinan', 'pimpinan_');
        }

        Pimpinan::create($data);

        return redirect()
            ->route('admin.pimpinan.index')
            ->with('success', 'Data pimpinan berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $pimpinan = Pimpinan::with('unitKerjaRel')->findOrFail($id);
        $unitKerjaList = UnitKerja::orderBy('urutan')
            ->orderBy('kategori_id')
            ->orderBy('bahasa_id')
            ->orderBy('id')
            ->get();

        return view('admin.pimpinan.edit', compact('pimpinan', 'unitKerjaList'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $data = $this->validateRequest($request);

        if ($request->hasFile('foto_file')) {
            $this->deleteMedia($pimpinan->foto);
            $data['foto'] = $this->storeMediaUpload($request->file('foto_file'), 'pimpinan', 'pimpinan_');
        } elseif ($request->input('hapus_foto') === '1') {
            $this->deleteMedia($pimpinan->foto);
            $data['foto'] = null;
        }

        $pimpinan->update($data);

        return redirect()
            ->route('admin.pimpinan.index')
            ->with('success', 'Data pimpinan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $this->deleteMedia($pimpinan->foto);
        $pimpinan->delete();

        return redirect()
            ->route('admin.pimpinan.index')
            ->with('success', 'Data pimpinan berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        $data = $request->validate([
            'kategori_id' => ['nullable', 'integer', 'min:1'],
            'nama_pimpinan' => ['required', 'string', 'max:255'],
            'unit_kerja_id' => ['required', 'integer', 'exists:unit_kerja,id'],
            'konten' => ['nullable', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'foto_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $unitKerja = UnitKerja::findOrFail((int) $data['unit_kerja_id']);

        $data['unit_kerja_id'] = (int) $unitKerja->id;
        $data['kategori_id'] = ! empty($data['kategori_id'])
            ? (int) $data['kategori_id']
            : (int) $unitKerja->kategori_id;
        $data['urutan'] = isset($data['urutan']) && $data['urutan'] !== null
            ? (int) $data['urutan']
            : (int) ($unitKerja->urutan ?: (((int) Pimpinan::max('urutan')) + 1));

        unset($data['foto_file']);

        return $data;
    }
}
