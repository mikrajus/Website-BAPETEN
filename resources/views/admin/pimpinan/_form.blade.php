@php
    $selectedUnitId = old('unit_kerja_id', $pimpinan->unit_kerja_id ?? ($prefill['unit_kerja_id'] ?? ''));
    $selectedUnitModel = $selectedUnitId !== ''
        ? $unitKerjaList->firstWhere('id', (int) $selectedUnitId)
        : null;

    $activeBahasa = (int) old(
        'filter_bahasa_unit',
        $selectedUnitModel?->bahasa_id ?? ($pimpinan->bahasa_id ?? ($prefill['bahasa_id'] ?? 1))
    );
    if (! in_array($activeBahasa, [1, 2], true)) {
        $activeBahasa = 1;
    }

    $currentKategori = old('kategori_id', $pimpinan->kategori_id ?? ($prefill['kategori_id'] ?? ($selectedUnitModel?->kategori_id ?? 1)));
    $currentNama = old('nama_pimpinan', $pimpinan->nama_pimpinan ?? ($prefill['nama_pimpinan'] ?? ''));
    $currentUrutan = old('urutan', $pimpinan->urutan ?? ($prefill['urutan'] ?? 0));
    $hasExistingFoto = ! empty($pimpinan?->foto);
@endphp

<div class="box-body pt-18">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label class="control-label">Filter Bahasa Unit Kerja</label>
                <div class="checkbox">
                    <label>
                        <input type="radio" name="filter_bahasa_unit" value="1" {{ $activeBahasa === 1 ? 'checked' : '' }}> 1 - Indonesia
                    </label>
                    <label class="ml-20">
                        <input type="radio" name="filter_bahasa_unit" value="2" {{ $activeBahasa === 2 ? 'checked' : '' }}> 2 - Inggris
                    </label>
                </div>
                <span class="form-hint">Memfilter daftar unit kerja sesuai baris bahasa pimpinan yang sedang diinput.</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group required">
                <label class="control-label" for="kategori_id">Kategori ID</label>
                <input type="number" id="kategori_id" name="kategori_id" class="form-control" min="1"
                       value="{{ $currentKategori }}" required>
                <span class="form-hint">Otomatis mengikuti <code>kategori_id</code> dari unit kerja yang dipilih.</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label class="control-label" for="urutan">Urutan</label>
                <input type="number" id="urutan" name="urutan" class="form-control" min="0"
                       value="{{ $currentUrutan }}">
                <span class="form-hint">Urutan tampil kartu pimpinan di halaman Struktur Organisasi.</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group required">
                <label class="control-label" for="nama_pimpinan">Nama Pimpinan</label>
                <input type="text" id="nama_pimpinan" name="nama_pimpinan" class="form-control" maxlength="255"
                       value="{{ $currentNama }}" required autofocus placeholder="Nama lengkap pimpinan beserta gelar...">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group required">
                <label class="control-label" for="unit_kerja_id">Unit Kerja</label>
                <select id="unit_kerja_id" name="unit_kerja_id" class="form-control" required>
                    <option value="">-- Pilih Unit Kerja --</option>
                    @foreach ($unitKerjaList as $uk)
                        <option value="{{ $uk->id }}"
                                data-bahasa-id="{{ $uk->bahasa_id }}"
                                data-kategori-id="{{ $uk->kategori_id }}"
                                data-urutan="{{ $uk->urutan }}"
                                data-tugas="{{ $uk->tugas }}"
                                data-edit-url="{{ route('admin.unit-kerja.edit', $uk->id) }}"
                                {{ (string) $selectedUnitId === (string) $uk->id ? 'selected' : '' }}>
                            [{{ (int) $uk->bahasa_id === 2 ? 'EN' : 'ID' }} · Kat #{{ $uk->kategori_id }}] {{ $uk->nama_unit }}
                        </option>
                    @endforeach
                </select>
                <span class="form-hint">Ditarik langsung dari tabel <code>unit_kerja</code>.</span>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label">
            Tugas Unit Kerja <small class="t-sub">(ditarik otomatis dari tabel <code>unit_kerja</code>)</small>
        </label>
        <div class="callout callout-info mb-0">
            <p id="pimpinan-tugas-preview" class="m-0">
                {{ $selectedUnitModel?->tugas ?: 'Pilih Unit Kerja terlebih dahulu untuk menarik tugas unit kerja secara otomatis.' }}
            </p>
            <div class="mt-4">
                <a id="pimpinan-edit-unit-link"
                   href="{{ $selectedUnitModel ? route('admin.unit-kerja.edit', $selectedUnitModel->id) : '#' }}"
                   target="_blank"
                   @if (! $selectedUnitModel) hidden @endif>
                    <i class="fa fa-external-link"></i> Ubah teks tugas di Master Unit Kerja
                </a>
            </div>
        </div>
    </div>

    @include('admin.posts._editor', [
        'for' => 'konten',
        'label' => 'Konten (Profil Lengkap)',
        'jenis' => 'konten',
        'value' => old('konten', $pimpinan->konten ?? ''),
        'placeholder' => 'Tulis riwayat pendidikan, karier, dan profil lengkap pimpinan sesuai bahasa unit kerja...',
        'hint' => 'Ditampilkan di jendela pop-up ketika kartu pimpinan diklik.',
    ])

    <div class="form-group" data-gambar-unggah>
        <label class="control-label" for="foto_file">Foto Pimpinan</label>
        <input type="file" id="foto_file" name="foto_file" class="form-control" accept="image/*" data-gambar-input>
        <input type="hidden" name="hapus_foto" value="0" data-gambar-hapus-flag>

        @if ($hasExistingFoto && $pimpinan->foto_url)
            <div class="gambar-unggah-prev" data-gambar-lama>
                <img class="gambar-unggah-img" src="{{ $pimpinan->foto_url }}" alt="{{ $pimpinan->nama_pimpinan }}">
                <span class="gambar-unggah-label">Foto saat ini: {{ basename($pimpinan->foto) }}</span>
                <button type="button" class="gambar-unggah-hapus" data-gambar-hapus-lama title="Hapus foto saat ini">
                    <i class="fa fa-trash"></i> Hapus Foto
                </button>
            </div>
        @endif

        <span class="form-hint">Format JPG/PNG/WEBP. Maksimal 2 MB. Jika dikosongkan maka bagian foto akan dibiarkan kosong.</span>
        <div class="gambar-unggah-prev" data-gambar-prev hidden>
            <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau foto">
            <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan foto">
                <i class="fa fa-times"></i> Hapus
            </button>
        </div>
    </div>
</div>

<div class="box-footer clearfix">
    <button type="submit" class="btn btn-primary btn-flat pull-right">
        <i class="fa fa-save"></i> Simpan Pimpinan
    </button>
    <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-default btn-flat">Batal</a>
</div>
