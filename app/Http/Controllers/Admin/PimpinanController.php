<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Pimpinan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

// Daftar pimpinan BAPETEN untuk halaman profil dan struktur organisasi.
class PimpinanController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        $pimpinanList = Pimpinan::with('unitKerjaRel')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('admin.pimpinan.index', compact('pimpinanList'));
    }

    public function create()
    {
        $unitKerjaList = UnitKerja::orderBy('urutan')->orderBy('id')->get();

        return view('admin.pimpinan.create', compact('unitKerjaList'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        if ($request->hasFile('foto_file')) {
            $data['foto'] = $this->storeMediaUpload($request->file('foto_file'), 'pimpinan', 'pimpinan_');
        }

        $data['urutan'] = ((int) Pimpinan::max('urutan')) + 1;
        Pimpinan::create($data);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data pimpinan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $unitKerjaList = UnitKerja::orderBy('urutan')->orderBy('id')->get();

        return view('admin.pimpinan.edit', compact('pimpinan', 'unitKerjaList'));
    }

    public function update(Request $request, int $id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $data = $this->validateRequest($request);

        if ($request->hasFile('foto_file')) {
            $this->deleteMedia($pimpinan->foto);
            $data['foto'] = $this->storeMediaUpload($request->file('foto_file'), 'pimpinan', 'pimpinan_');
        }

        $pimpinan->update($data);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data pimpinan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $pimpinan = Pimpinan::findOrFail($id);
        $this->deleteMedia($pimpinan->foto);
        $pimpinan->delete();

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data pimpinan berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'id_unit_kerja' => ['required', 'integer', 'exists:unit_kerja,id'],
            'deskripsi' => ['nullable', 'string'],
            'konten' => ['nullable', 'string'],
            'foto_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $unitKerja = UnitKerja::findOrFail($data['id_unit_kerja']);
        $data['unit_kerja_id'] = $unitKerja->nama_id;
        $data['unit_kerja_en'] = $unitKerja->nama_en;
        unset($data['foto_file']);

        return $data;
    }
}
