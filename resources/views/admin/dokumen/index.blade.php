@extends('admin.layout')

@section('title', 'Dokumen')

@section('content')
    <x-admin.page-header title="Dokumen" subtitle="Admin BAPETEN.go.id" />

    <section class="content">

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-file"></i> Kelompok Dokumen</h3>
                <div class="box-tools">
                    <a href="{{ route('admin.dokumen.create') }}" class="btn btn-success btn-sm btn-flat">
                        <i class="fa fa-plus"></i> Tambah Kelompok
                    </a>
                </div>
            </div>

            @if ($dokumens->total() > 0)
                <div class="box-header with-border bar-filter">
                    <span class="form-hint d-inline">Menampilkan {{ $dokumens->firstItem() }}&ndash;{{ $dokumens->lastItem() }} judul group &middot; total {{ number_format($dokumens->total()) }} group</span>
                </div>
            @endif

            <div class="box-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="w-90">ID</th>
                                <th class="w-160">Aksi</th>
                                <th>Judul Group</th>
                                <th>Deskripsi</th>
                                <th class="w-120 t-align-c">Tayangkan?</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dokumens as $dokumen)
                            <tr>
                                <td>{{ $dokumen->id }}</td>
                                <td>
                                    <div class="dropdown dropdown-aksi">
                                        <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                                data-dropdown title="Aksi kelompok dokumen">
                                            Aksi <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li class="catatan">Aksi Kelompok Dokumen</li>
                                            <li>
                                                <a href="{{ route('admin.dokumen.edit', $dokumen->id) }}" title="Ubah kelompok dokumen">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <form action="{{ route('admin.dokumen.destroy', $dokumen->id) }}" method="POST"
                                                      onsubmit="return confirm('Hapus kelompok dokumen ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="teks-hapus" title="Hapus kelompok dokumen">
                                                        <i class="fa fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                <td class="t-strong">{{ $dokumen->GroupId }}</td>
                                <td><span class="t-sub">-</span></td>
                                <td class="t-align-c"><span class="label label-success">Ya</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty">
                                            <div class="empty-ico"><i class="fa fa-file"></i></div>
                                            <p>Belum ada data kelompok dokumen</p>
                                            <span>Tambah kelompok dokumen melalui tombol "Tambah Kelompok".</span>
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
                    {{ $dokumens->links() }}
                </div>
                <span class="muted-12">Menampilkan {{ $dokumens->firstItem() ?? 0 }}&ndash;{{ $dokumens->lastItem() ?? 0 }} judul group &middot; total {{ number_format($dokumens->total()) }} group</span>
            </div>
        </div>

    </section>
@endsection

@section('scripts')
    @include('admin.partials.dropdown-script')
@endsection
