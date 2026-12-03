@extends('admin.layout')

@section('title', 'Tambah Kategori Berita')

@section('content')
        <x-admin.page-header
            title="Tambah Kategori Berita"
            parent="Kategori Berita"
            parent-route="admin.post-kategori.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Kategori Berita</h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.post-kategori.store') }}" method="POST">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama_kategori">Nama Kategori (Indonesia)</label>
                        <input type="text" id="nama_kategori" name="nama_kategori" class="form-control"
                               value="{{ old('nama_kategori') }}" maxlength="32" required autofocus>
                        <span class="form-hint">
                            Muncul sebagai pilihan pada dropdown &ldquo;Kategori&rdquo; di form berita. Maksimal 32 karakter.
                        </span>
                        @error('nama_kategori')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="nama_kategori_en">Category Name (English)</label>
                        <input type="text" id="nama_kategori_en" name="nama_kategori_en" class="form-control"
                               value="{{ old('nama_kategori_en') }}" maxlength="128" placeholder="Example: Press Release">
                        <span class="form-hint">Opsional. Ditampilkan saat portal dalam mode English.</span>
                        @error('nama_kategori_en')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group required">
                <label class="control-label">Status</label>
                <div class="radio-satu-baris">
                    <label class="radio-inline">
                        <input type="radio" name="is_active" value="1"
                               {{ (string) old('is_active', '1') === '1' ? 'checked' : '' }}>
                        Aktif
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="is_active" value="0"
                               {{ (string) old('is_active', '1') === '0' ? 'checked' : '' }}>
                        Nonaktif
                    </label>
                </div>
                <span class="form-hint">
                    Kategori nonaktif disembunyikan dari pilihan saat menambah atau mengubah berita.
                </span>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Kategori
            </button>
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection
