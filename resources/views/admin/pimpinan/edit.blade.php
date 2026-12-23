@extends('admin.layout')

@section('title', 'Edit Pimpinan')

@section('content')
<x-admin.page-header
    title="Edit Pimpinan"
    parent="Daftar Pimpinan"
    parent-route="admin.pimpinan.index"
/>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Pimpinan <small class="t-sub">#{{ $pimpinan->id }}</small></h3>
            <div class="box-tools">
                <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('admin.pimpinan.update', $pimpinan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.pimpinan._form', ['pimpinan' => $pimpinan])
        </form>
    </div>
</section>
@endsection

@section('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/admin/pimpinan-form.js') }}"></script>
    @include('admin.partials.gambar-unggah-script')
    @include('admin.posts._editor-script')
@endsection
