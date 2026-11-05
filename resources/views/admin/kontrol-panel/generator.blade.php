@extends('admin.layout')

@section('title', 'Kontrol Panel · Generator')

@section('content')
    <x-admin.page-header title="Kontrol Panel" active="Generator" />

    <section class="content">
        @include('admin.kontrol-panel._placeholder', [
            'ikon' => 'fa-magic',
            'judul' => 'Generator',
            'keterangan' => 'Alat bantu pembuat kode dari struktur tabel. Belum dihubungkan ke database.',
        ])
    </section>
@endsection
