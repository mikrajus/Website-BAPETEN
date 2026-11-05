@extends('admin.layout')

@section('title', 'Menu Utama')

@section('content')
        <x-admin.page-header title="Menu Utama" />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bars"></i> Daftar Menu Utama</h3>
        <div class="box-tools">
            <a href="{{ route('admin.main-menu.create') }}" class="btn btn-success btn-flat btn-sm">
                <i class="fa fa-plus"></i> Tambah Menu
            </a>
        </div>
    </div>

    <div class="box-header with-border">
        <form action="{{ route('admin.main-menu.index') }}" method="GET">
            <div class="baris-flex-end">
                <div class="flex-240">
                    <label class="control-label fs-12" for="q">Cari menu</label>
                    <input type="search" id="q" name="q" class="form-control" value="{{ $q }}"
                        placeholder="Nama, nama Inggris, slug, URL, atau induk&hellip;">
                </div>
                <div class="flex-none">
                    <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Cari</button>
                    <a href="{{ route('admin.main-menu.index') }}" class="btn btn-default btn-flat">Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if ($q !== '')
        <div class="box-header with-border bar-filter">
            <span class="form-hint d-inline mr-6">Pencarian aktif:</span>
            <a href="{{ route('admin.main-menu.index') }}" class="label label-primary"
                title="Klik untuk buang pencarian ini">&times; Cari: &ldquo;{{ $q }}&rdquo;</a>
        </div>
    @endif

    @if ($mainMenus->total() > 0)
        <div class="info-daftar dalam">
            Menampilkan {{ $mainMenus->firstItem() }}&ndash;{{ $mainMenus->lastItem() }} dari
            {{ number_format($mainMenus->total()) }} menu
        </div>
    @endif

    <div class="box-body no-padding">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="w-60">#</th>
                        <th class="w-110">Action</th>
                        <th class="w-170">Nama</th>
                        <th class="w-170">Nama Inggris</th>
                        <th class="w-110">Slug</th>
                        <th class="w-150">Parent</th>
                        <th class="w-240">Url</th>
                        <th class="w-55 t-align-c">Urutan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mainMenus as $m)
                        <tr>
                            <td><code>#{{ $m->id }}</code></td>
                            <td>
                                <div class="dropdown dropdown-aksi d-ib">
                                    <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                            data-dropdown title="Aksi menu">
                                        Aksi <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="catatan">Aksi Menu</li>
                                        <li>
                                            <a href="{{ route('admin.main-menu.show', $m->id) }}" title="Lihat detail menu ini">
                                                <i class="fa fa-eye"></i> Lihat
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.main-menu.edit', $m->id) }}" title="Ubah menu ini">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <form class="d-ib m-0" action="{{ route('admin.main-menu.destroy', $m->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus menu &quot;{{ addslashes($m->nama) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="teks-hapus" title="Hapus menu ini">
                                                    <i class="fa fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="t-strong">
                                {{ $m->nama }}
                                @if ($m->parent_id)
                                    <span class="label label-default" title="Submenu dari #{{ $m->parent_id }}">sub</span>
                                @endif
                            </td>
                            <td>{{ $m->nama_en }}</td>
                            <td><code>{{ $m->slug }}</code></td>
                            <td class="t-align-c">
                                @if ($m->parent)
                                    {{ $m->parent->nama }} <span class="t-sub">#{{ $m->parent_id }}</span>
                                @else
                                    <span class="t-sub">&ndash;</span>
                                @endif
                            </td>
                            <td>
                                @if ($m->url && $m->url !== '#')
                                    @php $tampilUrl = preg_replace('~^https?://(www\.)?~', '', (string) $m->url); @endphp
                                    <a class="break-all" href="{{ $m->url }}" target="_blank" rel="noopener" title="{{ $m->url }}">
                                        <i class="fa fa-external-link"></i> {{ Str::limit($tampilUrl, 48) }}
                                    </a>
                                @else
                                    <span class="t-sub">&ndash;</span>
                                @endif
                            </td>
                            <td class="t-align-c"><code>{{ $m->order }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty">
                                    <div class="empty-ico"><i class="fa fa-bars"></i></div>
                                    <p>{{ $q !== '' ? 'Tidak ada menu yang cocok' : 'Tidak ada menu utama' }}</p>
                                    <span>
                                        @if ($q !== '')
                                            Coba kata kunci lain.
                                        @else
                                            Tambahkan menu baru dari tombol "Tambah Menu".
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

    @if ($mainMenus->hasPages())
        <div class="box-footer clearfix small">
            <div class="pull-right mt-4">
                {{ $mainMenus->links() }}
            </div>
        </div>
    @endif
</div>
        </section>

        @include('admin.partials.dropdown-script')
@endsection