@extends('admin.layout')

@section('title', 'Edit Menu Utama')

@section('content')
        <x-admin.page-header
            title="Edit Menu Utama"
            parent="Menu Utama"
            parent-route="admin.main-menu.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Menu Utama <small class="t-sub">#{{ $mainMenu->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.main-menu.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.main-menu.update', $mainMenu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $mainMenu->nama) }}" required autofocus>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama_en">Nama Inggris</label>
                        <input type="text" id="nama_en" name="nama_en" class="form-control" value="{{ old('nama_en', $mainMenu->nama_en) }}" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $mainMenu->slug) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="parent_id">Parent</label>
                        <select id="parent_id" name="parent_id" class="form-control">
                            <option value="">-- Tanpa Parent --</option>
                            @foreach ($parents as $p)
                                <option value="{{ $p->id }}" {{ old('parent_id', $mainMenu->parent_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="url">Url</label>
                <input type="text" id="url" name="url" class="form-control" value="{{ old('url', $mainMenu->url) }}">
                <span class="form-hint">Tambahkan # jika data memiliki sub-menu. contoh: Publikasi, urlnya #publikasi</span>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group" data-gambar-unggah>
                        <label class="control-label" for="icon">Icon</label>
                        <input type="file" id="icon" name="icon" class="form-control" accept="image/*" data-gambar-input>
                        @php($iconLama = $mainMenu->icon && \App\Support\MediaUrl::isImage($mainMenu->icon) ? \App\Support\MediaUrl::src($mainMenu->icon, 'main_menu') : null)
                        @if ($mainMenu->icon)
                            <span class="form-hint">Icon saat ini: <code>{{ $mainMenu->icon }}</code> — pilih file baru untuk mengganti.</span>
                        @else
                            <span class="form-hint">Unggah ikon menu (PNG/JPG). Jika kosong, ikon menu induk digunakan.</span>
                        @endif
                        @if ($iconLama)
                            <div class="gambar-unggah-prev" data-gambar-lama>
                                <img class="gambar-unggah-img" src="{{ $iconLama }}" alt="Ikon saat ini">
                                <span class="gambar-unggah-label">Ikon saat ini</span>
                            </div>
                        @endif
                        <div class="gambar-unggah-prev" data-gambar-prev hidden>
                            <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau ikon">
                            <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan ikon">
                                <i class="fa fa-times"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    @php($palet = ['#e74c3c', '#e67e22', '#f1c40f', '#2ecc71', '#1abc9c', '#3498db', '#3c8dbc', '#9b59b6', '#34495e', '#7f8c8d', '#000000', '#ffffff'])
                    <div class="form-group">
                        <label class="control-label" for="color">Warna</label>
                        <div class="warna-baris">
                            <button type="button" id="warna_konci" class="warna-konci" aria-haspopup="true" aria-expanded="false" title="Pilih warna">
                                <span class="warna-sampel" id="warna_sampel"></span>
                                <span class="warna-caret"></span>
                            </button>
                            <input type="text" id="color" name="color" class="form-control" value="{{ old('color', $mainMenu->color) }}" placeholder="#3c8dbc">
                            <div class="warna-popover" id="warna_popover" hidden>
                                @foreach ($palet as $w)
                                    <button type="button" class="swatch" data-warna="{{ $w }}" style="background:{{ $w }};" title="{{ $w }}"></button>
                                @endforeach
                            </div>
                        </div>
                        <span class="form-hint">Klik tombol warna untuk memilih, atau tulis kode hex (mis. #3c8dbc).</span>
                    </div>
                </div>
            </div>

            <div class="form-group required">
                <label class="control-label">Status</label>
                <div class="radio-satu-baris">
                    <label class="radio-inline">
                        <input type="radio" name="status" value="1" {{ (string) old('status', $mainMenu->status) === '1' ? 'checked' : '' }}>
                        Aktif
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="status" value="0" {{ (string) old('status', $mainMenu->status) === '0' ? 'checked' : '' }}>
                        Nonaktif
                    </label>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.main-menu.index') }}" class="btn btn-default btn-flat">
                <i class="fa fa-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>
        </section>
@endsection

@section('scripts')
<script>
(function () {
    var teks = document.getElementById('color');
    var tombol = document.getElementById('warna_konci');
    var popover = document.getElementById('warna_popover');
    var sampel = document.getElementById('warna_sampel');
    if (!teks || !tombol || !popover || !sampel) { return; }
    var hex = /^#[0-9a-fA-F]{6}$/;
    var swatches = popover.querySelectorAll('.swatch');

    function tandai() {
        var v = (teks.value || '').trim().toLowerCase();
        sampel.style.background = hex.test(v) ? v : '#ffffff';
        Array.prototype.forEach.call(swatches, function (s) {
            s.classList.toggle('aktif', s.getAttribute('data-warna').toLowerCase() === v);
        });
    }
    function buka(b) {
        popover.hidden = !b;
        tombol.setAttribute('aria-expanded', b ? 'true' : 'false');
    }

    tombol.addEventListener('click', function (e) {
        e.stopPropagation();
        buka(popover.hidden);
    });
    Array.prototype.forEach.call(swatches, function (s) {
        s.addEventListener('click', function (e) {
            e.stopPropagation();
            teks.value = s.getAttribute('data-warna');
            tandai();
            buka(false);
        });
    });
    teks.addEventListener('input', tandai);
    document.addEventListener('click', function (e) {
        if (!popover.hidden && !popover.contains(e.target) && !tombol.contains(e.target)) { buka(false); }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { buka(false); } });
    tandai();
})();
    </script>
    @include('admin.partials.gambar-unggah-script')
@endsection
