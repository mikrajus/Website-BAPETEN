@extends('admin.layout')

@section('title', 'Detail Menu')

@section('content')
        <x-admin.page-header
            title="Detail Menu"
            parent="Menu"
            parent-route="admin.menu.index"
        />

        <section class="content">

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-list"></i> Detail Menu <small class="t-sub">#{{ $menu->id }}</small></h3>
        <div class="box-tools">
            <div class="baris-flex">
                <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn btn-primary btn-sm btn-flat"
                   title="Update this menu">
                    <i class="fa fa-pencil"></i> Update
                </a>
                <form class="d-ib m-0" action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST"
                      onsubmit="return confirm('Hapus menu &quot;{{ addslashes(trim(strip_tags($menu->name))) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm btn-flat" title="Delete this menu">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </form>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-default btn-sm btn-flat">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="box-body">
        <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th class="w-170">Nama</th>
                    <td class="t-strong">{{ trim(strip_tags($menu->name)) }}</td>
                </tr>
                <tr>
                    <th>Nama (EN)</th>
                    <td>{{ trim(strip_tags($menu->english_name ?: '')) ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Induk</th>
                    <td>
                        @if ($menu->parent && $menu->parentMenu)
                            <a href="{{ route('admin.menu.show', $menu->parentMenu->id) }}">
                                <i class="fa fa-list-ul"></i> {{ $menu->parentMenu->name }}
                                <span class="t-sub">#{{ $menu->parent }}</span>
                            </a>
                        @else
                            <span class="t-sub">Menu induk (root)</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Route / URL</th>
                    <td>
                        @if ($menu->route)
                            <a class="break-all" href="{{ $menu->route }}" target="_blank" rel="noopener">
                                {{ $menu->route }} <i class="fa fa-external-link"></i>
                            </a>
                        @else
                            <span class="t-sub">-</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Tipe</th>
                    <td>
                        @php
                            $typeLabels = ['1' => 'Backend', '2' => 'Frontend', '3' => 'RSS'];
                            $posLabels  = ['1' => 'Kiri', '2' => 'Atas', '3' => 'Kanan', '4' => 'Tengah', '5' => 'Bawah'];
                        @endphp
                        <span class="label label-primary">{{ $typeLabels[(string) $menu->type] ?? ('Tipe '.$menu->type) }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Posisi</th>
                    <td>{{ $posLabels[(string) $menu->position] ?? ($menu->position ?: '-') }}</td>
                </tr>
                <tr>
                    <th>Urutan</th>
                    <td><code>{{ $menu->order }}</code></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ((int) $menu->is_active === 1)
                            <span class="label label-success">Aktif</span>
                        @else
                            <span class="label label-default">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Header</th>
                    <td>
                        @if ((int) $menu->is_header === 1)
                            <span class="label label-warning">Header</span>
                        @else
                            <span class="t-sub">Bukan</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Kolom</th>
                    <td>{{ $menu->kolom ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Icon (data)</th>
                    <td>{{ $menu->data ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Konten</th>
                    <td class="break-all">{{ $menu->content ?: '-' }}</td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
        </section>
@endsection