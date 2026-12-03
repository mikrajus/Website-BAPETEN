@extends('admin.layout')

@section('title', 'Tambah Slider')

@section('content')
        <x-admin.page-header
            title="Tambah Slider"
            parent="Banner Slider"
            parent-route="admin.sliders.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Banner Slider</h3>
        <div class="box-tools">
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="title">Judul Slider (Indonesia)</label>
                        <input type="text" id="title" name="title" class="form-control"
                               value="{{ old('title') }}" required autofocus placeholder="Judul banner...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="title_en">Slider Title (English)</label>
                        <input type="text" id="title_en" name="title_en" class="form-control"
                               value="{{ old('title_en') }}" placeholder="Banner title in English...">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="description">Deskripsi (Indonesia)</label>
                        <textarea id="description" name="description" class="form-control" rows="3"
                                  placeholder="Deskripsi singkat slider...">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="description_en">Description (English)</label>
                        <textarea id="description_en" name="description_en" class="form-control" rows="3"
                                  placeholder="Short slider description in English...">{{ old('description_en') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="url">URL Tautan</label>
                <input type="text" id="url" name="url" class="form-control" value="{{ old('url') }}" placeholder="https://...">
                <span class="form-hint">Tujuan saat banner diklik (opsional).</span>
            </div>

            <div class="form-group required">
                <label class="control-label">Tipe Konten</label>
                <div class="radio-satu-baris">
                    <label class="radio-inline">
                        <input type="radio" name="type" value="0" class="pilih-tipe" {{ old('type', '0') == '0' ? 'checked' : '' }}>
                        Gambar
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="type" value="1" class="pilih-tipe" {{ old('type') == '1' ? 'checked' : '' }}>
                        Video
                    </label>
                </div>
            </div>

            @php($tipe = (string) old('type', '0'))
            <div class="form-group" data-saat="0" data-gambar-unggah style="{{ $tipe === '0' ? '' : 'display:none;' }}">
                <label class="control-label" for="file_gambar">Pilih File Gambar</label>
                <input type="file" id="file_gambar" name="file_gambar" class="form-control" accept="image/*" data-gambar-input>
                <span class="form-hint">Gambar banner (JPG/PNG/GIF/WEBP). Maksimal 6 MB.</span>
                <div class="gambar-unggah-prev" data-gambar-prev hidden>
                    <img class="gambar-unggah-img" data-gambar-thumb alt="Pratinjau gambar">
                    <button type="button" class="gambar-unggah-hapus" data-gambar-hapus title="Batalkan pilihan gambar">
                        <i class="fa fa-times"></i> Hapus
                    </button>
                </div>
            </div>

            <div class="form-group" data-saat="1" style="{{ $tipe === '1' ? '' : 'display:none;' }}">
                <label class="control-label" for="video_url">URL Video</label>
                <input type="text" id="video_url" name="video_url" class="form-control"
                       value="{{ old('video_url') }}" placeholder="https://www.youtube.com/embed/...">
                <span class="form-hint">Alamat video yang akan diputar (opsional).</span>
            </div>

            <div class="form-group required">
                <label class="control-label">Status</label>
                <div class="radio-satu-baris">
                    <label class="radio-inline">
                        <input type="radio" name="is_active" value="1" {{ (string) old('is_active', '1') === '1' ? 'checked' : '' }}>
                        Aktif
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="is_active" value="0" {{ (string) old('is_active', '1') === '0' ? 'checked' : '' }}>
                        Nonaktif
                    </label>
                </div>
                <span class="form-hint">Slider aktif akan ditampilkan di halaman publik.</span>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Slider
            </button>
            <a href="{{ route('admin.sliders.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection

@section('scripts')
<script>
(function () {
    var radio = document.querySelectorAll('.pilih-tipe');
    var grup = document.querySelectorAll('[data-saat]');

    function terapkan() {
        var tipe = '0';
        Array.prototype.forEach.call(radio, function (r) { if (r.checked) { tipe = r.value; } });
        Array.prototype.forEach.call(grup, function (g) {
            g.style.display = (g.getAttribute('data-saat') === tipe) ? '' : 'none';
        });
    }

    Array.prototype.forEach.call(radio, function (r) { r.addEventListener('change', terapkan); });
    terapkan();
})();
</script>
@include('admin/partials/gambar-unggah-script')
@endsection