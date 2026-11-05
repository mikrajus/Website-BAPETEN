@extends('admin.layout')

@section('title', 'Tambah Video')

@section('content')
        <x-admin.page-header
            title="Tambah Video"
            parent="Video"
            parent-route="admin.video.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Video</h3>
        <div class="box-tools">
            <a href="{{ route('admin.video.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.video.store') }}" method="POST">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group required">
                        <label class="control-label" for="title">Judul Video</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required autofocus>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5">
                    <div class="form-group required">
                        <label class="control-label" for="url">URL Video</label>
                        <input type="text" id="url" name="url" class="form-control" value="{{ old('url') }}" required placeholder="https://...">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label" for="order">Urutan Tampil</label>
                        <input type="number" id="order" name="order" class="form-control" value="{{ old('order', 0) }}" min="0">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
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
                <span class="form-hint">Video aktif akan ditampilkan di halaman publik.</span>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Video
            </button>
            <a href="{{ route('admin.video.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection