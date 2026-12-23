@extends('admin.layout')

@section('title', 'Tambah Unit Kerja')

@section('content')
<x-admin.page-header
    title="Tambah Unit Kerja"
    parent="Daftar Unit Kerja"
    parent-route="admin.unit-kerja.index"
/>

<section class="content">
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-plus-circle"></i> Tambah Unit Kerja Baru</h3>
            <div class="box-tools">
                <a href="{{ route('admin.unit-kerja.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('admin.unit-kerja.store') }}" method="POST">
            @csrf
            @include('admin.unit-kerja._form')
        </form>
    </div>
</section>
@endsection
