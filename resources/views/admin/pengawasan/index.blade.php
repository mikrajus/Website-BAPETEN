@use('App\Support\Html')
@extends('admin.layout')

@section('title', 'Data Pengawasan')

@section('content')
        <x-admin.page-header title="Data Pengawasan" />

        <section class="content">

<div class="row">
    <div class="col-xs-6 col-md-6">
        <a href="{{ route('admin.pengawasan.index', ['status' => 'aktif']) }}" title="Tampilkan data pengawasan yang aktif saja">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>{{ $statistik['aktif'] }}</h3>
                    <p>Aktif</p>
                </div>
                <i class="fa fa-check icon"></i>
                <span class="small-box-footer">
                    @if ($status === 'aktif')
                        Sedang tampil
                    @else
                        Tampilkan <i class="fa fa-arrow-circle-right"></i>
                    @endif
                </span>
            </div>
        </a>
    </div>
    <div class="col-xs-6 col-md-6">
        <a href="{{ route('admin.pengawasan.index', ['status' => 'nonaktif']) }}" title="Tampilkan data pengawasan yang tidak aktif saja">
            <div class="small-box bg-navy">
                <div class="inner">
                    <h3>{{ $statistik['nonaktif'] }}</h3>
                    <p>Tidak aktif</p>
                </div>
                <i class="fa fa-ban icon"></i>
                <span class="small-box-footer">
                    @if ($status === 'nonaktif')
                        Sedang tampil
                    @else
                        Tampilkan <i class="fa fa-arrow-circle-right"></i>
                    @endif
                </span>
            </div>
        </a>
    </div>
</div>

<div class="info-daftar">
    Menampilkan {{ number_format($pengawasans->count()) }} data
    @if ($status === 'aktif')
        aktif
    @elseif ($status === 'nonaktif')
        tidak aktif
    @else
        (semua status)
    @endif
    &middot; total {{ number_format($statistik['total']) }} data
    @if ($status !== 'semua')
        &middot; <a href="{{ route('admin.pengawasan.index', ['status' => 'semua']) }}">Lihat semua</a>
    @endif
</div>

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-search"></i> Daftar Data Pengawasan</h3>
        <div class="box-tools">
            <a href="{{ route('admin.pengawasan.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-60">#</th>
                        <th>Title</th>
                        <th>File</th>
                        <th>Url</th>
                        <th class="w-160">Created At</th>
                        <th class="w-150 t-align-c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengawasans as $p)
                        @php
                            $w = Html::waktu($p->created_at);
                        @endphp
                        <tr>
                            <td><code>#{{ $p->id }}</code></td>
                            <td class="t-strong">
                                {{ Str::limit($p->title, 80) }}
                                @if ($p->description)
                                    <div class="t-sub">{{ Html::excerpt($p->description, 100) }}</div>
                                @endif
                            </td>
                            <td>
                                @if (filled($p->file))
                                    <span class="muted">{{ Str::limit($p->file, 40) }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if (filled($p->url) && $p->url !== '#')
                                    <a href="{{ $p->url }}" target="_blank" rel="noopener" class="t-url" title="{{ $p->url }}">{{ Str::limit($p->url, 40) }}</a>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                            <td class="t-align-c">
                                <div class="btn-group">
                                    <a href="{{ route('admin.pengawasan.edit', $p->id) }}" class="btn btn-warning btn-xs">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <form class="d-ib m-0" action="{{ route('admin.pengawasan.destroy', $p->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data pengawasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-search"></i></div>
                                    <p>
                                        @if ($status === 'aktif')
                                            Belum ada data pengawasan aktif
                                        @elseif ($status === 'nonaktif')
                                            Belum ada data pengawasan tidak aktif
                                        @else
                                            Tidak ada data pengawasan
                                        @endif
                                    </p>
                                    <span>Tambahkan data pengawasan baru dari tombol "Tambah Data".</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
        </section>
@endsection