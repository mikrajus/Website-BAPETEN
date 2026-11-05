@extends('admin.layout')

@section('title', 'Tambah Status Berita')

@section('content')
        <x-admin.page-header
            title="Tambah Status Berita"
            parent="Status Berita"
            parent-route="admin.post-status.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Status Berita</h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-status.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.post-status.store') }}" method="POST">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama_status">Nama Status</label>
                        <input type="text" id="nama_status" name="nama_status" class="form-control" value="{{ old('nama_status') }}" required autofocus
                               placeholder="Contoh: publish, draft, close, deleted">
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Status
            </button>
            <a href="{{ route('admin.post-status.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection