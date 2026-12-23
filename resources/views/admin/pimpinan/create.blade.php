@extends('admin.layout')

@section('title', 'Tambah Pimpinan')

@section('content')
<x-admin.page-header
    title="Tambah Pimpinan"
    parent="Daftar Pimpinan"
    parent-route="admin.pimpinan.index"
/>

<section class="content">
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Pimpinan Baru</h3>
            <div class="box-tools">
                <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('admin.pimpinan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.pimpinan._form')
        </form>
    </div>
</section>
@endsection

@section('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/admin/pimpinan-form.js') }}"></script>
    @include('admin.partials.gambar-unggah-script')
    @include('admin.posts._editor-script')
@endsection
