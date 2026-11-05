@extends('admin.layout')

@section('title', 'Edit Status Berita')

@section('content')
        <x-admin.page-header
            title="Edit Status Berita"
            parent="Status Berita"
            parent-route="admin.post-status.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Status Berita <small class="t-sub">#{{ $status->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-status.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.post-status.update', $status->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="nama_status">Nama Status</label>
                        <input type="text" id="nama_status" name="nama_status" class="form-control" value="{{ old('nama_status', $status->nama_status) }}" required autofocus>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.post-status.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection