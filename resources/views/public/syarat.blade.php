@extends('layouts.public')

@section('title', __('portal.syarat.page_title'))

@section('content')
    <x-public.page-hero
        :title="$syaratData['title'] ?? __('portal.syarat.title')"
        :subtitle="__('portal.syarat.subtitle')"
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
