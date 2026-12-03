@extends('admin.layout')

@section('title', 'Edit Kategori Berita')

@section('content')
        @php $dipakai = (int) $kategori->jumlah_berita; @endphp

        <x-admin.page-header
            title="Edit Kategori Berita"
            parent="Kategori Berita"
            parent-route="admin.post-kategori.index"
            active="Edit {{ $kategori->nama_kategori }}"
        />

        <section class="content">

            @if ($dipakai > 0)
                <div class="callout callout-warning">
                    <i class="fa fa-exclamation-triangle"></i>
                    Kategori ini dipakai oleh <strong>{{ number_format($dipakai) }} berita</strong>.
                    Mengganti nama tidak akan mengubah berita yang sudah ada.
                    <a href="{{ route('admin.post-kategori.show', $kategori->id) }}" class="btn btn-xs btn-flat btn-warning">Lihat daftarnya</a>
                </div>
            @endif

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-pencil"></i> Edit Kategori Berita <small class="t-sub">#{{ $kategori->id }}</small>
        </h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-kategori.show', $kategori->id) }}" class="btn btn-info btn-sm btn-flat">
                <i class="fa fa-eye"></i> Lihat
            </a>
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.post-kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama_kategori">Nama Kategori (Indonesia)</label>
                        <input type="text" id="nama_kategori" name="nama_kategori" class="form-control"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}" maxlength="32" required autofocus>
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
                               value="{{ old('nama_kategori_en', $kategori->nama_kategori_en) }}" maxlength="128" placeholder="Example: Press Release">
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
                               {{ (string) old('is_active', $kategori->is_active) === '1' ? 'checked' : '' }}>
                        Aktif
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="is_active" value="0"
                               {{ (string) old('is_active', $kategori->is_active) !== '1' ? 'checked' : '' }}>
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
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection
