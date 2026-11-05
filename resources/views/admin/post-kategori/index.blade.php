@use('App\Models\PostKategori')
@use('App\Support\Html')
@use('Illuminate\Support\Arr')
@extends('admin.layout')

@section('title', 'Kategori Berita')

@section('content')
        @php
            $statusFilter = [
                'semua'     => 'Semua kategori',
                'aktif'     => 'Aktif saja',
                'nonaktif'  => 'Nonaktif saja',
                'terpakai'  => 'Sudah dipakai berita',
                'kosong'    => 'Belum ada berita',
            ];
            $hapusFilter = fn (string $key) => route('admin.post-kategori.index', Arr::except(request()->query(), [$key, 'page']));
            $filterKe    = fn (string $status) => route('admin.post-kategori.index', array_merge(
                Arr::except(request()->query(), ['status']),
                ['status' => $status]
            ));
        @endphp

        <x-admin.page-header title="Kategori Berita" />

        <section class="content">

<div class="row">
    <div class="col-xs-6 col-md-3">
        <a href="{{ route('admin.post-kategori.index') }}" title="Semua kategori berita">
            <div class="small-box bg-blue">
                <div class="inner">
                    <h3>{{ $statistik['total'] }}</h3>
                    <p>Total kategori</p>
                </div>
                <i class="fa fa-tags icon"></i>
                <span class="small-box-footer">Lihat semua <i class="fa fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>
    <div class="col-xs-6 col-md-3">
        <a href="{{ $filterKe('aktif') }}" title="Tampilkan kategori aktif saja">
            <div class="small-box bg-green">
                <div class="inner">
                    <h3>{{ $statistik['aktif'] }}</h3>
                    <p>Aktif</p>
                </div>
                <i class="fa fa-check icon"></i>
                <span class="small-box-footer">Tampilkan <i class="fa fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>
    <div class="col-xs-6 col-md-3">
        <a href="{{ $filterKe('nonaktif') }}" title="Tampilkan kategori nonaktif saja">
            <div class="small-box bg-navy">
                <div class="inner">
                    <h3>{{ $statistik['nonaktif'] }}</h3>
                    <p>Nonaktif</p>
                </div>
                <i class="fa fa-ban icon"></i>
                <span class="small-box-footer">Tampilkan <i class="fa fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>
    <div class="col-xs-6 col-md-3">
        <a href="{{ $filterKe('kosong') }}" title="Tampilkan kategori yang belum punya berita">
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h3>{{ $statistik['kosong'] }}</h3>
                    <p>Kosong</p>
                </div>
                <i class="fa fa-inbox icon"></i>
                <span class="small-box-footer">Tampilkan <i class="fa fa-arrow-circle-right"></i></span>
            </div>
        </a>
    </div>
</div>

    @if ($kategoris->total() > 0)
        <div class="info-daftar">
            Menampilkan {{ $kategoris->firstItem() }}&ndash;{{ $kategoris->lastItem() }} dari
            {{ $kategoris->total() }} kategori &middot; total {{ number_format($statistik['totalBerita']) }} berita
        </div>
    @endif

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-tags"></i> Daftar Kategori Berita</h3>
        <div class="box-tools">
            <a href="{{ route('admin.post-kategori.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Kategori
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.post-kategori.index') }}" class="box-header with-border py-10">
        <div class="row baris-flex-end">
            <div class="flex-220">
                <label class="control-label fs-12" for="q">Cari kategori</label>
                <input type="text" id="q" name="q" class="form-control" value="{{ $filters['q'] }}"
                       placeholder="Ketik nama kategori&hellip;">
            </div>

            <div class="flex-none">
                <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Cari</button>
                <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-flat">Reset</a>
            </div>
        </div>
    </form>

    @if ($adaFilter)
        <div class="box-header with-border bar-filter">
            <span class="t-sub d-inline mr-6">Filter aktif:</span>
            @if ($filters['q'] !== '')
                <a href="{{ $hapusFilter('q') }}" class="label label-primary" title="Klik untuk buang filter ini">&times; Cari: &ldquo;{{ $filters['q'] }}&rdquo;</a>
            @endif
            @if ($filters['status'] !== 'semua')
                <a href="{{ $hapusFilter('status') }}" class="label label-info" title="Klik untuk buang filter ini">&times; {{ $statusFilter[$filters['status']] }}</a>
            @endif
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-xs btn-default btn-flat">Reset semua</a>
        </div>
    @endif

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-60">no</th>
                        <th>Nama Kategori</th>
                        <th class="w-150 t-align-c">Jumlah Berita</th>
                        <th class="w-150">Status</th>
                        <th class="w-230">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $k)
                        @php $total = (int) $k->total_berita; @endphp
                        <tr>
                            <td class="nomor">{{ $kategoris->firstItem() + $loop->index }}</td>
                            <td class="t-strong">
                                <a href="{{ route('admin.post-kategori.show', $k->id) }}">{{ $k->nama_kategori }}</a>
                            </td>
                            <td class="t-align-c">
                                @if ($total > 0)
                                    <a href="{{ route('admin.posts.index', ['kategori_id' => $k->id]) }}"
                                       class="label label-info" title="Lihat daftar berita kategori ini">{{ number_format($total) }}</a>
                                @else
                                    <span class="label label-default">0</span>
                                @endif
                            </td>
                            <td>
                                @include('admin.partials.toggle-status', [
                                    'route' => route('admin.post-kategori.toggle', $k->id),
                                    'aktif' => (string) $k->is_active === '1',
                                    'title' => (string) $k->is_active === '1'
                                        ? 'Kategori aktif. Klik untuk menonaktifkan.'
                                        : 'Kategori nonaktif. Klik untuk mengaktifkan.',
                                ])
                            </td>
                            <td>
                                <div class="aksi-kiri">
                                    <a href="{{ route('admin.post-kategori.show', $k->id) }}" class="btn btn-info btn-sm btn-flat"
                                       title="Lihat daftar berita kategori ini">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.post-kategori.edit', $k->id) }}" class="btn btn-warning btn-sm btn-flat"
                                       title="Ubah nama kategori ini">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    @if ($k->nama_kategori === PostKategori::PENAMPUNG)
                                        <span title="Kategori penampung berita tanpa kategori, tidak dapat dihapus.">
                                            <button type="button" class="btn btn-default btn-sm btn-flat pe-none" disabled>
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </span>
                                    @else
                                        <form action="{{ route('admin.post-kategori.destroy', $k->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($k->nama_kategori) }}&quot;?{{ $total > 0 ? ' '.number_format($total).' berita di dalamnya akan dipindahkan ke &quot;'.PostKategori::PENAMPUNG.'&quot;.' : '' }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus kategori ini">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-tags"></i></div>
                                    <p>{{ $adaFilter ? 'Tidak ada kategori yang cocok' : 'Belum ada kategori berita' }}</p>
                                    <span>
                                        @if ($adaFilter)
                                            Coba kata kunci lain atau hapus filter pencarian di atas.
                                        @else
                                            Tambahkan kategori baru dari tombol &ldquo;Tambah Kategori&rdquo;.
                                        @endif
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer clearfix small">
        <div class="pull-right mt-n6">
            {{ $kategoris->links() }}
        </div>
    </div>
</div>
        </section>
@endsection
