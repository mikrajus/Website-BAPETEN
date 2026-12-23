<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Pengelolaan master Unit Kerja BAPETEN (2 baris per unit: bahasa_id 1=Indonesia, 2=Inggris, dihubungkan kategori_id).
class UnitKerjaController extends Controller
{
    public function index(Request $request): View
    {
        $bahasaFilter = trim((string) $request->query('bahasa_id', ''));
        $search = trim((string) $request->query('q', ''));

        $query = UnitKerja::withCount('pimpinan')
            ->orderBy('urutan')
            ->orderBy('kategori_id')
            ->orderBy('bahasa_id')
            ->orderBy('id');

        if (in_array($bahasaFilter, ['1', '2'], true)) {
            $query->where('bahasa_id', (int) $bahasaFilter);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama_unit', 'like', "%{$search}%")
                    ->orWhere('tugas', 'like', "%{$search}%");
                if (ctype_digit($search)) {
                    $sub->orWhere('kategori_id', (int) $search)
                        ->orWhere('id', (int) $search);
                }
            });
        }

        $unitList = $query->get();

        $pairedByKategori = UnitKerja::query()
            ->select(['id', 'kategori_id', 'bahasa_id', 'nama_unit'])
            ->get()
            ->groupBy('kategori_id');

        return view('admin.unit-kerja.index', compact(
            'unitList',
            'pairedByKategori',
            'bahasaFilter',
            'search'
        ));
    }

    public function create(Request $request): View
    {
        $nextKategori = ((int) UnitKerja::max('kategori_id')) + 1;
        $defaultKategoriId = max(1, (int) $request->query('kategori_id', $nextKategori));
        $reqBahasa = (int) $request->query('bahasa_id', UnitKerja::BAHASA_ID);
        $defaultBahasaId = in_array($reqBahasa, [UnitKerja::BAHASA_ID, UnitKerja::BAHASA_EN], true)
            ? $reqBahasa
            : UnitKerja::BAHASA_ID;

        $pairedUnit = UnitKerja::where('kategori_id', $defaultKategoriId)->first();
        $defaultUrutan = $request->filled('urutan')
            ? (int) $request->query('urutan')
            : ($pairedUnit ? (int) $pairedUnit->urutan : (((int) UnitKerja::max('urutan')) + 1));

        return view('admin.unit-kerja.create', compact(
            'defaultKategoriId',
            'defaultBahasaId',
            'defaultUrutan',
            'pairedUnit'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRequest($request);
        UnitKerja::create($data);

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Data unit kerja berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $unitKerja = UnitKerja::findOrFail($id);
        $pairedUnit = UnitKerja::where('kategori_id', $unitKerja->kategori_id)
            ->where('id', '!=', $unitKerja->id)
            ->first();

        return view('admin.unit-kerja.edit', compact('unitKerja', 'pairedUnit'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $unitKerja = UnitKerja::findOrFail($id);
        $data = $this->validateRequest($request, $unitKerja->id);
        $unitKerja->update($data);

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Data unit kerja berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $unitKerja = UnitKerja::findOrFail($id);

        if ($unitKerja->pimpinan()->exists()) {
            return redirect()
                ->route('admin.unit-kerja.index')
                ->with('error', 'Unit kerja tidak dapat dihapus karena masih digunakan pada data pimpinan.');
        }

        $unitKerja->delete();

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Data unit kerja berhasil dihapus.');
    }

    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        $kategoriId = (int) $request->input('kategori_id', 0);

        $data = $request->validate(
            [
                'kategori_id' => ['required', 'integer', 'min:1'],
                'bahasa_id' => [
                    'required',
                    'integer',
                    Rule::in([UnitKerja::BAHASA_ID, UnitKerja::BAHASA_EN]),
                    Rule::unique('unit_kerja', 'bahasa_id')
                        ->where(fn ($q) => $q->where('kategori_id', $kategoriId))
                        ->ignore($ignoreId),
                ],
                'nama_unit' => ['required', 'string', 'max:255'],
                'tugas' => ['nullable', 'string'],
                'urutan' => ['nullable', 'integer', 'min:0'],
            ],
            [
                'bahasa_id.unique' => 'Unit kerja dengan Kategori ID #' . $kategoriId . ' untuk bahasa yang dipilih sudah terdaftar.',
            ]
        );

        $data['kategori_id'] = (int) $data['kategori_id'];
        $data['bahasa_id'] = (int) $data['bahasa_id'];
        $data['urutan'] = isset($data['urutan']) && $data['urutan'] !== null
            ? (int) $data['urutan']
            : (((int) UnitKerja::max('urutan')) + 1);

        return $data;
    }
}
