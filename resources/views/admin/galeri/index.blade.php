@extends('admin.layout')

@section('title', 'Galeri Media')

@section('content')
        <x-admin.page-header title="Galeri Media" />

        <section class="content">

@if ($galeris->total() > 0)
    <div class="info-daftar">
        Menampilkan {{ $galeris->firstItem() }}&ndash;{{ $galeris->lastItem() }} dari
        {{ number_format($galeris->total()) }} album
    </div>
@endif

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-image"></i> Daftar Album Galeri</h3>
        <div class="box-tools">
                    <a href="{{ route('admin.galeri.create') }}" class="btn btn-success btn-sm btn-flat">
                <i class="fa fa-plus"></i> Tambah Album
            </a>
        </div>
    </div>

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-60 t-align-c">No</th>
                        <th>Nama Album</th>
                        <th>Deskripsi</th>
                        <th class="w-150">Tanggal Dibuat</th>
                        <th class="w-130">Created By</th>
                        <th class="w-200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galeris as $g)
                        @php $w = \App\Support\Html::waktu($g->created_at); @endphp
                        <tr>
                            <td class="t-align-c">{{ $galeris->firstItem() + $loop->index }}</td>
                            <td class="t-strong">
                                {{ $g->name }}
                                @if ($g->files_count > 0)
                                    <span class="t-sub"><i class="fa fa-file"></i> {{ $g->files_count }} file</span>
                                @endif
                            </td>
                            <td>{{ $g->description }}</td>
                            <td class="waktu" title="{{ $w['relatif'] }}">{{ $w['absolut'] }}</td>
                            <td>{{ $g->creator?->username ?: '-' }}</td>
                            <td>
                                <div class="aksi-kiri">
                                    <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-warning btn-sm btn-flat"
                                       title="Ubah nama dan deskripsi album">
                                        <i class="fa fa-pencil"></i> Edit
                                    </a>
                                    <form class="d-ib m-0" action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus album &quot;{{ addslashes($g->name) }}&quot; beserta semua file-nya? Tindakan ini tidak bisa dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Hapus album ini">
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
                                    <div class="empty-ico"><i class="fa fa-image"></i></div>
                                    <p>Tidak ada album galeri</p>
                                    <span>Buat album galeri baru dari tombol "Tambah Album".</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box-footer small">
        <div class="pull-right mt-n6">
            {{ $galeris->links() }}
        </div>
    </div>
</div>
        </section>
@endsection