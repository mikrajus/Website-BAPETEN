@extends('layouts.public')

@section('title', 'Syarat dan Kondisi — BAPETEN')

@section('content')
    <x-public.page-hero
        :title="$syaratData['title'] ?? 'Syarat dan Kondisi Penggunaan Portal Resmi BAPETEN'"
        subtitle="Ketentuan hukum, hak cipta, dan kebijakan privasi penggunaan situs web resmi Badan Pengawas Tenaga Nuklir."
        section-class="terms-hero"
    />

    <section class="terms-body">
        <div class="container">
            @if(!empty($syaratData['content_html']))
                <div class="terms-card">
                    {!! $syaratData['content_html'] !!}
                </div>
            @endif
        </div>
    </section>
@endsection
