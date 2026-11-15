@extends('admin.layout')

@section('title', 'Daftar Pimpinan')

@section('content')
<x-admin.page-header title="Daftar Pimpinan" />

<section class="content">
    <div class="info-daftar">
        Menampilkan {{ number_format($pimpinanList->count()) }} pimpinan terdaftar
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

        <div class="box-body no-padding">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="w-60 t-align-c">No</th>
                            <th class="w-90">Foto</th>
                            <th>Nama Pimpinan</th>
                            <th>Unit Kerja (ID / EN)</th>
                            <th>Deskripsi</th>
                            <th class="w-180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pimpinanList as $item)
                            <tr>
                                <td class="t-align-c">{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="thumb-sm">
                                </td>
                                <td class="t-strong">{{ $item->nama }}</td>
                                <td>
                                    <div>{{ $item->unitKerja(false) }}</div>
                                    @if($item->unitKerja(true) !== $item->unitKerja(false))
                                        <div class="t-sub">{{ $item->unitKerja(true) }}</div>
                                    @endif
                                </td>
                                <td>{{ $item->deskripsi ? \Illuminate\Support\Str::limit($item->deskripsi, 85) : '–' }}</td>
                                <td>
                                    <div class="aksi-kiri">
                                        <a href="{{ route('admin.pimpinan.edit', $item->id) }}"
                                           class="btn btn-warning btn-sm btn-flat" title="Edit pimpinan">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.pimpinan.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus data pimpinan &quot;{{ addslashes($item->nama) }}&quot;?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus pimpinan">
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

