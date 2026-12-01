@use('App\Support\Html')
@use('Illuminate\Support\Arr')
@extends('admin.layout')

@section('title', 'Kategori Berita')

@section('content')
        @php
            $filterStatus = [
                'semua'   => 'Semua status',
                'publish' => 'Publish',
                'draft'   => 'Draft',
                'close'   => 'Close',
                'deleted' => 'Deleted',
            ];
            $hapusFilter = fn (string $key) => route('admin.post-kategori.show', array_merge(
                Arr::except(request()->query(), [$key, 'page']),
                ['id' => $kategori->id]
            ));
        @endphp

        <x-admin.page-header
            title="Kategori Berita"
            parent="Kategori Berita"
            parent-route="admin.post-kategori.index"
            active="{{ $kategori->nama_kategori }}"
        />

        <section class="content">
<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-tags"></i> {{ $kategori->nama_kategori }} <small class="t-sub">#{{ $kategori->id }}</small>
        </h3>
        <div class="box-tools">
            <a href="{{ route('admin.posts.index', ['kategori_id' => $kategori->id]) }}" class="btn btn-info btn-sm btn-flat"
               title="Buka daftar berita dengan filter kategori ini">
                <i class="fa fa-filter"></i> Di Daftar Berita
            </a>
            <a href="{{ route('admin.post-kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm btn-flat">
                <i class="fa fa-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.post-kategori.index') }}" class="btn btn-default btn-sm btn-flat">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="box-body">
        <div class="row flex-26">
            <div class="flex-none">
                <div class="t-sub m-0">Total berita</div>
                <div class="stat-num">{{ number_format($total) }}</div>
            </div>
            <div class="flex-none">
                <div class="t-sub m-0">Sudah publish</div>
                <div class="stat-num stat-ok">{{ number_format($jumlahAktif) }}</div>
            </div>
            <div class="flex-none">
                <div class="t-sub m-0">Belum publish</div>
                <div class="stat-num stat-warn">{{ number_format($total - $jumlahAktif) }}</div>
            </div>
            <div class="flex-none">
                <div class="t-sub m-0">Status kategori</div>
                <div class="mt-4">
                    @if ((string) $kategori->is_active === '1')
                        <span class="label label-success">Aktif</span>
                    @else
                        <span class="label label-default">Nonaktif</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-file-text-o"></i> Berita pada kategori ini</h3>
    </div>

    <form method="GET" action="{{ route('admin.post-kategori.show', $kategori->id) }}" class="box-header with-border py-10"
         >
        <div class="baris-flex-end">
            <div class="flex-190">
                <label class="control-label fs-12" for="status">Status berita</label>
                <select id="status" name="status" class="form-control" onchange="this.form.submit()">
                    @foreach ($filterStatus as $val => $label)
                        <option value="{{ $val }}" @selected((string) $status === (string) $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-190">
                <label class="control-label fs-12" for="sort">Urutkan</label>
                <select id="sort" name="sort" class="form-control" onchange="this.form.submit()">
                    @foreach ($sorts as $val => $label)
                        <option value="{{ $val }}" @selected((string) $sort === (string) $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-none">
                <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Terapkan</button>
                <a href="{{ route('admin.post-kategori.show', $kategori->id) }}" class="btn btn-default btn-flat">Reset</a>
            </div>
        </div>
    </form>

    @if ($status !== 'semua' || $sort !== 'terbaru')
        <div class="box-header with-border bar-filter">
            <span class="form-hint d-inline mr-6">Filter aktif:</span>
            @if ($status !== 'semua')
                <a href="{{ $hapusFilter('status') }}" class="label label-info" title="Klik untuk buang filter ini">&times; {{ $filterStatus[$status] }}</a>
            @endif
            @if ($sort !== 'terbaru')
                <a href="{{ $hapusFilter('sort') }}" class="label label-primary" title="Klik untuk buang filter ini">&times; Urut: {{ $sorts[$sort] }}</a>
            @endif
            <a href="{{ route('admin.post-kategori.show', $kategori->id) }}" class="btn btn-xs btn-default btn-flat">Reset semua</a>
        </div>
    @endif

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-70">ID</th>
                        <th>Judul Berita</th>
                        <th class="w-110 t-align-c">Status</th>
                        <th class="w-120 t-align-c">Tayang</th>
                        <th class="w-100 t-align-c">Dibaca</th>
                        <th class="w-100 t-align-c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($beritas as $b)
                        @php $nama = $b->status->nama_status ?? ''; @endphp
                        <tr>
                            <td><code>#{{ $b->id }}</code></td>
                            <td class="t-strong">
                                <a href="{{ route('admin.posts.show', $b->id) }}" title="Buka detail berita">{{ Html::excerpt($b->judul, 90) }}</a>
                            </td>
                            <td class="t-align-c">
                                @if ($nama === 'publish')
                                    <span class="label label-success">Publish</span>
                                @elseif ($nama === 'draft')
                                    <span class="label label-warning">Draft</span>
                                @elseif ($nama)
                                    <span class="label label-default">{{ ucfirst($nama) }}</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="t-align-c">{{ $b->tgl_tayang ?? '-' }}</td>
                            <td class="t-align-c">{{ number_format((int) $b->lihat) }}x</td>
                            <td class="t-align-c">
                                <div class="aksi-tengah">
                                    <a href="{{ route('admin.posts.show', $b->id) }}" class="btn btn-info btn-sm btn-flat"
                                       title="Lihat isi berita">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.posts.edit', $b->id) }}" class="btn btn-warning btn-sm btn-flat"
                                       title="Ubah berita ini">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-file-text-o"></i></div>
                                    <p>{{ $status === 'semua' ? 'Belum ada berita pada kategori ini' : 'Tidak ada berita dengan status ini' }}</p>
                                    <span>
                                        @if ($status === 'semua')
                                            Kategori ini masih kosong. Pilih kategori lain atau tambahkan berita baru.
                                        @else
                                            Coba setel status berita ke &ldquo;Semua status&rdquo;.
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
        <span class="pull-left muted-12">
            Menampilkan {{ $beritas->firstItem() ?? 0 }}&ndash;{{ $beritas->lastItem() ?? 0 }} dari {{ $beritas->total() }} berita
        </span>
        <div class="pull-right mt-n6">
            {{ $beritas->links() }}
        </div>
    </div>
</div>
        </section>
@endsection
