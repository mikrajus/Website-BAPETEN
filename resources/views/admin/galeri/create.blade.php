@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Tambah Album Galeri')

@section('content')
        <x-admin.page-header
            title="Tambah Album Galeri"
            parent="Galeri Media"
            parent-route="admin.galeri.index"
        />

        <section class="content">

<div class="box box-success">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Album Galeri</h3>
        <div class="box-tools">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('admin.galeri.store') }}" method="POST">
        @csrf
        <div class="box-body pt-18">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group required">
                        <label class="control-label" for="name">Nama Album</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="{{ old('name') }}" required autofocus placeholder="Contoh: Kegiatan BAPETEN 2026">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label" for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="post_id">Terkait Berita (opsional)</label>
                        <select id="post_id" name="post_id" class="form-control">
                            <option value="">-- Tanpa Berita --</option>
                            @foreach ($posts as $p)
                                <option value="{{ $p->id }}" {{ old('post_id') == $p->id ? 'selected' : '' }}>
                                    {{ Html::excerpt($p->judul, 90, '...') ?: '(tanpa judul)' }} &mdash; #{{ $p->id }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Pilih berita yang relevan dengan album ini (opsional).</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer clearfix">
            <button type="submit" class="btn btn-primary btn-flat pull-right">
                <i class="fa fa-save"></i> Simpan Album
            </button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-default btn-flat">Batal</a>
        </div>
    </form>
</div>
        </section>
@endsection