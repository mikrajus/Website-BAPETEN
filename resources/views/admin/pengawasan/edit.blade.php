@extends('admin.layout')

@section('title', 'Edit Data Pengawasan')

@section('content')
        <x-admin.page-header
            title="Edit Data Pengawasan"
            parent="Data Pengawasan"
            parent-route="admin.pengawasan.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Data Pengawasan <small class="t-sub">#{{ $pengawasan->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.pengawasan.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.pengawasan.update', $pengawasan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group required">
                        <label class="control-label" for="title">Judul</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $pengawasan->title) }}" required autofocus>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label" for="order">Urutan</label>
                        <input type="number" id="order" name="order" class="form-control" value="{{ old('order', $pengawasan->order) }}" min="0">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $pengawasan->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="control-label">Tipe Konten</label>
                <div class="checkbox">
                    <label>
                        <input type="radio" name="type" value="0" {{ old('type', $pengawasan->type) == '0' ? 'checked' : '' }}>
                        Gambar
                    </label>
                    <label class="ml-20">
                        <input type="radio" name="type" value="1" {{ old('type', $pengawasan->type) == '1' ? 'checked' : '' }}>
                        Video
                    </label>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="video_url">URL Video</label>
                        <input type="text" id="video_url" name="video_url" class="form-control" value="{{ old('video_url', $pengawasan->video_url) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="file">Nama File</label>
                        <input type="text" id="file" name="file" class="form-control" value="{{ old('file', $pengawasan->file) }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="url">URL Tautan</label>
                <input type="text" id="url" name="url" class="form-control" value="{{ old('url', $pengawasan->url) }}">
            </div>

            <div class="form-group">
                <div class="checkbox d-ib mr-25">
                    <label>
                        <input type="checkbox" name="is_upload" value="1" {{ old('is_upload', $pengawasan->is_upload) ? 'checked' : '' }}>
                        Ini file upload
                    </label>
                </div>
                <div class="checkbox d-ib">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengawasan->is_active) ? 'checked' : '' }}>
                        Aktifkan
                    </label>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.pengawasan.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection