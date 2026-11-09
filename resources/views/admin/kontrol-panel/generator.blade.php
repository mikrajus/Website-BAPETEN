@extends('admin.layout')

@section('title', 'Kontrol Panel · Generator')

@section('content')
    <x-admin.page-header title="Kontrol Panel" active="Generator" />

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-magic"></i> Generator</h3>
            </div>
            <div class="box-body">
                <div class="callout callout-info" style="margin-bottom:0;">
                    <h4><i class="icon fa fa-info-circle"></i> Informasi</h4>
                    <p>Alat bantu pembuat kode dari struktur tabel.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
