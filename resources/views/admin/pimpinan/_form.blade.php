<div class="box-body pt-18">
    <div class="row">
        <div class="col-md-8">
            <div class="form-group required">
                <label class="control-label" for="nama">Nama Pimpinan</label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="{{ old('nama', $pimpinan->nama ?? '') }}" required autofocus placeholder="Nama lengkap pimpinan...">
            </div>
        </div>
    </div>

    <div class="form-group required">
        <label class="control-label" for="id_unit_kerja">Unit Kerja</label>
        <select id="id_unit_kerja" name="id_unit_kerja" class="form-control" required>
            <option value="">-- Pilih Unit Kerja --</option>
            @foreach($unitKerjaList as $uk)
                <option value="{{ $uk->id }}" {{ (string) old('id_unit_kerja', $pimpinan->id_unit_kerja ?? '') === (string) $uk->id ? 'selected' : '' }}>
                    {{ $uk->nama_id }}@if($uk->nama_en) ({{ $uk->nama_en }})@endif
                </option>
            @endforeach
        </select>
        <span class="form-hint">Data diambil langsung dari tabel master <code>unit_kerja</code> (otomatis mendukung dual bahasa ID / EN).</span>
    </div>

    <div class="form-group">
        <label class="control-label" for="deskripsi">Deskripsi Singkat</label>
        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                  placeholder="Ringkasan tugas yang tampil pada kartu pimpinan...">{{ old('deskripsi', $pimpinan->deskripsi ?? '') }}</textarea>
    </div>

    @include('admin.posts._editor', [
        'for' => 'konten',
        'label' => 'Konten (Profil Lengkap)',
        'jenis' => 'konten',
        'value' => old('konten', $pimpinan->konten ?? ''),
        'placeholder' => 'Tulis riwayat pendidikan, karier, dan profil lengkap pimpinan...',
        'hint' => 'Ditampilkan di jendela pop-up ketika kartu pimpinan diklik.',
    ])

    <div class="form-group" data-gambar-unggah>
        <label class="control-label" for="foto_file">Foto Pimpinan</label>
        <input type="file" id="foto_file" name="foto_file" class="form-control" accept="image/*" data-gambar-input>
        @if (!empty($pimpinan?->foto))
            <div class="gambar-unggah-prev" data-gambar-lama>
                <img class="gambar-unggah-img" src="{{ $pimpinan->foto_url }}" alt="{{ $pimpinan->nama }}">
                <span class="gambar-unggah-label">Foto saat ini: {{ basename($pimpinan->foto) }}</span>
            </div>
        @endif
        <span class="form-hint">Format JPG/PNG/WEBP. Maksimal 2 MB.</span>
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

