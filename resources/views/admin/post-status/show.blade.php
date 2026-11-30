@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Detail Status Berita')

@section('content')
        <x-admin.page-header
            title="Detail Status Berita"
            parent="Status Berita"
            parent-route="admin.post-status.index"
        />

        <section class="content">

@if ($beritas->total() > 0)
    <div class="info-daftar">
        Menampilkan {{ $beritas->firstItem() }}&ndash;{{ $beritas->lastItem() }} dari {{ number_format($beritas->total()) }} berita berstatus &ldquo;{{ $status->nama_status }}&rdquo;
    </div>
@endif

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-flag"></i> {{ $status->nama_status }}</h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-status.edit', $status->id) }}" class="btn btn-warning btn-sm btn-flat">
                <i class="fa fa-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.post-status.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th class="w-160">Kategori</th>
                        <th class="w-160 t-align-c">Tayang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($beritas as $b)
                        @php $w = Html::waktu($b->tgl_tayang ?: $b->created_at); @endphp
                        <tr>
                            <td class="t-strong">
                                <a href="{{ route('admin.posts.show', $b->id) }}">{{ Html::excerpt($b->judul, 80) }}</a>
                            </td>
                            <td>
                                @if ($b->kategori)
                                    <span class="label label-primary">{{ $b->kategori->nama_kategori }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="t-align-c waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-file-text-o"></i></div>
                                    <p>Belum ada berita dengan status ini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($beritas->lastPage() > 1)
        <div class="box-footer clearfix small">
            <div class="pull-right mt-n6">
                {{ $beritas->links() }}
            </div>
            <span class="muted-12">Menampilkan {{ $beritas->firstItem() }}&ndash;{{ $beritas->lastItem() }} dari {{ number_format($beritas->total()) }} berita</span>
        </div>
    @endif
</div>
        </section>
@endsection