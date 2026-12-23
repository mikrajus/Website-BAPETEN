@extends('admin.layout')

@section('title', 'Edit Unit Kerja')

@section('content')
<x-admin.page-header
    title="Edit Unit Kerja"
    parent="Daftar Unit Kerja"
    parent-route="admin.unit-kerja.index"
/>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-pencil"></i> Edit Unit Kerja <small class="t-sub">#{{ $unitKerja->id }}</small></h3>
            <div class="box-tools">
                <a href="{{ route('admin.unit-kerja.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('admin.unit-kerja.update', $unitKerja->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.unit-kerja._form', ['unitKerja' => $unitKerja])
        </form>
    </div>
</section>
@endsection
