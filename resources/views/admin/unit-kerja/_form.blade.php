@php
    $currentBahasa = (int) old('bahasa_id', $unitKerja->bahasa_id ?? ($defaultBahasaId ?? 1));
    $currentKategori = old('kategori_id', $unitKerja->kategori_id ?? ($defaultKategoriId ?? 1));
    $currentUrutan = old('urutan', $unitKerja->urutan ?? ($defaultUrutan ?? 0));
@endphp

<div class="box-body pt-18">
    @if (! empty($pairedUnit))
        <div class="callout callout-info">
            <h4 class="mt-0"><i class="fa fa-link"></i> Terhubung dengan Kategori ID #{{ $pairedUnit->kategori_id }}</h4>
            Pasangan bahasa {{ (int) $pairedUnit->bahasa_id === 2 ? 'Inggris' : 'Indonesia' }}
            (<code>#{{ $pairedUnit->id }}</code>): <strong>{{ $pairedUnit->nama_unit }}</strong>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="form-group required">
                <label class="control-label" for="kategori_id">Kategori ID (Pasangan Unit)</label>
                <input type="number" id="kategori_id" name="kategori_id" class="form-control" min="1"
                       value="{{ $currentKategori }}" required>
                <span class="form-hint">Gunakan angka <code>kategori_id</code> yang sama untuk mengikat baris Indonesia dan baris Inggris dari unit kerja yang sama.</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group required">
                <label class="control-label">Bahasa ID</label>
                <div class="checkbox">
                    <label>
                        <input type="radio" name="bahasa_id" value="1" {{ $currentBahasa === 1 ? 'checked' : '' }}> 1 - Indonesia
                    </label>
                    <label class="ml-20">
                        <input type="radio" name="bahasa_id" value="2" {{ $currentBahasa === 2 ? 'checked' : '' }}> 2 - Inggris
                    </label>
                </div>
                <span class="form-hint">1 unit kerja dibuat sebagai 2 baris berbeda ID (masing-masing untuk bahasa Indonesia dan Inggris).</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label class="control-label" for="urutan">Urutan</label>
                <input type="number" id="urutan" name="urutan" class="form-control" min="0"
                       value="{{ $currentUrutan }}">
                <span class="form-hint">Urutan tampil protokoler pada halaman Struktur Organisasi.</span>
            </div>
        </div>
    </div>

    <div class="form-group required">
        <label class="control-label" for="nama_unit">Nama Unit</label>
        <input type="text" id="nama_unit" name="nama_unit" class="form-control" maxlength="255"
               value="{{ old('nama_unit', $unitKerja->nama_unit ?? '') }}"
               required autofocus
               placeholder="Contoh: Direktorat Perizinan Fasilitas Radiasi dan Zat Radioaktif">
    </div>

    <div class="form-group">
        <label class="control-label" for="tugas">Tugas</label>
        <textarea id="tugas" name="tugas" class="form-control" rows="4"
                  placeholder="Ringkasan tugas pokok dan fungsi unit kerja...">{{ old('tugas', $unitKerja->tugas ?? '') }}</textarea>
        <span class="form-hint">Otomatis ditarik dan ditampilkan pula pada kartu pimpinan yang terhubung ke unit kerja ini.</span>
    </div>
</div>

<div class="box-footer clearfix">
    <button type="submit" class="btn btn-primary btn-flat pull-right">
        <i class="fa fa-save"></i> Simpan Unit Kerja
    </button>
    <a href="{{ route('admin.unit-kerja.index') }}" class="btn btn-default btn-flat">Batal</a>
</div>
