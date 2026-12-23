@extends('admin.layout')

@section('title', 'Daftar Unit Kerja')

@section('content')
<x-admin.page-header title="Daftar Unit Kerja" />

<section class="content">
    <div class="info-daftar">
        Menampilkan {{ number_format($unitList->count()) }} baris unit kerja
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-sitemap"></i> Master Unit Kerja BAPETEN</h3>
            <div class="box-tools">
                <a href="{{ route('admin.unit-kerja.create') }}" class="btn btn-success btn-flat btn-sm">
                    <i class="fa fa-plus"></i> Tambah Unit Kerja
                </a>
            </div>
        </div>

        <div class="box-body">
            <form id="filter-form" method="GET" action="{{ route('admin.unit-kerja.index') }}" class="row">
                <div class="col-md-3">
                    <select name="bahasa_id" class="form-control">
                        <option value="">-- Semua Bahasa --</option>
                        <option value="1" {{ $bahasaFilter === '1' ? 'selected' : '' }}>1 - Bahasa Indonesia</option>
                        <option value="2" {{ $bahasaFilter === '2' ? 'selected' : '' }}>2 - Bahasa Inggris</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama unit, tugas, atau kategori ID...">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-flat">
                        <i class="fa fa-search"></i> Filter
                    </button>
                    @if ($bahasaFilter !== '' || $search !== '')
                        <a href="{{ route('admin.unit-kerja.index') }}" class="btn btn-default btn-flat">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="box-body no-padding">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="w-70 t-align-c">ID</th>
                            <th class="w-110 t-align-c">Kategori ID</th>
                            <th class="w-110 t-align-c">Bahasa</th>
                            <th>Nama Unit</th>
                            <th>Tugas</th>
                            <th class="w-80 t-align-c">Urutan</th>
                            <th class="w-220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($unitList as $item)
                            @php
                                $siblings = $pairedByKategori->get($item->kategori_id, collect());
                                $otherBahasa = (int) $item->bahasa_id === 1 ? 2 : 1;
                                $pairRow = $siblings->firstWhere('bahasa_id', $otherBahasa);
                            @endphp
                            <tr>
                                <td class="t-align-c"><code>#{{ $item->id }}</code></td>
                                <td class="t-align-c">
                                    <span class="label label-default">Grup #{{ $item->kategori_id }}</span>
                                </td>
                                <td class="t-align-c">
                                    @if ((int) $item->bahasa_id === 2)
                                        <span class="label label-info">2 · Inggris</span>
                                    @else
                                        <span class="label label-primary">1 · Indonesia</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $item->nama_unit }}</div>
                                    @if ($pairRow)
                                        <div class="t-sub">Pasangan (#{{ $pairRow->id }}): {{ $pairRow->nama_unit }}</div>
                                    @endif
                                </td>
                                <td>{{ $item->tugas ? \Illuminate\Support\Str::limit($item->tugas, 90) : '–' }}</td>
                                <td class="t-align-c"><code>{{ $item->urutan }}</code></td>
                                <td>
                                    <div class="aksi-kiri">
                                        <a href="{{ route('admin.unit-kerja.edit', $item->id) }}"
                                           class="btn btn-warning btn-xs btn-flat" title="Edit unit kerja">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        @if (! $pairRow)
                                            <a href="{{ route('admin.unit-kerja.create', ['kategori_id' => $item->kategori_id, 'bahasa_id' => $otherBahasa, 'urutan' => $item->urutan]) }}"
                                               class="btn btn-info btn-xs btn-flat"
                                               title="Buat baris pasangan {{ $otherBahasa === 2 ? 'Inggris' : 'Indonesia' }}">
                                                <i class="fa fa-plus"></i> {{ $otherBahasa === 2 ? 'EN' : 'ID' }}
                                            </a>
                                        @endif
                                        <form class="d-inline m-0"
                                              action="{{ route('admin.unit-kerja.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus baris unit kerja &quot;{{ addslashes($item->nama_unit) }}&quot;?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs btn-flat" title="Hapus unit kerja">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty">
                                        <div class="empty-ico"><i class="fa fa-sitemap"></i></div>
                                        <p>Belum ada data unit kerja</p>
                                        <span>Tambahkan unit kerja melalui tombol &ldquo;Tambah Unit Kerja&rdquo;.</span>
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
