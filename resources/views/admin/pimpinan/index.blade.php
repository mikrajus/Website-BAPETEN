@extends('admin.layout')

@section('title', 'Daftar Pimpinan')

@section('content')
<x-admin.page-header title="Daftar Pimpinan" />

<section class="content">
    <div class="info-daftar">
        Menampilkan {{ number_format($pimpinanList->count()) }} baris pimpinan terdaftar
    </div>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-users"></i> Daftar Pimpinan BAPETEN</h3>
            <div class="box-tools">
                <a href="{{ route('admin.pimpinan.create') }}" class="btn btn-success btn-flat btn-sm">
                    <i class="fa fa-plus"></i> Tambah Pimpinan
                </a>
            </div>
        </div>

        <div class="box-body">
            <form id="filter-form" method="GET" action="{{ route('admin.pimpinan.index') }}" class="row">
                <div class="col-md-4">
                    <select name="bahasa_id" class="form-control">
                        <option value="">-- Semua Bahasa --</option>
                        <option value="1" {{ $bahasaFilter === '1' ? 'selected' : '' }}>1 - Bahasa Indonesia</option>
                        <option value="2" {{ $bahasaFilter === '2' ? 'selected' : '' }}>2 - Bahasa Inggris</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-flat">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                    @if ($bahasaFilter !== '')
                        <a href="{{ route('admin.pimpinan.index') }}" class="btn btn-default btn-flat">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="box-body no-padding">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="w-60 t-align-c">ID</th>
                            <th class="w-100 t-align-c">Kategori ID</th>
                            <th class="w-110 t-align-c">Bahasa</th>
                            <th class="w-80">Foto</th>
                            <th>Nama Pimpinan</th>
                            <th>Unit Kerja</th>
                            <th>Tugas (dari Unit Kerja)</th>
                            <th class="w-70 t-align-c">Urutan</th>
                            <th class="w-210">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pimpinanList as $item)
                            @php
                                $otherBahasa = $item->bahasa_id === 1 ? 2 : 1;
                                $pairedUnit = $unitsByKatAndLang->get($item->kategori_id . '_' . $otherBahasa);
                                $pairedPimpinanExists = $pairedUnit && isset($pimpinanUnitIds[$pairedUnit->id]);
                            @endphp
                            <tr>
                                <td class="t-align-c"><code>#{{ $item->id }}</code></td>
                                <td class="t-align-c">
                                    <span class="label label-default">Grup #{{ $item->kategori_id }}</span>
                                </td>
                                <td class="t-align-c">
                                    @if ($item->bahasa_id === 2)
                                        <span class="label label-info">2 · Inggris</span>
                                    @else
                                        <span class="label label-primary">1 · Indonesia</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->foto_url)
                                        <img src="{{ $item->foto_url }}" alt="{{ $item->nama_pimpinan }}" class="thumb-sm">
                                    @else
                                        <span class="thumb-sm"><i class="fa fa-user"></i></span>
                                    @endif
                                </td>
                                <td>{{ $item->nama_pimpinan }}</td>
                                <td>
                                    <div>{{ $item->nama_unit ?: '–' }}</div>
                                    @if ($item->unit_kerja_id)
                                        <div class="t-sub">Unit #{{ $item->unit_kerja_id }}</div>
                                    @endif
                                </td>
                                <td>{{ $item->tugas ? \Illuminate\Support\Str::limit($item->tugas, 80) : '–' }}</td>
                                <td class="t-align-c"><code>{{ $item->urutan }}</code></td>
                                <td>
                                    <div class="aksi-kiri">
                                        <a href="{{ route('admin.pimpinan.edit', $item->id) }}"
                                           class="btn btn-warning btn-xs btn-flat" title="Edit pimpinan">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        @if ($pairedUnit && ! $pairedPimpinanExists)
                                            <a href="{{ route('admin.pimpinan.create', ['unit_kerja_id' => $pairedUnit->id, 'kategori_id' => $item->kategori_id, 'nama_pimpinan' => $item->nama_pimpinan, 'urutan' => $item->urutan]) }}"
                                               class="btn btn-info btn-xs btn-flat"
                                               title="Buat baris pimpinan pasangan {{ $otherBahasa === 2 ? 'Inggris' : 'Indonesia' }}">
                                                <i class="fa fa-plus"></i> {{ $otherBahasa === 2 ? 'EN' : 'ID' }}
                                            </a>
                                        @endif
                                        <form class="d-inline m-0"
                                              action="{{ route('admin.pimpinan.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus data pimpinan &quot;{{ addslashes($item->nama_pimpinan) }}&quot;?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs btn-flat" title="Hapus pimpinan">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty">
                                        <div class="empty-ico"><i class="fa fa-users"></i></div>
                                        <p>Belum ada data pimpinan</p>
                                        <span>Tambahkan data pimpinan melalui tombol &ldquo;Tambah Pimpinan&rdquo;.</span>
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
