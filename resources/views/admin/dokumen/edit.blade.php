@extends('admin.layout')

@section('title', 'Edit Kelompok Dokumen')

@section('content')
        <x-admin.page-header
            title="Edit Kelompok Dokumen"
            parent="Kelompok Dokumen"
            parent-route="admin.dokumen.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Kelompok Dokumen <small class="t-sub">#{{ $dokumen->id }}</small></h3>
        <div class="box-tools">
            <a href="{{ route('admin.dokumen.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.dokumen.update', $dokumen->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group required">
                        <label class="control-label" for="GroupId">Nama Group</label>
                        <input type="text" id="GroupId" name="GroupId" class="form-control" value="{{ old('GroupId', $dokumen->GroupId) }}" required autofocus
                               placeholder="Masukkan nama kelompok dokumen">
                        <span class="form-hint">Tersimpan ke kolom <code>GroupId</code> pada tabel <code>daf_document_group</code>.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label" for="user_id">User ID Pengelola</label>
                        <input type="number" id="user_id" name="user_id" class="form-control" value="{{ old('user_id', $dokumen->user_id) }}" min="1">
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Group
            </button>
            <a href="{{ route('admin.dokumen.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection