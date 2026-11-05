<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DafDocumentGroup;
use App\Models\User;
use Illuminate\Http\Request;

// Dokumen: kelompok dokumen beserta berkas unggahannya.
class DokumenController extends Controller
{
    public function index()
    {
        $dokumens = DafDocumentGroup::orderBy('id', 'desc')->paginate(30);

        return view('admin.dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        $users = User::orderBy('username')->get();

        return view('admin.dokumen.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        DafDocumentGroup::create($data);

        return redirect()->route('admin.dokumen.index')->with('success', 'Kelompok dokumen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dokumen = DafDocumentGroup::findOrFail($id);
        $users = User::orderBy('username')->get();

        return view('admin.dokumen.edit', compact('dokumen', 'users'));
    }

    public function update(Request $request, int $id)
    {
        $dokumen = DafDocumentGroup::findOrFail($id);

        $dokumen->update($this->validateRequest($request));

        return redirect()->route('admin.dokumen.index')->with('success', 'Kelompok dokumen berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        DafDocumentGroup::findOrFail($id)->delete();

        return redirect()->route('admin.dokumen.index')->with('success', 'Kelompok dokumen berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'GroupId' => ['nullable', 'integer'],
            'user_id' => ['nullable', 'exists:user,id'],
        ]);
    }
}
