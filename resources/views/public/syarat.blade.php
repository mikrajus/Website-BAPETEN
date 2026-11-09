@extends('layouts.public')

@section('title', 'Syarat dan Kondisi — BAPETEN')

@section('content')
    <x-public.page-hero
        title="Syarat dan Kondisi Penggunaan Portal Resmi BAPETEN"
        subtitle="Ketentuan hukum, hak cipta, dan kebijakan privasi penggunaan situs web resmi Badan Pengawas Tenaga Nuklir."
        section-class="terms-hero"
    />

    <section class="terms-body">
        <div class="container">
            <div class="terms-card">
                <ol class="terms-list">
                    @foreach($termsItems as $idx => $term)
                        <li>
                            <div class="t-num">{{ $idx + 1 }}</div>
                            <div class="t-text">
                                <h4>{{ $term['title'] }}</h4>
                                <p>{{ $term['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
@endsection
