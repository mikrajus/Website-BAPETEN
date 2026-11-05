@extends('admin.layout')

@section('title', 'Status Berita')

@section('content')
        <x-admin.page-header title="Status Berita" />

        <section class="content">

@if ($statuses->count() > 0)
    @php
        $warnaStatus = ['bg-blue', 'bg-green', 'bg-yellow', 'bg-navy', 'bg-aqua', 'bg-orange', 'bg-red', 'bg-maroon'];
    @endphp
    <div class="row">
        @foreach ($statuses as $s)
            @php $jumlah = (int) ($counts[$s->id] ?? 0); @endphp
            <div class="col-xs-6 col-md-3">
                <div class="small-box statis {{ $warnaStatus[$loop->index % count($warnaStatus)] }}">
                    <div class="inner">
                        <h3>{{ number_format($jumlah) }}</h3>
                        <p>{{ ucfirst($s->nama_status) }}</p>
                    </div>
                    <i class="fa fa-flag icon"></i>
                </div>
            </div>
        @endforeach
    </div>
@endif

@if ($statuses->count() > 0)
    <div class="info-daftar">
        Menampilkan {{ $statuses->count() }} status &middot; total {{ number_format($statuses->sum(fn ($s) => (int) ($counts[$s->id] ?? 0))) }} berita
    </div>
@endif

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-flag"></i> Daftar Status Berita</h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-status.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Status
            </a>
        </div>
    </div>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-60">no</th>
                        <th>Nama Status</th>
                        <th class="w-150 t-align-c">Jumlah Berita</th>
                        <th class="w-230 t-align-c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($statuses as $s)
                        @php $total = (int) ($counts[$s->id] ?? 0); @endphp
                        <tr>
                            <td class="nomor">{{ $loop->index + 1 }}</td>
                            <td class="t-strong">
                                <a href="{{ route('admin.post-status.show', $s->id) }}">{{ $s->nama_status }}</a>
                            </td>
                            <td class="t-align-c">
                                @if ($total > 0)
                                    <a href="{{ route('admin.posts.index', ['status_id' => $s->id]) }}"
                                       class="label label-info" title="Lihat daftar berita berstatus ini">{{ number_format($total) }}</a>
                                @else
                                    <span class="label label-default">0</span>
                                @endif
                            </td>
                            <td class="t-align-c">
                                <div class="aksi-tengah">
                                    <a href="{{ route('admin.post-status.show', $s->id) }}" class="btn btn-info btn-sm btn-flat"
                                       title="Lihat daftar berita berstatus ini">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.post-status.edit', $s->id) }}" class="btn btn-warning btn-sm btn-flat"
                                       title="Ubah nama status ini">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    @if ($total === 0)
                                        <form action="{{ route('admin.post-status.destroy', $s->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus status &quot;{{ addslashes($s->nama_status) }}&quot;? Status ini belum dipakai berita apa pun.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus status ini">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span title="Status dipakai {{ number_format($total) }} berita, jadi tidak bisa dihapus. Pindahkan berita itu ke status lain terlebih dahulu.">
                                            <button type="button" class="btn btn-default btn-sm btn-flat pe-none" disabled>
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-flag"></i></div>
                                    <p>Tidak ada status berita</p>
                                    <span>Tambahkan status baru dari tombol "Tambah Status".</span>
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